<!-- DIOGO -->
<?php
// démarrage de la sesssion
session_start();

// vérification si un utilisateur est connecté
if (isset($_SESSION['UTI_ID'])) {
    // attribution da la variable pour l'id de l'utilisateur
    $idUti = $_SESSION['UTI_ID'];

    // nombre de changements a 0 pour pouvoir voir a la fin si au moins 1 changement a été effectué
    $nbChangements = 0;

    // verification si un nouvel email a été entré
    if (isset($_POST['motDePasseMail'])) {
        // attribution des variables
        $email = $_POST['mail'];
        $motDePasse = $_POST['motDePasseMail'];

         // ajout de la base de donnée dans la page
        require_once('crud/BDD_Connexion.php');
        // connexion à la base de donnée avec dbConnect()
        $mysqlClient = dbConnect();

        $verifMail = $mysqlClient->prepare("SELECT * FROM CB_UTILISATEUR WHERE UTI_EMAIL LIKE :mail");

        $verifMail ->execute([
            'mail' => $email,
        ]);

        if ($verifMail->rowCount() > 0) {
            header('Location: Login_Changer_Identifiants.php?statut=refus');
        }

        // requete pour récupérer l'utilisateur selon son id
        $Utilisateur= $mysqlClient->prepare("SELECT * FROM CB_UTILISATEUR WHERE UTI_ID = :id");
        // attribution des variables
        $Utilisateur->execute([
            'id' => $idUti,
        ]);
        $resultat = $Utilisateur->fetch();

        // vérification avec password_verify si le mot de passe qui a été entré correspond a celui dans la base de donnée (qui est donc crypté)
        if (password_verify($motDePasse, $resultat['UTI_MOTDEPASS'])) {
            $mysqlClienti = dbConnect();
            // si les mots de passe correspondent, requete pour mettre a jour l'utilisateur selon son id
            $updateUtilisateur = $mysqlClienti->prepare("UPDATE CB_UTILISATEUR SET UTI_EMAIL = :mail WHERE UTI_ID = :id");
            // attribution des variables
            $updateUtilisateur->execute([
                'mail' => $email,
                'id' => $idUti,
            ]);
            // nombre de changements incrémenté de 1
            $nbChangements += 1;
        } else {
            // si les mots de passe ne correspondent pas, retour a login_changer_identifiants avec le statut refus
            header('Location: Login_Changer_Identifiants.php?statut=refus');
        }

    } 
    
    // verification si un nouveau numéro de téléphone a été entré
    if (isset($_POST['motDePasseTel'])) {
        // attribution des variables
        $tel = $_POST['tel'];
        $motDePasse = $_POST['motDePasseTel'];

        // ajout de la base de donnée dans la page
        require_once('crud/BDD_Connexion.php');
        // connexion à la base de donnée avec dbConnect()
        $mysqlClient = dbConnect();

        // requete pour récupérer lutilisateur selon son id
        $Utilisateur = $mysqlClient->prepare("SELECT * FROM CB_UTILISATEUR WHERE UTI_ID = :id");
        // attribution des variables
        $Utilisateur->execute([
            'id' => $idUti,
        ]);
        $resultat = $Utilisateur->fetch();

        // si les mots de passe correspondent, requete pour mettre a jour l'utilisateur selon son id
        if (password_verify($motDePasse, $resultat['UTI_MOTDEPASS'])) {
            $updateUtilisateur = $mysqlClient->prepare("UPDATE CB_UTILISATEUR SET UTI_NUM_TEL = :tel WHERE UTI_ID = :id");
            // attribution des variables
            $updateUtilisateur->execute([
                'tel' => $tel,
                'id' => $idUti,
            ]);
            // nombre de changements incrémenté de 1
            $nbChangements += 1;
            } else {
                // si les mots de passe ne correspondent pas, retour a login_changer_identifiants avec le statut refus
                header('Location: Login_Changer_Identifiants.php?statut=refus');
            }
    } 

    if (isset($_POST['motDePassenom'])) {
        // attribution des variables
        $nom = $_POST['nom'];
        $motDePasse = $_POST['motDePassenom'];

        // ajout de la base de donnée dans la page
        require_once('crud/BDD_Connexion.php');
        // connexion à la base de donnée avec dbConnect()
        $mysqlClient = dbConnect();

        // requete pour récupérer lutilisateur selon son id
        $Utilisateur = $mysqlClient->prepare("SELECT * FROM CB_UTILISATEUR WHERE UTI_ID = :id");
        // attribution des variables
        $Utilisateur->execute([
            'id' => $idUti,
        ]);
        $resultat = $Utilisateur->fetch();

        // si les mots de passe correspondent, requete pour mettre a jour l'utilisateur selon son id
        if (password_verify($motDePasse, $resultat['UTI_MOTDEPASS'])) {
            $updateUtilisateur = $mysqlClient->prepare("UPDATE CB_UTILISATEUR SET UTI_NOM = :nom WHERE UTI_ID = :id");
            // attribution des variables
            $updateUtilisateur->execute([
                'nom' => $nom,
                'id' => $idUti,
            ]);
            // nombre de changements incrémenté de 1
            $nbChangements += 1;
            } else {
                // si les mots de passe ne correspondent pas, retour a login_changer_identifiants avec le statut refus
                header('Location: Login_Changer_Identifiants.php?statut=refus');
            }

    } 

    if (isset($_POST['motDePassenom'])) {
        // attribution des variables
        $prenom = $_POST['prenom'];
        $motDePasse = $_POST['motDePasseprenom'];

        // ajout de la base de donnée dans la page
        require_once('crud/BDD_Connexion.php');
        // connexion à la base de donnée avec dbConnect()
        $mysqlClient = dbConnect();

        // requete pour récupérer lutilisateur selon son id
        $Utilisateur = $mysqlClient->prepare("SELECT * FROM CB_UTILISATEUR WHERE UTI_ID = :id");
        // attribution des variables
        $Utilisateur->execute([
            'id' => $idUti,
        ]);
        $resultat = $Utilisateur->fetch();

        // si les mots de passe correspondent, requete pour mettre a jour l'utilisateur selon son id
        if (password_verify($motDePasse, $resultat['UTI_MOTDEPASS'])) {
            $updateUtilisateur = $mysqlClient->prepare("UPDATE CB_UTILISATEUR SET UTI_PRENOM = :prenom WHERE UTI_ID = :id");
            // attribution des variables
            $updateUtilisateur->execute([
                'prenom' => $prenom,
                'id' => $idUti,
            ]);
            // nombre de changements incrémenté de 1
            $nbChangements += 1;
            } else {
                // si les mots de passe ne correspondent pas, retour a login_changer_identifiants avec le statut refus
                header('Location: Login_Changer_Identifiants.php?statut=refus');
            }

    } 
    
    // verification si un nouveau mot de passe a été entré
    if (isset($_POST['motDePasseMDP'])) {
        // attribution des variables
       $newMotDePasse = $_POST['newMotDePasse'];
       $motDePasse = $_POST['motDePasseMDP'];
       // hashage du nouveau mot de passe
       $hashedPassword = password_hash($newMotDePasse, PASSWORD_DEFAULT);
   
       // ajout de la base de donnée dans la page
       require_once('crud/BDD_Connexion.php');
       // connexion à la base de donnée avec dbConnect()
       $mysqlClient = dbConnect();

       // requete pour récupérer l'utilisateur selon son id
       $Utilisateur = $mysqlClient->prepare("SELECT * FROM CB_UTILISATEUR WHERE UTI_ID = :id");
       // attribution des variables
       $Utilisateur->execute([
           'id' => $idUti,
       ]);
       $resultat = $Utilisateur->fetch();

       // vérification avec password_verify si le mot de passe qui a été entré correspond a celui dans la base de donnée (qui est donc crypté)
       if (password_verify($motDePasse, $resultat['UTI_MOTDEPASS'])) {
           // si les mots de passe correspondent, requete pour mettre a jour l'utilisateur selon son id
           $updateUtilisateur = $mysqlClient->prepare("UPDATE CB_UTILISATEUR SET UTI_MOTDEPASS = :mdp WHERE UTI_ID = :id");
           // attribution des variables
           $updateUtilisateur->execute([
               'mdp' => $hashedPassword,
               'id' => $idUti,
           ]);
           // nombre de changements incrémenté de 1
           $nbChangements += 1;
       } else {
           // si les mots de passe ne correspondent pas, retour a login_changer_identifiants avec le statut refus
           header('Location: Login_Changer_Identifiants.php?statut=refus');
       }

    } else {
        // si rien n'a été modifié, retour a Login_Changer_Identifiants
        header('Location:Login_Changer_Identifiants.php');
    }

    if ($nbChangements > 0) {
        // si le nombre de changements est supérieur a 0, redirection vers Login_Changer_Identifiants avec le statut accepté
        header('Location: Login_Changer_Identifiants.php?statut=accepté');
    }
} else {
    // si aucun utilisateur n'est connecté, retour à l'index
    header('Location:Index.php');
}



