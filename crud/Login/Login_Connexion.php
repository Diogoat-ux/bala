<?php
session_start();
$mail = $_POST['email'];
$password = $_POST['motDePasse'];

require_once('../BDD_Connexion.php');
require_once('../Functions.php');

$resultat = get_user_by_email($mail);


if (empty($resultat) || !password_verify($password, $resultat['UTI_MOTDEPASS'])) {
    echo json_encode([
        'success' => false,
        'message' => 'connexion impossible'
    ]);
    exit();
}

if ($resultat['UTI_STATUT'] == 'ARCHIVE') {
    echo json_encode([
        'success' => false,
        'message' => 'connexion impossible'
    ]);
    exit();
}

$_SESSION['UTI_ID'] = $resultat['UTI_ID'];
$_SESSION['UTI_TYPE'] = $resultat['UTI_TYPE'];
echo json_encode([
    'success' => true,
    'message' => 'Connexion réussie'
]);
  