

<?php
//DIOGO
session_start();


if (!isset($_SESSION['UTI_ID'])) {
}

$type = $_SESSION['UTI_TYPE'];
if ($type == 'CLIENT' || $type == 'EMPLOYEE') {
    header('Location: index.php');
    exit();
}
?>

<?php


// verification si toutes les info sont recues
if (
    !isset($_POST['prenom']) || empty($_POST['prenom']) ||
    !isset($_POST['nom']) || empty($_POST['nom']) ||
    !isset($_POST['numeroTel']) || empty($_POST['numeroTel']) ||
    !isset($_POST['mail']) || empty($_POST['mail'])
) {

    echo json_encode([
        'success' => false,
        'message' => 'Informations incomplètes'
    ]);
} else {
    // attribution des variables
    $prenom = $_POST['prenom'];
    $nom = $_POST['nom'];
    $tel = $_POST['numeroTel'];
    $email = $_POST['mail'];
    $dateEmbauche = $_POST['date'];
    
    // ajout de la base de donnée dans la page
    require_once('crud/BDD_Connexion.php');
    // connexion à la base de donnée avec dbConnect()
    $mysqlClient = dbConnect();


    $verifMail = $mysqlClient->prepare("SELECT * FROM CB_UTILISATEUR WHERE UTI_EMAIL LIKE :mail");

    $verifMail->execute([
        'mail' => $email,
    ]);

    if ($verifMail->rowCount() > 0) {
        echo json_encode([
            'success' => false,
            'message' => 'Inscription impossible'
        ]);
        exit();
    }

    // Générer un token unique et sa date d'expiration (30 minutes)
    $token = bin2hex(random_bytes(32));
    $expiration = date('Y-m-d H:i:s', strtotime('+30 minutes'));


    $lienReset = "<a href=\"https://www.esig-sandbox.ch/2425_grep/t24_bala/v21/Changer_MDP.php?token=" . $token . "\">Cliquez ici pour changer le mot de passe</a>";
    $headers = "From: diogo.flrsm@eduge.ch\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8";
    $to = $email; 
    $subject = 'Envoi du mot de passe';
    $message = "
        <section>
            <p>Bonjour, $prenom $nom  </p>
            <p>Voici le lien pour finaliser votre inscription à votre espace employé, ne le partagez avec personne</p>
            <p>Vous devrez changer le mot de passe pour vous connecter pour la première fois</p>
            <p>Le lien est valable pendant 30 minutes</p>
            <a>$lienReset</a>
        </section>
        ";

    //gestion d'erreur lors de l'envoie d'email
    function customErrorHandler($errno, $errstr, $errfile, $errline) {// Fonction de gestion des erreurs
        throw new Exception($errstr);
    }
    set_error_handler("customErrorHandler"); // Définir le gestionnaire d'erreurs personnalisé

    try{
        mail($to, $subject, $message, $headers);
    } catch (Exception $e) {
        echo json_encode([
            'success' => false,
            'message' => 'Erreur envoie d\'email impossible'
        ]);
        exit();
    }
    restore_error_handler();// Restaurer le gestionnaire d'erreurs par défaut


    //  requete pour ajouter un nouvel utilisateur
    $Employe = $mysqlClient->prepare("INSERT INTO CB_UTILISATEUR (UTI_STATUT, UTI_TYPE, UTI_PRENOM, UTI_NOM, UTI_NUM_TEL, UTI_EMAIL, UTI_MOTDEPASS, EMP_DATE_EMBAUCHE, UTI_RESET_MOTDEPASS, RESET_MDO_EXPIRE) 
                                                VALUES(:statut, :type, :prenom, :nom, :tel, :email, :motdepasse, :dateEmbauche, :token, :expire)");
    // attribution des variables
    $Employe->execute([
        'statut' => 'NON-ARCHIVE',
        'type' => 'EMPLOYEE',
        'prenom' => $prenom,
        'nom' => $nom,
        'tel' => $tel,
        'email' => $email,
        'motdepasse' => 'EMPLOYE',
        'dateEmbauche' => $dateEmbauche,
        'token' => $token,
        'expire' => $expiration,
    ]);

    echo json_encode([
        'success' => true,
        'message' => 'Employé ajouté'
    ]);
}

?>

