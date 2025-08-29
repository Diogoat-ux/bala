<?php
//DIOGO et SAIAM (Menu du jours)
session_start();
if (isset($_SESSION['UTI_ID'])) {
    $type = $_SESSION['UTI_TYPE'];
    $id = $_SESSION['UTI_ID'];
    if ($type == 'ADMINISTRATEUR' || $type == 'EMPLOYEE') {
        echo json_encode([
            'quoi' => 'droit',
            'success' => false,
            'message' => 'Acces refusée'
        ]);
        exit();
    }
}

// Saïam m'a aidé pour la partie javascript -->
//  verification si toutes les infos sont reçues
if (
    !isset($_POST['nom']) || empty($_POST['nom']) ||
    !isset($_POST['contact']) || empty($_POST['contact']) ||
    !isset($_POST['date']) || empty($_POST['date']) ||
    !isset($_POST['heure']) || empty($_POST['heure']) ||
    !isset($_POST['nbPers'])  || empty($_POST['nbPers']) ||
    !isset($_POST['nbMenuCarne']) || !isset($_POST['nbMenuVege'])
) {
    echo json_encode([
        'quoi' => 'donnee',
        'success' => false,
        'message' => 'donnée manquante'
    ]);
    exit();
} else {
    // si tout est recu, recupération des variables
    $nom = $_POST['nom'];
    $contact = $_POST['contact'];
    $date = $_POST['date'];
    $heure = $_POST['heure'];
    $datetime = $date . ' ' . $heure;
    $nbPers = $_POST['nbPers'];
    $exterieur = 1;
    if ($_POST['exterieur'] == "false") {
        $exterieur = 0;
    }
    $nbMenuCarne = $_POST['nbMenuCarne'];
    $nbMenuVege = $_POST['nbMenuVege'];
    // Saïam m'a aidé pour les dates
    $dateJour = new DateTime();
    $datTarget = DateTime::createFromFormat('d-m-Y', $date);
    // si la date est déja passée et si la date correspond a la date du jour, afficher message
    if ($dateJour > $datTarget || $dateJour == $datTarget) {
        echo json_encode([
            'quoi' => 'date',
            'success' => false,
            'message' => 'Date non valide'
        ]);
    } else {
        // chatgpt pour la verification des heure selon le jour https://chatgpt.com/c/66ed173f-8e98-8012-a264-0b60b9e34149
        $jour = $datTarget->format('w');
        // si le jour est un dimanche, lheure est minimum a 8h
        if ($jour == 0) {
            if ($heure < "08:00" || $heure > "21:00") {
                echo json_encode([
                    'quoi' => 'heure',
                    'success' => false,
                    'message' => 'Heure non valide (Dimanche : 08:00 - 21:00)'
                ]);
                exit();
            }
            // tout les autre jour lheure minimum ets 7h
        } elseif ($jour != 0) {
            if ($heure < "07:00" || $heure > "21:00") {
                echo json_encode([
                    'quoi' => 'heure',
                    'success' => false,
                    'message' => 'Heure non valide (07:00 - 21:00)'
                ]);
                exit();
            }
        }

        // ajout de la base de donnée dans la page
        require_once('crud/BDD_Connexion.php');
        require_once('crud/Functions.php');
        // connexion à la base de donnée avec dbConnect()
        $mysqlClient = dbConnect();

        //SAIAM Verification si les donner des menu sont valide
        if (
            filter_var($nbMenuCarne, FILTER_VALIDATE_INT) === false || (int)$nbMenuCarne < 0 ||
            filter_var($nbMenuVege, FILTER_VALIDATE_INT) === false || (int)$nbMenuVege < 0
        ) {
            echo json_encode([
                'quoi' => 'menu',
                'success' => false,
                'message' => 'valeur des menu erronée'
            ]);
            exit();
        }
        
        //Verifier si la demande de menu peut etre accepter (si il y a des menu existant pour ce qu'il veut)
        $dateToVerif = DateTime::createFromFormat('d-m-Y', $date);
        $MenuCarne = get_menu_jour($mysqlClient, $dateToVerif->format('Y-m-d'), 0);
        $MenuVege = get_menu_jour($mysqlClient, $dateToVerif->format('Y-m-d'), 1);
        if($nbMenuCarne > 0 && $MenuCarne == false || $nbMenuVege > 0 && $MenuVege == false ){
            echo json_encode([
                'quoi' => 'menu',
                'success' => false,
                'message' => 'le menu demander n\'existe pas'
            ]);
            exit();
        }


        //FIN SAIAM
        //  requete pour inserer une nouvelle reservation avec les info recues
        $InsertReservation = $mysqlClient->prepare("INSERT INTO CB_RESERVATION (UTI_ID, RESER_STATUT, RESER_QTE_PERSONNE, RESER_DATE, RESER_EXTERIEUR, RESER_NOM, RESER_CONTACT) 
        VALUES(:id, :Statut, :NbPers, STR_TO_DATE(:datetime, '%d-%m-%Y %k:%i'), :exterieur, :nom, :contact)");
        // attribution des variables
        if (!isset($id)) {
            $id = null;
        }
        $InsertReservation->execute([
            'id' => $id,
            'Statut' => 'EN-ATTENTE',
            'NbPers' => $nbPers,
            'datetime' => $datetime,
            'exterieur' => $exterieur,
            'nom' => $nom,
            'contact' => $contact
        ]);

        //SAIAM insertion des quantite des menu du jours
        //récuperation des données

        $idReservation =  $mysqlClient->lastInsertId();
        if ($nbMenuCarne > 0) {
            insert_reservation_menu($mysqlClient, $idReservation, $MenuCarne['MENU_ID'], $nbMenuCarne);
        }
        if ($nbMenuVege > 0) {
            insert_reservation_menu($mysqlClient, $idReservation, $MenuVege['MENU_ID'], $nbMenuVege);
        }

        //FIN SAIAM

        echo json_encode([
            'success' => true,
            'message' => 'Réservation enregistrée'
        ]);
    }
}
