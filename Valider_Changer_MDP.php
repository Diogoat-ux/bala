<!-- DIOGO -->
<?php
// Monsieur Quinlan m'a montré un code avec chatgpt (modifié)
// https://chatgpt.com/c/66fd4bf1-4c70-8012-a293-668bc8bc6b92
// https://chatgpt.com/c/66ffa5a3-5230-8012-809c-43713a292e8f
// recupération des variables
$user_id = $_POST['user_id'];
$newPass = $_POST['newPass'];
// hashage du mot de passe
$hashedPassword = password_hash($newPass, PASSWORD_DEFAULT);

 // ajout de la base de donnée dans la page
 require_once('crud/BDD_Connexion.php');
 // connexion à la base de donnée avec dbConnect()
 $mysqlClient = dbConnect();

//  requete pour mettre a jour le mot de passe selon l'id de l'utilisateur
$updateUtilisateur = $mysqlClient->prepare("update CB_UTILISATEUR SET UTI_MOTDEPASS = :newPass, UTI_RESET_MOTDEPASS = NULL, RESET_MDO_EXPIRE = NULL WHERE UTI_ID = :id");
// attribution des variables
$updateUtilisateur->execute(['newPass' => $hashedPassword,
                'id' => $user_id]);

// retour a la base index avec comme attribut que le mot de passe est mis a jour
header('Location: index.php?password=changed');


