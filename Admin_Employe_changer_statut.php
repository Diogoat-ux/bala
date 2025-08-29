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
// récupération des variables
$id = $_POST['id'];
$newStatut = $_POST['stat'];

// requete pour mettre a jour le statut selon l'id de la personne
$updateStatut = $mysqlClient->prepare("UPDATE CB_UTILISATEUR SET UTI_STATUT = :new_status WHERE UTI_ID = :id");

// attribution des varables
$updateStatut->execute([
    'new_status' => $newStatut,
    'id' => $id,
]);

// redirection vers Admin_Liste_Employe avec le statut modifié
header("Location: Admin_Liste_Employe.php?statut=modifié");
exit;

?>