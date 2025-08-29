<!-- DIOGO et SAIAM (Partie menu du jours)-->
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8" />
    <link rel="stylesheet" href="css/styleReservationForm.css" />
    <title>Réservez une table</title>
</head>

<body>
    <!-- include du header pour pouvoir l'afficher -->
    <?php
    include("includes/Header.php");
    ?>
    <section>


 
    <div class="section_calendrier">
        <div id="calendrier_container">
        </div>
    </div>
        <div id="formulaireReservation" style="flex:1">

            <h1>Veuillez remplir tout les champs s'il vous plaît</h1>
            <?php
            //récuperation de la date en get
            $date = date('Y-m-d');
            if (isset($_GET['date']) && !empty($_GET['date'])) {
                $date = $_GET['date'];
            }

            // verification si un utilisateur est connecté
            if (isset($_SESSION['UTI_ID'])) {
                // récupération de l'id de la personne
                $idUtilisateur = $_SESSION['UTI_ID'];
                // ajout de la base de donnée dans la page
                require_once('crud/BDD_Connexion.php');
                // connexion à la base de donnée avec dbConnect()
                $mysqlClient = dbConnect();

                //  requete pour récupérer l'utilisateur selon son id
                $Utili = $mysqlClient->prepare("SELECT * FROM CB_UTILISATEUR WHERE UTI_ID LIKE :id");
                // attribution des variables
                $Utili->execute(['id' => $idUtilisateur]);
                $user = $Utili->fetch(PDO::FETCH_ASSOC);
            ?>

                <fieldset>
                    <legend>Informations Personnelles</legend>
                    <div class="input-group">
                        <label class="lbl_input" for="nom">Nom :</label>
                        <!-- si l'utilisateur est connecté, ca affiche automatiquement son nom -->
                        <input class="input" type="text" id="nom" name="nom" required value='<?= $user['UTI_NOM'] ?>'><br><br>
                    </div>
                    <div class="input-group">
                        <label class="lbl_input" for="contact">Contact :</label>
                        <!-- si l'utilisateur est connecté, ca affiche automatiquement son numéro de telephone -->
                        <input class="input" type="text" id="contact" name="contact" required value='<?= $user['UTI_NUM_TEL'] ?>'><br><br>
                    </div>
                </fieldset> <?php
                        } else {
                            ?>

                <fieldset>
                    <legend>Informations Personnelles</legend>
                    <div class="input-group">
                        <label class="lbl_input" for="nom">Nom :</label>
                        <input class="input" type="text" id="nom" name="nom" required><br><br>
                    </div>
                    <div class="input-group">
                        <label class="lbl_input" for="contact">Contact :</label>
                        <input class="input" type="text" id="contact" name="contact" required><br><br>
                    </div>
                </fieldset> <?php
                        }
                            ?>
            <p>
            <fieldset>
                <legend>Informations Réservation</legend>
                <!--<div class="input-group">
                    <label class="lbl_input" for="date">Date :</label>
                    <input class="input" type="date" id="date" name="date" value="" required><br><br>
                </div>!-->   
                <input class="input" type="date" id="date" name="date" value="" required hidden>
                <div class="input-group">
                    <label class="lbl_input" for="heure">Heure :</label>
                    <input class="input" type="time" id="heure" name="heure" required><br><br>
                </div>
                <div class="input-group">
                    <label class="lbl_input" for="nbPers">Nombre de personnes :</label>
                    <input class="input" type="number" id="nbPers" name="nbPers" required><br><br>
                </div>
                Tables extérieures?
                <label for="exterieur">Oui</label>
                <input type="checkbox" id="exterieur" name="exterieur" value="Oui"><br><br>

                <p>Menu du jour?</p>
                <div class="ReservationMenu">

                    <div class="input-group">
                        <label class="lbl_input" for="nbMenuCarne">Carné</label>
                        <input class="input" type="number" id="nbMenuCarne" name="nbMenuCarne" value="0" step="1" min="0">
                    </div>
                    <div class="input-group">
                        <label class="lbl_input" for="nbMenuVege">Vegetarien</label>
                        <input class="input" type="number" id="nbMenuVege" name="nbMenuVege" value="0" step="1" min="0">
                    </div>
                </div>


            </fieldset>
            <!-- // Saïam m'a aidé pour  la partie javascript -->
            <button class="btn" id="submit">Soumettre</button>
            <script>
                document.getElementById('submit').addEventListener('click', function() {
                    var xmlhttp = new XMLHttpRequest();
                    // verification s'il n'y a aucun probleme
                    xmlhttp.onreadystatechange = function() {
                        if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
                            var jsonData = JSON.parse(xmlhttp.responseText);
                            if (jsonData.success) {
                                // si la réservation est enregistrée, affiche un message, met a zéro les champs et enleve les potentielles mises en forme
                                
                                
                                window.location.href = 'index.php?reservation=enregistre';
                            } else {
                                // si la reservation n'a pas été enregistrée, ca affiche un message selon ce qui pose probleme
                                if (jsonData.quoi == 'date') {
                                    // si cest la date qui passe pas
                                    openPopup('Erreur', jsonData.message, 3000);
                                    // chatgpt pour mettre en evidence si la date est non valide
                                    document.getElementById('date').style.border = '4px solid red';
                                } else if (jsonData.quoi == 'heure') {
                                    // si cest lheure qui passe pas
                                    openPopup('Erreur', jsonData.message, 3000);
                                    // chatgpt pour mettre en evidence si la date est non valide
                                    document.getElementById('heure').style.border = '4px solid red';
                                } else {
                                    openPopup('Erreur', jsonData.message, 3000);
                                }
                            }
                        }
                    };
                    //reception des donnée et traitement 
                    var nom = document.getElementById('nom').value;
                    var contact = document.getElementById('contact').value;
                    var date = new Date(document.getElementById('date').value);
                    var date = date.getDate() + "-" + (date.getMonth() + 1) + "-" + date.getFullYear()
                    var heure = document.getElementById('heure').value;
                    var nbPers = document.getElementById('nbPers').value;
                    var exterieur = document.getElementById('exterieur').checked;
                    var nbMenuCarne = document.getElementById('nbMenuCarne').value;
                    var nbMenuVege = document.getElementById('nbMenuVege').value;

                    document.getElementById('date').style.border = '';
                    document.getElementById('heure').style.border = '';


                    var data = "nom=" + nom +
                        "&contact=" + contact +
                        "&date=" + date +
                        "&heure=" + heure +
                        "&nbPers=" + nbPers +
                        "&exterieur=" + exterieur +
                        "&nbMenuCarne=" + nbMenuCarne +
                        "&nbMenuVege=" + nbMenuVege;
                    // redirection vers reservation_verif_insertion_client avec la methode post
                    xmlhttp.open("POST", "Reservation_Verif_Insertion_Client.php");
                    xmlhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
                    xmlhttp.send(data);


                });

                // Saïam afficher les menu du jours

                function afficherMenuDuJours(date) {
                    document.getElementById('date').value = date;
                    var xmlhttp = new XMLHttpRequest();
                    xmlhttp.onreadystatechange = function() {
                        if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
                            divmenus = document.getElementsByClassName('menu_du_jour')[0];
                            divmenus.innerHTML = xmlhttp.responseText;
                        }
                    };
                    let data = new FormData();
                    console.log(date);

                    data.append('date', date);
                    xmlhttp.open("POST", "crud/Menu/Affiche_Menu_du_jours.php", true);
                    xmlhttp.send(data);
                }
                function onClickAfficherMenu(event){
                    let strDateToFormat = event.target.getAttribute('cal-cell-date');
                    afficherMenuDuJours(strDateToFormat);
                }
            </script>
            <script src="Javascript/Calendrier.js" onload="creat_calendrier('#calendrier_container',onClickAfficherMenu,'<?= $date ?>')"></script>
        </div>
        <div class="menu_du_jour" style="flex:2"></div>
    </section>
    <!-- include du footer pour pouvoir l'afficher -->
    <?php include("includes/Footer.php"); ?>
</body>

</html>