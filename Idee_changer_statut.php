<!-- DIOGO -->

<?php 
session_start();

if (!isset($_SESSION['UTI_ID'])) {
    header('Location: index.php');
    exit();
}


$type = $_SESSION['UTI_TYPE'];
if ($type == 'CLIENT' || $type == 'EMPLOYEE') {
    header('Location: index.php');
    exit();
}

?>

<?php

// ajout de la base de donnée dans la page
require_once('crud/BDD_Connexion.php');

// connexion à la base de donnée avec dbConnect()
$mysqlClient = dbConnect();

// Récupération de l'id de l'idée et le nouveau statut choisi
$id = $_POST['id'];
$newStatut = $_POST['stat'];

// requete pour mettre a jour l'idée 
$updateIdee = $mysqlClient->prepare("UPDATE CB_IDEE SET IDEE_STATUT = :new_status WHERE IDEE_ID = :id");

// attribution des variables
$updateIdee->execute([
    'new_status' => $newStatut,
    'id' => $id,
]);

// redirection vers la page idee_employe avec comme parametre que le statut a été modifié
header("Location: Idees_Employe.php?statu=modifier");
exit;


// <!-- chatgpt
// https://chatgpt.com/c/a1146427-0e93-475e-b3a3-9e99051dc1cc -->
?>