<?php
session_start();
// DIOGO
if (!isset($_SESSION['UTI_ID'])) {
    header('Location: index.php');
    exit();
}


$type = $_SESSION['UTI_TYPE'];
if ($type == 'ADMINISTRATEUR' || $type == 'EMPLOYEE') {
    header('Location: index.php');
    exit();
}


// vérification si un contenu a été reçu avant de faire l'insertion
if (!isset($_POST['contenu']) || empty($_POST['contenu']) ) {
    // si aucune idée n'est reçue, envoyer un message
    header('Location: index.php');
} else {

    // récupération des variables 
    $idUtilisateur = $_SESSION['UTI_ID'];
    $idee = $_POST['contenu'];
    
    // ajout de la base de donnée dans la page
    require_once('crud/BDD_Connexion.php');
    // connexion à la base de donnée avec dbConnect()
    $mysqlClient = dbConnect();

    // requete pour vérifier si le contenu reçu contient un mot banni
    $banni = $mysqlClient->prepare("SELECT MOT FROM CB_MOTS_BANNI WHERE :mot LIKE CONCAT('%', MOT, '%')");
    // attribution des variables
    $banni -> execute(['mot' => $idee]);
    $ban = $banni->fetch(PDO::FETCH_COLUMN);

    // si le retour de la requête n'est pas vide, c'est qu'un mot banni a été trouvé
    if (!empty($ban)) {
        // si c'est le cas un message est affiché
        echo json_encode([
            'success' => false,
            'message' => 'Cette idée contient un mot non autorisé'
        ]);
    } else {
        // sinon c'est qu'aucun mot banni  a été trouvé donc on peut enregistrer l'idée
        $insertIdee = $mysqlClient->prepare("INSERT INTO CB_IDEE (UTI_ID, IDEE_CONTENU, IDEE_STATUT) 
                                            VALUES(:idPers, :contenu, :statut)");
        // attribution des variables
        $insertIdee->execute([
            'idPers' => $idUtilisateur,
            'contenu' => $idee,
            'statut' => 'NON-ARCHIVE',
        ]);

        // quand l'insertion a été faite, un message est affiché
        echo json_encode([
            'success' => true,
            'message' => 'Idée enregistrée'
        ]);
    }
}


