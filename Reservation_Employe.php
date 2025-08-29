<!-- DIOGO -->
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8" />
    <link rel="stylesheet" href="css/styleReservationEmploye.css" />
    <title>Liste des réservations</title>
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
        if ($type == 'CLIENT') {
            header('Location: index.php');
            exit();
        }

        ?>
        <?php
        // ajout de la base de donnée dans la page
        require_once('crud/BDD_Connexion.php');
        // connexion à la base de donnée avec dbConnect()
        $mysqlClient = dbConnect();

        //  requete pour récupérer toutes les reservations
        $req = $mysqlClient->prepare("SELECT * FROM CB_RESERVATION");
        $req->execute();
        $uneRese = $req->fetchAll(PDO::FETCH_ASSOC);

        // si le statu est enregistré et contient la valeur modifier ca affiche un message (voir reservation_changer_statut)
        if (isset($_GET['statut']) && $_GET['statut'] == 'modifié') {
        ?>
            <script>
                openPopup('Succès', "Le statut a été modifié", 3000);
            </script>
        <?php
            // si le statu est enregistré et contient la valeur modifier ca affiche un message (voir reservation_validation_modif)
        } 
        if (isset($_GET['info']) && $_GET['info'] == 'modifié') {
        ?>
            <script>
                openPopup('Succès', "Les informations ont été modifiées", 3000);
            </script>
        <?php
        }
        if (isset($_GET['info']) && $_GET['info'] == 'heuredim') {
            ?>
                <script>
                    openPopup('Erreur', "Heure non valide (Dimanche : 08:00 - 21:00)", 3000);
                </script>
            <?php
        } 
        if (isset($_GET['info']) && $_GET['info'] == 'heure') {
        ?>
            <script>
                openPopup('Erreur', "Heure non valide (07:00 - 21:00)", 3000);
            </script>
        <?php
        }
        ?>
        <h1>Voici les réservations
        </h1>


        <div id="formulaireFiltre">
            <!-- formulaire pour filtrer les reservations -->
            <div class="input-group">
                <label class="lbl_input" for="nom">Nom :</label>
                <input class="input" type="text" id="nom" name="nom">
            </div>

            <div class="input-group">
                <label class="lbl_input" for="date">Date :</label>
                <input class="input" type="date" id="date" name="date">

            </div>

            <div class="input-group">
                <select class="input" id="stat" name="stat">
                    <option value="">-- Sélectionner un statut --</option>
                    <option value="EN-ATTENTE" selected>EN-ATTENTE</option>
                    <option value="TERMINE">TERMINE</option>
                    <option value="ANNULE">ANNULE</option>
                </select>

            </div>
            <legend>exterieur :</legend>
            <label for="oui">
                <input type="radio" id="oui" name="exte" value="oui">
                oui
            </label>
            <label for="non">
                <input type="radio" id="non" name="exte" value="non">
                non
            </label>
            <label for="rien">
                <input type="radio" id="rien" name="exte" value="rien" checked>
                rien
            </label>
            <!-- quand le bouton est cliqué ca appelle la fonction loadReservation() -->
            <button class="btn" onclick="loadReservation()">Envoyer</button>
        </div>

        <div id="tableauRese"></div>
        <script>
            function loadReservation() {
                var xmlhttp = new XMLHttpRequest();
                xmlhttp.onreadystatechange = function() {
                    // verification s'il n'y a aucune erreur
                    if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
                        document.getElementById('tableauRese').innerHTML = this.responseText
                    }
                };
                //Saïam m'a aidé pour le javascript
                var data = "";
                // reception des données et traitement
                if (document.getElementById('nom').value != "") {
                    data += "&nom=" + document.getElementById('nom').value;
                }
                if (document.getElementById('date').value != "") {
                    data += "&date=" + document.getElementById('date').value;
                }
                if (document.getElementById('stat').value != "") {
                    data += "&stat=" + document.getElementById('stat').value;
                }
                var exte = document.querySelector('input[name="exte"]:checked');
                if (exte.value != "rien") {
                    data += "&exte=" + exte.value;
                }
                // redirection vers reservation_avec_filtre
                xmlhttp.open("POST", "Reservation_Avec_Filtre.php"); //la page a appeler (page de modification / insertion etc...)
                xmlhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
                xmlhttp.send(data);
            }
            // appel de la fonction loadReservation() dès le chargement de la page
            loadReservation();
        </script>
    </section>
    <!-- include du footer pour pouvoir l'afficher -->
    <?php include("includes/Footer.php"); ?>
</body>

</html>