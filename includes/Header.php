<link rel="stylesheet" href="css/Header.css">
<link rel="stylesheet" href="css/style.css" />
<div id="overlay" class="overlay"></div>
<header>
    <?php
    session_start();
    include_once("crud/BDD_Connexion.php");
    include_once("crud/Functions.php");
    ?>
    <button class="open-menu-btn" id="openMenuBtn" onclick="menu_open()">☰</button>
    <ul id="innerHeader">
    </ul>
</header>
<nav>
    <button class="close-menu-btn" id="closeMenuBtn" onclick="menu_close()">✕</button>
    <ul id="navMenu"></ul>
</nav>
<?php include_once("Connexion.php"); ?>
<?php include_once("InfoPerso.php"); ?>
<script src="Javascript/Modal.js"></script>
<script src="Javascript/Popup.js"></script>
<script src="Javascript/Header.js" onload="reload_structure()"></script>

