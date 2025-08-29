<!-- DIOGO -->
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8" />
    <link rel="stylesheet" href="css/styleReservationForm.css" />
    <title>Changement des informations de la réservation</title>
</head>
<body>
    <!-- include du header pour pouvoir l'afficher -->
    <?php include("includes/Header.php");?>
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

?><?php
    // récupération de l'id de la réservation
    $id = $_POST['id'];

    // ajout de la base de donnée dans la page
 require_once('crud/BDD_Connexion.php');
 require_once('crud/Functions.php');
 // connexion à la base de donnée avec dbConnect()
 $mysqlClient = dbConnect();

//  requete pour récupérer la réservation selon son id
            $Reservation = $mysqlClient->prepare("SELECT * FROM CB_RESERVATION WHERE RESER_ID = :id");
            // attribution des variables
            $Reservation->execute([
                'id' => $id,
            ]);
            $uneRese = $Reservation->fetch(PDO::FETCH_ASSOC); ?>    
    <div id="formulaireReservation">
    <form action="Reservation_Validation_Modif.php" method="post">
            <fieldset>
                <legend>Informations Personnelles</legend>
                <div class="input-group">
                    <label for="nom" class="lbl_input">Nom :</label>
                    <!-- htmlspecialchars($uneRese['RESER_NOM']); sert a afficher automatiquement la valeur enregistrée -->
                    <input type="text" class="input" id="nom" name="nom" required value = "<?= htmlspecialchars($uneRese['RESER_NOM']); ?>"><br><br>
                </div>
                <div class="input-group">
                    <label for="contact" class="lbl_input">Contact:</label>
                    <!-- htmlspecialchars($uneRese['RESER_CONTACT']); sert a afficher automatiquement la valeur enregistrée -->
                    <input type="text" class="input" id="contact" name="contact" required value = "<?= htmlspecialchars($uneRese['RESER_CONTACT']); ?>"><br><br>
                </div>
            </fieldset>
            <p>
            <fieldset>
                <legend>Informations Réservation</legend> <?php
                // Saïam m'a aidé pour séparer la date et l'heures*/
                $date = new DateTime($uneRese['RESER_DATE']);
                ?>
                <div class="input-group">
                    <!-- Saïam m'a aindé pour fixer la date et l'heure -->
                    <label class="lbl_input" for="date">Date :</label>
                    <!-- htmlspecialchars($date->format('Y-m-d')); sert a afficher automatiquement la valeur enregistrée -->
                    <input class="input" type="date" id="date" name="date" required value = "<?=htmlspecialchars($date->format('Y-m-d')) ?>"><br><br>
                </div>
                <div class="input-group">
                    <label class="lbl_input" for="heure">Heure :</label>
                    <!-- htmlspecialchars($date->format('H:i')); sert a afficher automatiquement la valeur enregistrée -->
                    <input class="input" type="time" id="heure" name="heure" required value = "<?=htmlspecialchars($date->format('H:i')) ?>"><br><br>
                </div>
                <div class="input-group">
                    <label class="lbl_input" for="nbPers">Nombre de personnes :</label>
                    <!-- htmlspecialchars($uneRese['RESER_QTE_PERSONNE']); sert a afficher automatiquement la valeur enregistrée -->
                    <input class="input" type="number" id="nbPers" name="nbPers" required value = "<?= htmlspecialchars($uneRese['RESER_QTE_PERSONNE']); ?>"><br><br>
                </div>
                <?php
                // si $uneRese['RESER_EXTERIEUR'] = 1 cest qu'une table exterieure a été demandée et on coche la case oui sinon on la laisse vide
            if ($uneRese['RESER_EXTERIEUR'] == 1) { ?>
                Tables extérieures?
                <label for="exterieur">Oui</label>
                <input type="checkbox" id="exterieur" name="exterieur" value="Oui" checked > <?php
            } else {?>
                Tables extérieures?
                <label for="exterieur">Oui</label>
                <input type="checkbox" id="exterieur" name="exterieur" value="Oui" > <?php
            }
            $nbCarne = get_nb_menu($mysqlClient,$id,0);
            $nbVege = get_nb_menu($mysqlClient,$id,1);

            ?>
            

            <div class="ReservationMenu">
                <div class="input-group">
                    <label class="lbl_input" for="nbMenuCarne">Carné</label>
                    <input class="input" type="number" id="nbMenuCarne" name="nbMenuCarne" value="<?=$nbCarne?>" step="1" min="0">
                </div>
                <div class="input-group">
                    <label class="lbl_input" for="nbMenuVege">Vegetarien</label>
                    <input class="input" type="number" id="nbMenuVege" name="nbMenuVege" value="<?=$nbVege?>" step="1" min="0">
                </div>
            </div>


            </fieldset>
            <input class="btn" type="submit" value="Modifier"> 
            <input type="hidden" name="id" value="<?= $id; ?>">
        </form>
         
</div>
        
        
    </section>
    <!-- include du header pour pouvoir l'afficher -->
    <?php include("includes/Footer.php"); ?>
</body>

</html>