<!-- DIOGO -->
<head>
    <meta charset="utf-8" />
    <title>Accueil</title>
    <link rel="stylesheet" href="css/styleChangerMDP.css" />
</head>
<body>
    <!-- include du header pour pouvoir l'afficher -->
    <?php 
        include("includes/Header.php"); 

// Monsieur Quinlan m'a montré un code avec chatgpt (modifié)
// https://chatgpt.com/c/66fd4bf1-4c70-8012-a293-668bc8bc6b92
// https://chatgpt.com/c/66ffa5a3-5230-8012-809c-43713a292e8f
       
?>
<section>
    <?php
        // ajout de la base de donnée dans la page
        require_once('crud/BDD_Connexion.php');
        // connection à la base de donnée ave la fonction dbConnect()
        $mysqlClient = dbConnect();

        if (isset($_GET['token'])) {
            $token = $_GET['token'];
        
            // Rechercher l'utilisateur avec ce token et vérifier si le token est encore valide
            $verifToken = $mysqlClient->prepare('SELECT * FROM CB_UTILISATEUR WHERE UTI_RESET_MOTDEPASS = :token AND RESET_MDO_EXPIRE > NOW()');
            $verifToken->execute(['token' => $token]);
            $User = $verifToken->fetch();
        
            if ($User) { ?>
                <!-- Formulaire pour entrer le nouveau mot de passe -->
                <h1>Entrez votre nouveau mot de passe</h1>
                <div id="formulaireChangerMDP">
                    <fieldset>
                        <form class="input-group" action="Valider_Changer_MDP.php" method="POST">
                            <label class="lbl-input" for="newPass">Nouveau mot de passe :</label>
                            <input class="input" type="password" name="newPass" id="newPass" required>
                            <!-- Champ caché pour transmettre l'ID utilisateur -->
                            <input type="hidden" name="user_id" value="<?php echo $User['UTI_ID']; ?>">
                            <input class="btn" type="submit" value="Réinitialiser le mot de passe">
                        </form> 
            </fieldset>
                </div>
            <?php
                
            } else {
                // redirection si le token est expiré ou invalide
                header('Location: index.php?token=expired');
            }
        } else {
            // redirection si le token nest pas trouvé
            header('Location: index.php?token=notDefined');
        }
        
        ?>
        
        

    
    </section>
    
     <!-- include du footer pour pouvoir l'afficher -->
    <?php include("includes/Footer.php"); ?>
</body>
</html>
