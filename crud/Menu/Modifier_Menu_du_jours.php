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
if( !isset($_POST['prix'])        || empty($_POST['prix']) ||
    !isset($_POST['nom'])         || empty($_POST['nom']) ||
    !isset($_POST['description']) || empty($_POST['description']) ||
    !isset($_POST['vege'])        ||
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

$prix = htmlspecialchars($_POST['prix']);
$nom = htmlspecialchars($_POST['nom']);
$description = htmlspecialchars($_POST['description']);
$date = htmlspecialchars($_POST['date']);
$vege = htmlspecialchars($_POST['vege']);

$image = NULL; 
if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
    $image_temp = $_FILES['image']['tmp_name'];
    $image = file_get_contents($image_temp);
}

$menu = get_menu_jour($db, $date, $vege);

if(is_array($menu) && !empty($menu)){
    modifier_menu($db, $menu['MENU_ID'], $prix, $nom, $description, $image);
    echo json_encode([
        'success' => true,
        'message' => 'Menu Modifier !'
    ]);
}else{
    insert_menu($db, $prix, $nom, $description, $date, $vege, $image);
    echo json_encode([
        'success' => true,
        'message' => 'Menu ajouter !'
    ]);
}

?>