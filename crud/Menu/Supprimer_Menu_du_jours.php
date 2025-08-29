<?php
//Verification des acces
session_start();

if (!isset($_SESSION['UTI_ID']) || $_SESSION['UTI_ID'] == 'CLIENT') {
    echo json_encode([
        'success' => false,
        'message' => 'Acces refusée'
    ]);
    exit();
}

//Verification des donnée
if( !isset($_POST['vege'])        ||
    !isset($_POST['date'])        || empty($_POST['date'])){
        echo json_encode([
            'success' => false,
            'message' => 'Erreur information manquante'
        ]);
        exit();
}

include_once("../BDD_Connexion.php");
include_once("../Functions.php");
$db = dbConnect();

$date = htmlspecialchars($_POST['date']);
$vege = htmlspecialchars($_POST['vege']);

$menu = get_menu_jour($db, $date, $vege);

if(is_array($menu) && !empty($menu)){
    supprimer_menu($db, $menu['MENU_ID']);
    echo json_encode([
        'success' => true,
        'message' => 'Menu Supprimer !'
    ]);
}else{
    echo json_encode([
        'success' => false,
        'message' => 'Aucun menu trouver'
    ]);
}

?>