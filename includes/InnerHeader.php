<?php
    session_start();
    include_once("../crud/BDD_Connexion.php");
    include_once("../crud/Functions.php");
    $conn = dbConnect();
    if(!isset($_SESSION['UTI_ID'])){
        ?><li><img id="btn_login" data-modal-target="#connexion"  src="image/loginIcone.png" alt="Login"></li><?php
    }else{
        ?><li><img id="btn_login" data-modal-target="#infoPerso" src="image/logoutIcone.png" alt="Login"></a></li><?php 
    }
    
    if(isset($_SESSION["UTI_ID"])){
        $uti_id = $_SESSION["UTI_ID"];
        $nb_articles = compter_panier($conn, $uti_id); 
        ?>
        <li>
            <a href="Panier.php" id="btn_panier">
                <img src="image/panier.png" alt="Panier">
                <span id="nb_articles_panier"><?php echo $nb_articles; ?></span> 
            </a>
        </li>
        <?php
    }
?>