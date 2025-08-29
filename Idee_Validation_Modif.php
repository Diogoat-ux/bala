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

// récupération du nouveau contenu
$contenu = $_POST['contenu'];

// ajout de la base de donnée dans la page
require_once('crud/BDD_Connexion.php');
// connexion à la base de donnée avec dbConnect()
$mysqlClient = dbConnect();

// Récupération de l'id de l'idée
$id = $_POST['id'];

// requete poue mettre a jour l'idée selon son id
$updateIdee = $mysqlClient->prepare("UPDATE CB_IDEE SET IDEE_CONTENU = :contenu WHERE IDEE_ID = :id");

// une fois la mise a jour faite, un message est affiché
 $updateIdee->execute([
     'id' => $id,
     'contenu' => $contenu,
 ]);

// redirection vers la page idee_employe avec comme parametre que les infos sont modifiées
header("Location: Idees_Employe.php?info=modifier");
