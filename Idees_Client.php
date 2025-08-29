<!-- DIOGO -->
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8" />
    <link rel="stylesheet" href="css/styleFormIdee.css" />
    <title>Donnez votre idée</title>
</head>

<body>
    <!-- include du header pour pouvoir l'afficher -->
    <?php include("includes/Header.php");

    // véfification si un utilisateur est connecté avec la session
    if (!isset($_SESSION['UTI_ID'])) {
        header('Location: index.php');
        exit();
    }


    $type = $_SESSION['UTI_TYPE'];
    if ($type == 'ADMINISTRATEUR' || $type == 'EMPLOYEE') {
        header('Location: index.php');
        exit();
    }

    ?>
    <section>

        <div id="formulaireIdee">
            <fieldset>
                <!-- formulaire pour envoyer une idée -->
                <div class="input-group">
                    <label class="lbl_input" for="contenu">Donnez vos idées !</label>
                    <textarea class="input" type="text" id="contenu" name="contenu" maxlength="240" required></textarea>
                </div>


            </fieldset>
            <!-- bouton pour soummetre le fomulaire -->
            <button class="btn" id="submit">Soumettre</button>
            <script>
                // si on clique sur le bouton 'submit', ca déclenche la fonction
                document.getElementById('submit').addEventListener('click', function() {
                    var xmlhttp = new XMLHttpRequest();
                    // vérification s'il n'y a aucune erreur
                    xmlhttp.onreadystatechange = function() {
                        if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
                            var jsonData = JSON.parse(xmlhttp.responseText);
                            if (jsonData.success) {
                                // si l'idée est enregistrée, un message est affiché (voir idee_formulaire_insertion)
                                openPopup('Succès', jsonData.message, 3000);
                            } else {
                                // si l'idée n'est pas enregistrée, un message est affiché (voir idee_formulaire_insertion)
                                openPopup('Erreur', jsonData.message, 3000);
                            }
                        }
                    };
                    //reception des données et traitement
                    var contenu = document.getElementById('contenu').value;
                    var data = "contenu=" + contenu;

                    // redirection vers idee_formulaire_insertion avec la méthode post
                    xmlhttp.open("POST", "Idee_Formulaire_Insertion.php"); //la page a appeler (page de modification / insertion etc...)
                    xmlhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
                    xmlhttp.send(data);

                    // quand l'idee est enregistrée, mettre la veleur null dans le formulaire
                    document.getElementById('contenu').value = null;
                });
            </script>
        </div>
    </section>
    <!-- include du footer pour pouvoir l'afficher -->
    <?php include("includes/Footer.php"); ?>
</body>

</html>