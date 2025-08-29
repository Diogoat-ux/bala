<!-- DIOGO -->
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8" />
    <link rel="stylesheet" href="css/IdeeAffichage.css" />
    <title>Liste des idées</title>
</head>

<body>

    <!-- include du header pour pouvoir l'afficher -->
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
        <?php
        // si statu est enregistré et qu'il contient la valeur modifier ca affiche un message (voir idee_changer_statut)
        if (isset($_GET['statu']) && $_GET['statu'] == 'modifier') {
        ?>
            <script>
                openPopup('Succès', "Le statut a été modifié", 3000);
            </script>
        <?php
            // si info est enregistré et qu'il contient la valeur modifier ca affiche un message (voir idee_validation_modif)
        } elseif (isset($_GET['info']) && $_GET['info'] == 'modifier') {
        ?>
            <script>
                openPopup('Succès', "Les informations ont été modifiées", 3000);
            </script>
        <?php
        }

        ?>


        <h1>Voici les idées données</h1>
        <!-- formulaire pour filtrer les idées -->
        <div id="formulaireFiltre">
            <div class="input-group">
                <label class="lbl_input" for="contenu">Contenu :</label>
                <input class="input" type="text" id="contenu" name="contenu">
            </div>
            <div class="input-group">
                <select class="input" id="stat" name="stat">
                    <option value="">-- Sélectionner un statut --</option>
                    <option value="ARCHIVE">ARCHIVE</option>
                    <option value="NON-ARCHIVE" selected>NON-ARCHIVE</option>
                </select>
            </div>
            <!-- quand le bouton est cliqué, ca appelle la fonction loadIdee() -->
            <button class="btn" onclick="loadIdee()">Envoyer</button>
        </div>
        <div id="tableauIdee"> </div>
        <script>
            function loadIdee() {
                var xmlhttp = new XMLHttpRequest();
                xmlhttp.onreadystatechange = function() {
                    // verification s'il n'y a aucune erreur
                    if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
                        document.getElementById('tableauIdee').innerHTML = this.responseText
                    }
                };
                //Saïam m'a aidé pour le javascript
                var data = "";
                // reception des données et traitement
                if (document.getElementById('contenu').value != "") {
                    data += "&contenu=" + document.getElementById('contenu').value;
                }
                if (document.getElementById('stat').value != "") {
                    data += "&stat=" + document.getElementById('stat').value;
                }

                // redirection vers idee_avec_filtre avec la methode post
                xmlhttp.open("POST", "Idee_Avec_Filtre.php");
                xmlhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
                xmlhttp.send(data);
            }
            // appel de la fonction loadIdee() dès le chargement de la page
            loadIdee();
        </script>
    </section>
    <!-- include du footer pour pouvoir l'afficher -->
    <?php include("includes/Footer.php"); ?>
</body>

</html>