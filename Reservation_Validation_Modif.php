<!-- DIOGO -->
<?php 
session_start();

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

// recupération des variables
    $nom = $_POST['nom'];
    $contact = $_POST['contact'];
    $date = $_POST['date'];
    $heure = $_POST['heure'];
    $datetime = $date . ' ' . $heure;
    $nbPers = $_POST['nbPers'];    
    if (isset($_POST['exterieur'])) {
        $exterieur = 1;
    } else {
        $exterieur = 0;
    }
    $id = $_POST['id'];
    $nbCarne = $_POST['nbMenuCarne'];
    $nbVege = $_POST['nbMenuVege'];




    $dateJour = new DateTime();
    $datTarget = DateTime::createFromFormat('Y-m-d', $date);
    // si la date est déja passée et si la date correspond a la date du jour, afficher message
    if ($dateJour > $datTarget || $dateJour == $datTarget) {
        header("Location: Reservation_Employe.php?info=pasModifié");
        exit();
    }

    $jour = $datTarget->format('w');
        // si le jour est un dimanche, lheure est minimum a 8h
        if ($jour == 0) {
            if ($heure < "08:00" || $heure > "21:00") {
                header("Location: Reservation_Employe.php?info=heuredim");
                exit();
            }
            // tout les autre jour lheure minimum ets 7h
        } elseif ($jour != 0) {
            if ($heure < "07:00" || $heure > "21:00") {
                header("Location: Reservation_Employe.php?info=heure");
                exit();
            }
        }



    // ajout de la base de donnée dans la page
 require_once('crud/BDD_Connexion.php');
 // connexion à la base de donnée avec dbConnect()
 $mysqlClient = dbConnect();



// requete pour mettre a jour la reservation selon les info données
$updateReservation = $mysqlClient->prepare("UPDATE CB_RESERVATION SET RESER_QTE_PERSONNE = :pers, RESER_DATE = :date, RESER_EXTERIEUR = :exte, RESER_NOM = :nom, RESER_CONTACT = :cont WHERE RESER_ID = :id");

// attribution des variables
 $updateReservation->execute([
     'id' => $id,
     'pers' => $nbPers,
     'date' => $datetime,
     'exte' => $exterieur,
     'nom' => $nom,
     'cont' => $contact,
 ]);

 

// Recupération menu pour la date choisie
     $reqNON = $mysqlClient->prepare("SELECT * FROM CB_MENU WHERE `MENU_DATE` = :date AND MENU_VEGETARIEN = :vege AND MENU_STATUT = :MENU_STATUT");
 $reqNON->execute([
     "MENU_STATUT" => "NON-ARCHIVE",
     'date' => $date,
     'vege' => 0]);
// mise a jour du nb de menu demandé pour la date choisie 
$updateReservation = $mysqlClient->prepare("UPDATE RESERVATION_MENU SET QUANTITE = :quan WHERE RESER_ID = :id AND MENU_ID = :idMenu");
$result = $reqNON->fetch(PDO::FETCH_ASSOC);
$idMenu = $result['MENU_ID'];
// attribution des variables
 $updateReservation->execute([
     'id' => $id,
     'quan' => $nbCarne,
     'idMenu' => $idMenu,
 ]);

// Recupération menu pour la date choisie
 $reqOUI = $mysqlClient->prepare("SELECT * FROM CB_MENU WHERE `MENU_DATE` = :date AND MENU_VEGETARIEN = :vege AND MENU_STATUT = :MENU_STATUT");
 $reqOUI->execute([
     "MENU_STATUT" => "NON-ARCHIVE",
     'date' => $date,
     'vege' => 1]);
// mise a jour du nb de menu demandé pour la date choisie 
 $updateReservation = $mysqlClient->prepare("UPDATE RESERVATION_MENU SET QUANTITE = :quan WHERE RESER_ID = :id AND MENU_ID = :idMenu");
 $result = $reqOUI->fetch(PDO::FETCH_ASSOC);
 $idMenu2 = $result['MENU_ID'];
// attribution des variables
 $updateReservation->execute([
     'id' => $id,
     'quan' => $nbVege,
     'idMenu' => $idMenu2,
 ]);


// redirection vers reservation_employe avec comme parametre que les ingo sont modifiées
header("Location: Reservation_Employe.php?info=modifié");
