<!--  !-->
<li><a href="Catalogue.php">Catalogue</a></li><!--TOUS!-->
<li><a href="Reservation_Clients.php">Faire une réservation</a></li><!--TOUS!-->

<?php
session_start();
$user_type = isset($_SESSION['UTI_TYPE']) ? $_SESSION['UTI_TYPE'] : "VISITEUR";
//if(isset($_SESSION['UTI_ID'])){// si la personne est connecter
     ?>
    <!--<li><a href="Login_Changer_Identifiants.php">Changer les identifiants</a></li> TOUS LE MONDE CONNECTER!-->
    <?php
//}

if($user_type == "ADMINISTRATEUR"){
    ?>
    <li>
        <a class="has-submenu">Gestion des employés &#9660;</a>
        <ul>
            <li><a href="Admin_Ajout_Employe.php">Ajouter un employé</a></li><!--ADMIN!-->
            <li><a href="Admin_Liste_Employe.php">Voir la liste des employés</a></li><!--ADMIN!-->
            <li><a href="historique_actions_client.php">Suivi des actions clients</a></li><!--ADMIN!-->
            <li><a href="historique_actions_employes.php">Suivi des actions employés</a></li><!--ADMIN!-->
        </ul>
    </li>
    <li>
        <a class="has-submenu">Gestion idées &#9660;</a>
        <ul>
            <li><a href="Idee_mot_banni.php">Mots bannis</a></li><!--ADMIN!-->
            <li><a href="Idees_Employe.php">Voir la liste des idées</a></li><!--ADMIN!-->
        </ul>
    </li>
    <?php
}

if($user_type == "EMPLOYEE" || $user_type == "ADMINISTRATEUR"){
    ?>
    <li>
        <a class="has-submenu">Gestion des stock &#9660;</a>
        <ul>
            <li><a href="Stock_ajout.php">Ajouter un article</a></li><!--EMPLOYER!-->
            <li><a href="Stock_inventaire.php">Inventaire des stock</a></li><!--EMPLOYER!-->
            <li><a href="Stock_gestion_categories.php">Gestion de la catégorie des produits</a></li><!--EMPLOYER!-->
            <li><a href="Stock_gestion_fournisseurs.php">Gestion des fournisseurs</a></li><!--EMPLOYER!-->
        </ul>
    </li>
    <li>
        <a class="has-submenu">Gestion Commande, menu et réservation &#9660;</a>
        <ul>
            <li><a href="Panier_gestion.php">Voir la liste des commandes</a></li><!--EMPLOYER!-->
            <li><a href="Reservation_Employe.php">Voir la liste des réservations</a></li><!--EMPLOYER!-->
            <li><a href="Menu_Employe_Ajout.php">Ajouter un menu</a></li><!--EMPLOYER!-->
        </ul>
    </li>
    
    
    <?php
}

if($user_type == "CLIENT"){
    ?>
    <li><a href="Idees_Client.php">Envoyer une idée</a></li><!--CLIENT!-->
    <li><a href="Suivi_client.php">Suivi de mes actions</a></li><!--CLIENT!-->
    <?php

}
?>

<!--A COMBINER (AVEC POSSIBILITÉ DE MODIFIER POUR L'EMPLOYER)!-->
<li><a href="Menu.php">Menu</a></li>