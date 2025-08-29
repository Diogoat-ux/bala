<!-- DIOGO -->
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8" />
    <link rel="stylesheet" href="css/styleFormChangeId.css" />
    <title>Changer les identifiants</title>
</head>

<body>
    <!-- include du header pour pouvoir l'afficher -->
    <?php include("includes/Header.php");

    // verificaction si un utilisateur est connecté avec la session
    if (isset($_SESSION['UTI_ID'])) {
        // si statut est enregistré et qu'il contient la valeur refus ça affiche un message
        if (isset($_GET['statut']) && $_GET['statut'] == 'refus') {
    ?>
            <script>
                openPopup('Erreur', "Changements non effectués", 3000);
            </script>
        <?php
            // si statut est enregistré et qu'il contient la valeur accepté ça affiche un message
        } elseif (isset($_GET['statut']) && $_GET['statut'] == 'accepté') {
        ?>
            <script>
                openPopup('Succès', "Changements effectués", 3000);
            </script>
        <?php
        }

        // recupération des variables
        $utiID = $_SESSION['UTI_ID'];

        // connexion à la base de donnée avec dbConnect()
        $mysqlClient = dbConnect();

        // requete pour récupérer l'utilisateur selon son id
        $Utilisateur = $mysqlClient->prepare("SELECT * FROM CB_UTILISATEUR WHERE UTI_ID = :id");
        // attribution des variables
        $Utilisateur->execute([
            'id' => $utiID,
        ]);
        $donneeUti = $Utilisateur->fetch(PDO::FETCH_ASSOC);


        ?>
        <section>
            <div id=formChangeID>
                <!-- formulaire pour pouvoir modifier le mail/telephone/mot de passe et rdirection dans Login_Validation_Changement_identifiants-->
                <form class="input-group" action="Login_Validation_Changement_identifiants.php" method="POST">
                    <fieldset>
                        <label class="input-lbl" for="nom">Nouveau nom:</label>
                        <input class="input" type="text" id="nom" name="nom" required value="<?= htmlspecialchars($donneeUti['UTI_NOM']); ?>"><br><br>

                        <label class="input-lbl" for="motDePassenom">Confirmer mot de passe:</label>
                        <input class="input" type="password" id="motDePassenom" name="motDePassenom"><br><br>

                    </fieldset>

                    <fieldset>
                        <label class="input-lbl" for="prenom">Nouveau prénom:</label>
                        <input class="input" type="text" id="prenom" name="prenom" required value="<?= htmlspecialchars($donneeUti['UTI_PRENOM']); ?>"><br><br>

                        <label class="input-lbl" for="motDePasseprenom">Confirmer mot de passe:</label>
                        <input class="input" type="password" id="motDePasseprenom" name="motDePasseprenom"><br><br>

                    </fieldset>

                    <fieldset>
                        <label class="input-lbl" for="mail">Nouveau mail:</label>
                        <!-- htmlspecialchars($userData['UTI_EMAIL']) sert a afficher automatiquement les données de lutilisateur -->
                        <input class="input" type="email" id="mail" name="mail" required value="<?= htmlspecialchars($donneeUti['UTI_EMAIL']); ?>"><br><br>

                        <label class="input-lbl" for="motDePasseMail">Confirmer mot de passe:</label>
                        <input class="input" type="password" id="motDePasseMail" name="motDePasseMail"><br><br>
                    </fieldset>

                    <fieldset>
                        <label class="input-lbl" for="tel">Nouveau tel:</label>
                        <!-- htmlspecialchars($userData['UTI_NUM_TEL']) sert a afficher automatiquement les données de lutilisateur -->
                        <input class="input" type="number" id="tel" name="tel" required value="<?= htmlspecialchars($donneeUti['UTI_NUM_TEL']); ?>"><br><br>

                        <label class="input-lbl" for="motDePasseTel">Confirmer mot de passe:</label>
                        <input class="input" type="password" id="motDePasseTel" name="motDePasseTel"><br><br>

                    </fieldset>

                    <fieldset>
                        <label class="input-lbl" for="newMotDePasse">Nouveau mot de passe:</label>
                        <input class="input" type="password" id="newMotDePasse" name="newMotDePasse"><br><br>

                        <label class="input-lbl" for="motDePasseMDP">Confirmer mot de passe:</label>
                        <input class="input" type="password" id="motDePasseMDP" name="motDePasseMDP"><br><br>

                        <button class="btn" type="submit">Changer</button>
                    </fieldset>

                </form>

            </div>
        </section> <?php
                } else {
                    // si aucun utilisateur n'est connecté, retour a l'index
                    header('Location: index.php');
                }


                // <!-- include du footer pour pouvoir l'afficher -->
                include("includes/Footer.php"); ?>
</body>

</html>