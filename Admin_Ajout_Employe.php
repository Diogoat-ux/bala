<!-- DIOGO -->
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8" />
    <link rel="stylesheet" href="css/styleInscriptionForm.css" />
    <title>Ajout d'employé</title>
</head>

<body>
    <?php include("includes/Header.php"); ?>
    <section>

        <?php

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
        <div>
            <!-- formulaire pour ajouter un nouvel employé -->
            <div id="formulaireInscription">
                <fieldset>
                    <div class="input-group">
                        <label class="input-lbl" for="prenom">Prenom:</label>
                        <input class="input" type="text" id="prenom" name="prenom" required><br><br>
                    </div>
                    <div class="input-group">
                        <label class="input-lbl" for="nom">Nom:</label>
                        <input class="input" type="text" id="nom" name="nom" required><br><br>
                    </div>
                    <div class="input-group">
                        <label class="input-lbl" for="numeroTel">Num tel:</label>
                        <input class="input" type="number" id="numeroTel" name="numeroTel" required><br><br>
                    </div>
                    <div class="input-group">
                        <label class="input-lbl" for="mail">Email:</label>
                        <input class="input" type="email" id="mail" name="mail" required><br><br>
                    </div>
                    <div class="input-group">
                        <label class="input-lbl" for="date">Date d'embauche:</label>
                        <input class="input" type="date" id="date" name="date" required><br><br>
                    </div>
                </fieldset>
                <button class="btn" id="submit">Soumettre</button>
            </div>

            <script>
                // quand le bouton submit est cliqué, démarrage de la fonction
                document.getElementById('submit').addEventListener('click', function() {
                    var xmlhttp = new XMLHttpRequest();
                    // verification s'il n'y a aucun problème
                    xmlhttp.onreadystatechange = function() {
                        if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
                            var jsonData = JSON.parse(xmlhttp.responseText);
                            if (jsonData.success) {
                                // si l'ajout a été fait, un message est affiché et les champs sont mis a null (voir Admin_validation_ajout_employe)
                                openPopup('Succès', jsonData.message, 3000);
                                document.getElementById('prenom').value = null;
                                document.getElementById('nom').value = null;
                                document.getElementById('numeroTel').value = null;
                                document.getElementById('mail').value = null;
                                document.getElementById('date').value = null;
                            } else {
                                // si l'ajout n'a pas été fait, un message est affiché (voir Admin_validation_ajout_employe)
                                openPopup('Erreur', jsonData.message, 3000);
                            }
                        }
                    };
                    //reception des données et traitement 
                    var prenom = document.getElementById('prenom').value;
                    var nom = document.getElementById('nom').value;
                    var numeroTel = document.getElementById('numeroTel').value;
                    var mail = document.getElementById('mail').value;
                    var date = document.getElementById('date').value;


                    var data = "prenom=" + prenom +
                        "&nom=" + nom +
                        "&numeroTel=" + numeroTel +
                        "&mail=" + mail +
                        "&date=" + date;
                    // redirection vers Admin_validation_ajout_employe avec la methode post
                    xmlhttp.open("POST", "Admin_Validation_Ajout_Employe.php"); //la page a appeler (page de modification / insertion etc...)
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