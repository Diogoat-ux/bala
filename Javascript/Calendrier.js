//element HTML du calendrier
let entete;
let cal_body;

//date du jours actuelle ou du premier jours du mois afficher
let calendier_date;

//fonction de creation du calendrier a la date actuel
//target = le conteneur pour le calendrier (.Calendar_div_class) ou (#Calendar_div_id)
//cellClickHandler et un fonction qui est passer en paramettre qui s'active quand l'utilisateur clique sur une cellule
function creat_calendrier(target, cellSelectedHandler, date_start = formatDate(new Date())){
    console.log(date_start);
    calendier_date = dateFromFomat(date_start);

    div_calendrier = document.querySelector(target);
    const calendrier = document.createElement('div'); // div du calendrier entiers
    calendrier.setAttribute('class', 'calendrier');
    div_calendrier.appendChild(calendrier);

    // Creation de la navigation (changer de mois) du calendrier
    const nav_cal = document.createElement('div');
    nav_cal.setAttribute('class', 'nav_cal');
    calendrier.appendChild(nav_cal);
    
    // boutton mois précedent
    let btn_pre_mois = document.createElement('button'); 
    btn_pre_mois.classList.add("btn");
    btn_pre_mois.innerHTML = "&#9664;";
    nav_cal.appendChild(btn_pre_mois);
    //ajout de l'evenement pour afficher le mois précedent
    btn_pre_mois.addEventListener('click', function(){
        calendier_date = new Date(calendier_date.getFullYear(),calendier_date.getMonth()-1);
        set_calendrier(cellSelectedHandler);
    });

    // titre (affichage du mois et de l'annee)
    entete = document.createElement('h1');
    nav_cal.appendChild(entete);

    
    // boutton pour afficher le mois suivant
    let btn_post_mois = document.createElement('button'); 
    btn_post_mois.classList.add("btn");
    btn_post_mois.innerHTML = "&#9654;";
    nav_cal.appendChild(btn_post_mois);
    //ajout de l'evenement pour afficher le mois suivant
    btn_post_mois.addEventListener('click', function(){
        calendier_date = new Date(calendier_date.getFullYear(),calendier_date.getMonth()+1);
        set_calendrier(cellSelectedHandler);
    });


    // Création du corps du calendrier
    const cal_table = document.createElement('table');
    calendrier.appendChild(cal_table);

    const cal_head = document.createElement('thead');//ligne d'entete du calendrier
    cal_head.innerHTML = `
            <tr>
                <th>Lun</th>
                <th>Mar</th>
                <th>Mer</th>
                <th>Jeu</th>
                <th>Ven</th>
                <th>Sam</th>
                <th>Dim</th>
            </tr>`;
    cal_table.appendChild(cal_head);


    cal_body = document.createElement('tbody');//crops du calendrier
    cal_table.appendChild(cal_body);

    set_calendrier(cellSelectedHandler);
}

//remplissage du corps et de la navigation du calendrier
function set_calendrier(cellSelectedHandler){
    entete.innerHTML = get_mois_text(calendier_date.getMonth())+" "+calendier_date.getFullYear(); // afficher le titre (mois et annee) du calendrier

    //initialisation du tableau a afficher 
    let list_calendrier = new Array(42);
    let cal_date = new Date(calendier_date.getFullYear(),calendier_date.getMonth(),1);
    let i = (cal_date.getDay() + 6) % 7; // decalage dans la semaine du premier jours du mois

    //ajout des date dans la liste du calendrier
    while(cal_date.getMonth() == calendier_date.getMonth()){
        list_calendrier[i] = cal_date;
        cal_date = new Date(cal_date.getFullYear(),cal_date.getMonth(),cal_date.getDate()+1);
        i++;
    }
    
    //affichage du corps du calendrier a partire de la liste crée ci-dessus
    cal_body.innerHTML = '';
    let jour = 0;
    for (let s = 0; s < 6 ; s++) {// affichage semaine par semaine (6 ligne pour les 6 semaine possible a afficher)
        let ligne = document.createElement('tr');
        for (let j = 0; j < 7; j++) { // 7 celule (jours) par semaine
            let cell = document.createElement('td');
            if(list_calendrier[jour] != null){//ne pas afficher de date si le jours n'est pas compris dans le mois
                cell.setAttribute('cal-cell-date', formatDate(list_calendrier[jour]));//attribut cal-cell-date contenant la date du jours de la celule ex:(25.10.2024)
                cell.textContent = list_calendrier[jour].getDate();
                if(list_calendrier[jour].toDateString() == calendier_date.toDateString()){
                    cell.classList.add('selected');
                }
            }
            ligne.appendChild(cell);
            jour++;
        }
        cal_body.appendChild(ligne);
    }

    //evenement du changement de celule selectioner
    date_cells = document.querySelectorAll('[cal-cell-date]');
     date_cells.forEach(cell => {
        cell.addEventListener('click', () => {
            document.querySelector('[cal-cell-date].selected').classList.remove('selected');
            cell.classList.add('selected');
        });
        cell.addEventListener('click', cellSelectedHandler);//ajout de la fonction passer en paramettre a l'evenement click
    });
    document.querySelector('[cal-cell-date].selected').click();
}

// récuperer le mois en text
function get_mois_text(mois){
    const moisNom = [
        'Janvier', 'Février', 'Mars', 'Avril', 'Mai', 'Juin',
        'Juillet', 'Août', 'Septembre', 'Octobre', 'Novembre', 'Décembre'
    ];
    return moisNom[mois];
}
//fonction qui converti un objet Date en string sous le format Y-m-d (2024-09-01)
function formatDate(date) {
    let annee = date.getFullYear();
    let mois = (date.getMonth() + 1).toString().padStart(2, '0');
    let jour = date.getDate().toString().padStart(2, '0');
    
    return `${annee}-${mois}-${jour}`;
}

function dateFromFomat(format){
    data = format.split('-');
    return new Date(data[0],data[1]-1,data[2]);
}
function getSelecedDate(){
    return document.querySelector('[cal-cell-date].selected').getAttribute('cal-cell-date');
}