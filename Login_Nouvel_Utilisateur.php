
<?php
//DIOGO
// verification si toutes les infos ont été reçues
if (!isset($_POST['prenom']) || empty($_POST['prenom']) || 
    !isset($_POST['nom']) || empty($_POST['nom']) || 
    !isset($_POST['numeroTel']) || empty($_POST['numeroTel']) || 
    !isset($_POST['mail']) || empty($_POST['mail']) || 
    !isset($_POST['motDePasse']) || empty($_POST['motDePasse']) ) {
        echo json_encode([
            'success' => false,
            'message' => 'Informations incomplètes'
        ]);
} else {
    // récupération des informations
    $prenom = $_POST['prenom'];
    $nom = $_POST['nom'];
    $tel = $_POST['numeroTel'];
    $email = $_POST['mail'];
    // hashage du mot de passe 
    $motDePasse = password_hash($_POST['motDePasse'], PASSWORD_DEFAULT);
    
     // ajout de la base de donnée dans la page
    require_once('crud/BDD_Connexion.php');
    // connexion à la base de donnée avec dbConnect()
    $mysqlClient = dbConnect();

    $verifMail = $mysqlClient->prepare("SELECT * FROM CB_UTILISATEUR WHERE UTI_EMAIL LIKE :mail");

    $verifMail ->execute([
         'mail' => $email,
     ]);

     if ($verifMail->rowCount() > 0) {
         echo json_encode([
             'success' => false,
             'message' => 'Inscription impossible'
         ]);
         exit();
     }

    // requete pour insérer un nouvel utilisateur
    $utilisateur = $mysqlClient->prepare("INSERT INTO CB_UTILISATEUR (UTI_STATUT, UTI_TYPE, UTI_PRENOM, UTI_NOM, UTI_NUM_TEL, UTI_EMAIL, UTI_MOTDEPASS, EMP_DATE_EMBAUCHE) 
                                                VALUES(:statut, :type, :prenom, :nom, :tel, :email, :motdepasse, :dateEmbauche)");
    // attribution des variables
    $utilisateur->execute([
        'statut' => 'NON-ARCHIVE',
        'type' => 'CLIENT',
        'prenom' => $prenom,
        'nom' => $nom,
        'tel' => $tel,
        'email' => $email,
        'motdepasse' => $motDePasse,
        'dateEmbauche' => null,
    ]);

    // affichage du message si l'inscription a réussi
    echo json_encode([
        'success' => true,
        'message' => 'Inscription réussie'
    ]);
}