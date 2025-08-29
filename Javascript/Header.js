
//Load header and nav
function reload_structure() {
    reload_nav();
    reload_header();
}

function reload_nav() {
    var xmlhttp = new XMLHttpRequest();
    xmlhttp.onreadystatechange = function () {
        if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
            document.getElementById("navMenu").innerHTML = this.responseText;
            set_toggle_submenu();
        }
    };
    xmlhttp.open("POST", "includes/InnerNav.php");
    xmlhttp.send();
}

function reload_header() {
    var xmlhttp = new XMLHttpRequest();
    xmlhttp.onreadystatechange = function () {
        if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
            document.getElementById("innerHeader").innerHTML = this.responseText;
            setModalFunction();
        }
    };
    xmlhttp.open("POST", "includes/InnerHeader.php");
    xmlhttp.send();
}

// toggle nav
var menu = document.getElementsByTagName('nav')[0];
function menu_open(){
    menu.style.left = '0px';
}
function menu_close(){
    menu.style.left = '-500px';

}

// toggle submenu
function set_toggle_submenu(){
    var hasSubmenuElement = document.querySelectorAll('.has-submenu');
    hasSubmenuElement.forEach(function(element) {
        element.addEventListener('click', function() {
            console.log("TSTTTTT TOGGLE SUB MENU");
            var submenu = this.nextElementSibling;
            submenu.classList.toggle('submenu_active');
        })
    })
}
