<!-- DIOGO -->
<?php


session_start();
if (!isset($_SESSION['UTI_ID'])) {
    header('Location: index.php');
    exit();
}



$type = $_SESSION['UTI_TYPE'];
if ($type == 'CLIENT') {
    header('Location: index.php');
    exit();
}

?>

<?php

// ajout de la base de donnée dans la page
require_once('crud/BDD_Connexion.php');
// connexion à la base de donnée avec dbConnect()
$mysqlClient = dbConnect();

// Récupération des données 
$id = $_POST['id'];
$newStatut = $_POST['stat'];

// requete pour mettre a jour la reservation selon les info données
$updateReservation = $mysqlClient->prepare("UPDATE CB_RESERVATION SET RESER_STATUT = :new_status WHERE RESER_ID = :id");

// attribution des variables
$updateReservation->execute([
    'new_status' => $newStatut,
    'id' => $id,
]);

// Redirection dans reservation_employe avec comme statu modifier
header("Location: Reservation_Employe.php?statut=modifié");
exit;

?>

<!-- chatgpt
https://chatgpt.com/c/a1146427-0e93-475e-b3a3-9e99051dc1cc -->