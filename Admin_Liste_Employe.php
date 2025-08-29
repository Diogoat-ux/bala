<!-- DIOGO -->



<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8" />
    <link rel="stylesheet" href="css/EmployeAffichage.css" />
    <title>Liste des employés</title>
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



        // si statu est enregistré et qu'il contient la valeur modifier ca affiche un message (voir admin_employe_changer_statut)
        if (isset($_GET['statut']) && $_GET['statut'] == 'modifié') {
        ?>
            <script>
                openPopup('Succès', "Statut modifié", 3000);
            </script>
        <?php
        }

        ?>


        <h1>Voici les employés</h1>
        <!-- formulaire pour filtrer les employes -->
        <div id="formulaireFiltre">
            <div class="input-group">
                <label class="lbl_input" for="nom">Nom :</label>
                <input class="input" type="text" id="nom" name="nom">
            </div>
            <div class="input-group">
                <label class="lbl_input" for="prenom">Prenom :</label>
                <input class="input" type="text" id="prenom" name="prenom">
            </div>
            <div class="input-group">
                <label class="lbl_input" for="email">Email :</label>
                <input class="input" type="email" id="email" name="email">
            </div>
            <div class="input-group">
                <label class="lbl_input" for="tel">Tel :</label>
                <input class="input" type="number" id="tel" name="tel">
            </div>
            <div class="input-group">
                <label class="lbl_input" for="date">Date :</label>
                <input class="input" type="date" id="date" name="date">
            </div>
            <div class="input-group">
                <select class="input" id="stat" name="stat">
                    <option value="">-- Sélectionner un statut --</option>
                    <option value="ARCHIVE">ARCHIVE</option>
                    <option value="NON-ARCHIVE" selected>NON-ARCHIVE</option>
                </select>
            </div>
            <!-- quand le bouton est cliqué, ça appelle la fonction loadEmploye() -->
            <button class="btn" onclick="loadEmploye()">Envoyer</button>
        </div>
        <div id="tableauEmploye"> </div>
        <script>
            function loadEmploye() {
                var xmlhttp = new XMLHttpRequest();
                xmlhttp.onreadystatechange = function() {
                    // verification s'il n'y a aucun probleme
                    if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
                        document.getElementById('tableauEmploye').innerHTML = this.responseText
                    }
                };
                //Saïam m'a aidé pour le javascript
                // reception des données et traitement
                var data = "";
                if (document.getElementById('nom').value != "") {
                    data += "&nom=" + document.getElementById('nom').value;
                }
                if (document.getElementById('prenom').value != "") {
                    data += "&prenom=" + document.getElementById('prenom').value;
                }
                if (document.getElementById('email').value != "") {
                    data += "&email=" + document.getElementById('email').value;
                }
                if (document.getElementById('tel').value != "") {
                    data += "&tel=" + document.getElementById('tel').value;
                }
                if (document.getElementById('date').value != "") {
                    data += "&date=" + document.getElementById('date').value;
                }
                if (document.getElementById('stat').value != "") {
                    data += "&stat=" + document.getElementById('stat').value;
                }

                // redirection vers Admin_Liste_Employe_Avec_Filtre avec la methode post
                xmlhttp.open("POST", "Admin_Liste_Employe_Avec_Filtre.php"); //la page a appeler (page de modification / insertion etc...)
                xmlhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
                xmlhttp.send(data);
            }
            // appel de la fonction loadEmploye() dès le chargement de la page
            loadEmploye();
        </script>
    </section>
    <!-- include du footer pour pouvoir l'afficher -->
    <?php include("includes/Footer.php"); ?>
</body>

</html>