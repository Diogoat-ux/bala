
<?php
session_start();
include_once("../BDD_Connexion.php");
include_once("../Functions.php");
$db = dbConnect();
if(!isset($_POST['date']) || empty($_POST['date'])) {
        echo json_encode([
            'success' => false,
            'message' => 'Erreur date du jours manquant'
        ]);
        exit();
}

if(validateDate($_POST['date'])) {
    echo json_encode([
        'success' => false,
        'message' => 'Erreur format de date'
    ]);
    exit();
}

$date = $_POST['date'];

//function d'affichage d'un menu client
function afficher_menu_client($db, $date, $vege){
    $menu = get_menu_jour($db,$date,$vege);
    if($menu){
        //gestion de l'image
        $image = "image/menuDefault.jpg";
        $img_alt = "aucune image";

        if($menu["MENU_IMAGE"]){
            $image = "data:image/png;base64," . base64_encode($menu["MENU_IMAGE"]);
            $img_alt = $menu["MENU_NOM"];
        }
        ?>
        <img src="<?=$image?>" alt="<?=$img_alt?>" class="produit-image">
        <div class="produit-details">
            <h2><?=$menu["MENU_NOM"]?></h2>
            <p>Prix: <?=$menu["MENU_PRIX"]?>CHF</p>
            <p> Description : <?=$menu["MENU_DESCRIPTION"]?></p>
        </div>
        <?php
    }else{
        ?>
            <h2>aucun menu pour le moment</h2>
        <?php
    }
}


//function d'affichage d'un menu employer
function afficher_menu_employer($db, $date, $vege){
    $menu = get_menu_jour($db,$date,$vege);
    //gestion de l'image
    $image = "image/menuDefault.jpg";
    $img_alt = "aucune image";
    $nom = "";
    $prix = "";
    $description = "";

    if($menu){
        if($menu["MENU_IMAGE"]){
            $image = "data:image/png;base64," . base64_encode($menu["MENU_IMAGE"]);
            $img_alt = $menu["MENU_NOM"];
        }
        $nom = $menu["MENU_NOM"];
        $prix = $menu["MENU_PRIX"];
        $description = $menu["MENU_DESCRIPTION"];
    }
    ?>
    <div class="image_menu"><img id="image" src="<?=$image?>" alt="<?=$img_alt?>" class="produit-image"></div>
    
    <div class="btn-image-group">
        <button class="btn">Choisir l'image</button>
        <input type="file" id="btn-image" name="btn-image" accept="image/*" onchange="previewImage(this)">
    </div>
    <div class="input-group">
        <label class="lbl_input" for="nom">Nom :</label>
        <input class="input" type="text" id="nom" name="nom" value="<?=$nom?>">
    </div>
    <div class="input-group">
                <label class="lbl_input" for="prix">Prix :</label>
                <input class="input" type="number" id="prix" name="prix" min="0" value="<?=$prix?>">
    </div>
    
    <div class="input-group">
        <label class="lbl_input" for="description">Description :</label>
        <textarea class="input" id="description" name="description"><?=$description?></textarea>
    </div>
    <div class="input-menu">
        <button class="btn" onclick="modifierMenu(this,<?=$vege?>)">Modifier</button>
        <button class="btn" onclick="supprimerMenu(this,<?=$vege?>)">Supprimer</button>
    </div>
    <?php

}

if(!isset($_POST['type']) || $_POST['type'] == "CLIENT" ){
    ?>
    <div class="Vertical-Formulaire menu" id="menu">
        <h1>menu carne</h1>
    <?php afficher_menu_client($db, $date, 0); ?> 
    </div>
    <div class="Vertical-Formulaire menu" id="menu">
        <h1>menu vege</h1>
    <?php afficher_menu_client($db, $date, 1); ?> 
    </div>
    <?php
}else{
    ?>
    <div class="Vertical-Formulaire menu" id="menu">
        <h1>menu carne</h1>
    <?php afficher_menu_employer($db, $date, 0); ?> 
    </div>
    <div class="Vertical-Formulaire menu" id="menu">
        <h1>menu vege</h1>
    <?php afficher_menu_employer($db, $date, 1); ?> 
    </div>
    <?php
}
?>
<?php


  