<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8" />
    <title>Accueil</title>
    <link rel="stylesheet" href="css/Formulaire.css" />

</head>
<body>
    <?php include("includes/Header.php"); ?>
    <section class="list-menu">
        <div class="section_calendrier">
            <div id="calendrier_container"></div>
        </div>
            <?php
                $type = isset($_SESSION['UTI_TYPE']) ? $_SESSION['UTI_TYPE'] : "CLIENT";
                if($type == "CLIENT" ){
                    ?>
                    <a href="Reservation_Clients.php" id="btnReserver"><button class="btn">Reserver</button></a>
                    <?php
                }
            ?>
            <div class="menu_du_jour"></div>
    </section>
    <?php include("includes/Footer.php"); ?>
</body>
<script>
    //fonction d'affichage des menu du jours
    //date et la date du jour des menu et doit etre sous la forme de YYY-mm-dd
    function afficherMenuDuJours(date){
        var xmlhttp = new XMLHttpRequest();
        xmlhttp.onreadystatechange = function() {
            if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
                divmenus = document.getElementsByClassName('menu_du_jour')[0];
                divmenus.innerHTML = xmlhttp.responseText;
            }
        };
        let data = new FormData();

        data.append('date',date);
        data.append('type','<?=$type?>');
        xmlhttp.open("POST", "crud/Menu/Affiche_Menu_du_jours.php", true);
        xmlhttp.send(data);
    }

    // fonction donner a l'evenement click des celule du calendrier
    function onClickAfficherMenu(event){
        let strDateToFormat = event.target.getAttribute('cal-cell-date');
        afficherMenuDuJours(strDateToFormat);
        <?php
        if ($type == "CLIENT"){
            ?>
                //modifier le boutton 
                document.getElementById("btnReserver").href = "Reservation_Clients.php?date="+strDateToFormat;
            <?php
        }
        ?>
    }

    //fonction qui permet d'afficher l'image selectioner avec l'inpute
    function previewImage(input){
        let file = input.files[0];
        let reader = new FileReader();

        reader.onload = function(e){
            let image = input.parentElement.parentElement.querySelector('#image'); // 2 parentElement parceque l'inpute est dan un dive pour l'affichage
            image.src = e.target.result;
        }
        reader.readAsDataURL(file);
    }

    //fonction d'appel des modification d'un menu du jour
    function modifierMenu(button, vege){
        
        let menu_date = getSelecedDate();
        //menu
        let div_menu = button.closest("#menu");
        let info_menu = getInfoDivMenu(div_menu);
        if(verifInfoMenu(info_menu)){
            httpModifMenuRequest(info_menu.prix, info_menu.nom, info_menu.description, vege, menu_date, info_menu.image)
        }else{
            openPopup('Erreur', 'information manquante pour le menu',3000);
        }
    }

    //fonction qui récupere les information d'un menu dans un element passer en paramettre
    function getInfoDivMenu(div_menu){
        return {
            image: div_menu.querySelector('#btn-image').files[0],
            nom: div_menu.querySelector('#nom').value,
            prix: div_menu.querySelector('#prix').value,
            description: div_menu.querySelector('#description').value
        };
    }
    //fonction qui verifie si les information sont correcte
    function verifInfoMenu(info_menu){
        if(info_menu.nom == ''){
            return false;
        }
        if(info_menu.prix == ''){
            return false;
        }
        if(info_menu.description == ''){
            return false
        }
        return true;
    }

    //fonction d'envoie html de modification d'un menu
    function httpModifMenuRequest(prix, nom, description, vege, date, image){
        var xmlhttp = new XMLHttpRequest();
        xmlhttp.onreadystatechange = function() {
            if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
                var jsonData = JSON.parse(xmlhttp.responseText);
                openPopup('Succès', jsonData.message,3000);
            }else{
                openPopup('Erreur', jsonData.message,3000);
            }
        };
        let data = new FormData();

        data.append('prix', prix);
        data.append('nom', nom);
        data.append('description', description);
        data.append('vege', vege);
        data.append('date', date);
        data.append('image', image);

        xmlhttp.open("POST", "crud/Menu/Modifier_Menu_du_jours.php", true);
        xmlhttp.send(data);
    }
    //fonction qui enleve les information d'un menu
    function removeInfoDivMenu(div_menu){
            div_menu.querySelector('#image').src = "image/menuDefault.jpg";
            div_menu.querySelector('#nom').value = "";
            div_menu.querySelector('#prix').value = "";
            div_menu.querySelector('#description').value = "";
    }
    //fonction d'appel de la suppression d'un menu du jour
    function supprimerMenu(button, vege){
        let menu_date = getSelecedDate();
        let div_menu = button.closest("#menu");
        httpSupprimerMenuRequest(div_menu, vege, menu_date)
    } 
    
    //fonction d'envoie html de suppression d'un menu
    function httpSupprimerMenuRequest(div_menu, vege, date){
        var xmlhttp = new XMLHttpRequest();
        xmlhttp.onreadystatechange = function() {
            if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
                var jsonData = JSON.parse(xmlhttp.responseText);
                removeInfoDivMenu(div_menu);
                openPopup('Succès', jsonData.message,3000);
            }else{
                openPopup('Error', jsonData.message,3000);
            }
        };
        let data = new FormData();
        data.append('vege', vege);
        data.append('date', date)

        xmlhttp.open("POST", "crud/Menu/Supprimer_Menu_du_jours.php", true);
        xmlhttp.send(data);
    }
</script>
<script src="Javascript/Calendrier.js" onload="creat_calendrier('#calendrier_container',onClickAfficherMenu)"></script>
</html>
