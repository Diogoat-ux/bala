<!-- DIOGO -->
<?php
// Monsieur Quinlan m'a montré un code avec chatgpt (modifié)
// https://chatgpt.com/c/66fd4bf1-4c70-8012-a293-668bc8bc6b92
// https://chatgpt.com/c/66ffa5a3-5230-8012-809c-43713a292e8f

// Connexion à la base de données
// ajout de la base de donnée dans la page
require_once('crud/BDD_Connexion.php');
// connexion à la base de donnée avec dbConnect()
$mysqlClient = dbConnect();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = $_POST['email'];

    // Vérifier si l'utilisateur existe
    $verifMail = $mysqlClient->prepare('SELECT * FROM CB_UTILISATEUR WHERE UTI_EMAIL = :email');
    $verifMail->execute(['email' => $email]);
    $User = $verifMail->fetch();

    if ($User) {
        // token genere aléatoirement
        $token = bin2hex(random_bytes(32));
        // date d'expiration  30minutes apres la réception
        $expires_at = date('Y-m-d H:i:s', strtotime('+30 minutes'));
        
        // Sauvegarder le token et la date d'expiration dans la base de données
        $updateUti = $mysqlClient->prepare('UPDATE CB_UTILISATEUR SET UTI_RESET_MOTDEPASS = :token, RESET_MDO_EXPIRE = :expire WHERE UTI_EMAIL = :email');
        $updateUti->execute([
            'token' => $token,
            'expire' => $expires_at,
            'email' => $email
        ]);
        // recupérer nom et prenom
        $nom = $User['UTI_NOM'];
        $prenom = $User['UTI_PRENOM'];

        // Envoyer un email avec le lien de réinitialisation
        $headers = "From: diogo.flrsm@eduge.ch\r\n";
        $headers .= "Content-Type: text/html; charset=UTF-8";
        
        // lien de réinitialisation du mdp et preparation envoi du mail
        $lienReset = "<a href=\"https://www.esig-sandbox.ch/2425_grep/t24_bala/v21/Changer_MDP.php?token=" . $token . "\">Cliquez ici pour changer le mot de passe</a>";
        $subject = "Réinitialisation de votre mot de passe";
        $message = "
        <section>
            <p>Bonjour, $prenom $nom</p>
            <p>Voici le lien pour réintialiser votre mot de passe, ne le partagez avec personne</p>
            <p>Si vous n'avez pas demandé à recevoir ce lien, aucune action de votre part n'est nécessaire</p>
            <p>Le lien est valable pendant 30 minutes</p>
            <a>$lienReset</a>
        </section>";
        
        // envoi du mail
        mail($email, $subject, $message, $headers);

        // redirection si le mail est envoyé
        header('Location: index.php?mail=send');
    } else {
        // redirection si la personne n'a pas de compte
        header('Location: index.php?mail=pasInscrit');
    }
}
?>