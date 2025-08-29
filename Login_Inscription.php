<!-- DIOGO -->
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8" />
    <link rel="stylesheet" href="css/styleInscriptionForm.css" />
    <title>Créez votre compte</title>
</head>

<body>
    <!-- include du header pour pouvoir l'afficher -->
    <?php include("includes/Header.php"); ?>
    <section>
        <?php
        if (isset($_SESSION['UTI_ID'])) {
            header('Location: index.php');
            exit();
        }
        ?>

        <div>
            <!-- formulaire d'inscription -->
            <div id="formulaireInscription">
                <fieldset>
                    <div class="input-group">
                        <label class="lbl_input" for="prenom">Prenom:</label>
                        <input class="input" type="text" id="prenom" name="prenom" required><br><br>
                    </div>
                    <div class="input-group">
                        <label class="lbl_input" for="nom">Nom:</label>
                        <input class="input" type="text" id="nom" name="nom" required><br><br>
                    </div>
                    <div class="input-group">
                        <label class="lbl_input" for="numeroTel">Num tel:</label>
                        <input class="input" type="number" id="numeroTel" name="numeroTel" required><br><br>
                    </div>
                    <div class="input-group">
                        <label class="lbl_input" for="mail">Email:</label>
                        <input class="input" type="email" id="mail" name="mail" required><br><br>
                    </div>
                    <div class="input-group">
                        <label class="lbl_input" for="motDePasse">Mot de passe:</label>
                        <input class="input" type="password" id="motDePasse" name="motDePasse" required><br><br>
                    </div>
                </fieldset>
                <button class="btn" id="submit">Soumettre</button>
            </div>

            <script>
                // quand le bouton subit est cliqué, démarrage de la fonction
                document.getElementById('submit').addEventListener('click', function() {
                    var xmlhttp = new XMLHttpRequest();
                    // verification s'il n'y a aucun problème
                    xmlhttp.onreadystatechange = function() {
                        if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
                            var jsonData = JSON.parse(xmlhttp.responseText);
                            if (jsonData.success) {
                                // si l'inscription est réussie, ca affiche un message et ca met les champs vide (voir login_nouvel_utilisateur)
                                openPopup('Succès', jsonData.message, 3000);
                                document.getElementById('prenom').value = null;
                                document.getElementById('nom').value = null;
                                document.getElementById('numeroTel').value = null;
                                document.getElementById('mail').value = null;
                                document.getElementById('motDePasse').value = null;
                            } else {
                                // si l'inscription a échoué, ca affiche un message (voir login_nouvel_utilisateur)
                                openPopup('Erreur', jsonData.message, 3000);
                            }
                        }
                    };
                    //reception des donnée et traitement
                    var prenom = document.getElementById('prenom').value;
                    var nom = document.getElementById('nom').value;
                    var numeroTel = document.getElementById('numeroTel').value;
                    var mail = document.getElementById('mail').value;
                    var inputMotDePasse = document.getElementById('motDePasse');
                    var motDePasse = inputMotDePasse.value

                    var data = "prenom=" + prenom +
                        "&nom=" + nom +
                        "&numeroTel=" + numeroTel +
                        "&mail=" + mail +
                        "&motDePasse=" + motDePasse;
                    // redirection vers login_nouvel_utilisateur avec la méthode post
                    xmlhttp.open("POST", "Login_Nouvel_Utilisateur.php");
                    xmlhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
                    xmlhttp.send(data);


                });
            </script>
        </div>

    </section>
    <!-- include du footer pour pouvoir l'afficher -->
    <?php include("includes/Footer.php"); ?>
</body>

</html>