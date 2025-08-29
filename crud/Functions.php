<?php
//fais par Saïam
function insert_menu($db, $prix, $nom, $description, $date, $vege, $image){
    $req = $db->prepare("INSERT INTO CB_MENU (`MENU_STATUT`, `MENU_PRIX`, `MENU_NOM`,`MENU_DESCRIPTION`, `MENU_DATE`, `MENU_VEGETARIEN`, `MENU_IMAGE`)
                        values(:MENU_STATUT, :MENU_PRIX, :MENU_NOM, :MENU_DESCRIPTION, :MENU_DATE, :MENU_VEGETARIEN, :MENU_IMAGE);");
    $req->execute([
        "MENU_STATUT" => "NON-ARCHIVE",
        "MENU_PRIX" => $prix,
        "MENU_NOM" => $nom,
        "MENU_DESCRIPTION" => $description,
        "MENU_DATE" => $date,
        "MENU_VEGETARIEN" => $vege,
        "MENU_IMAGE" => $image
    ]);
}

function modifier_menu($db, $id, $prix, $nom, $description, $image){
    $req = $db->prepare("UPDATE CB_MENU SET MENU_STATUT = :MENU_STATUT, MENU_PRIX = :MENU_PRIX, MENU_NOM = :MENU_NOM, MENU_DESCRIPTION = :MENU_DESCRIPTION, MENU_IMAGE = :MENU_IMAGE
                        WHERE MENU_ID = :MENU_ID");
    $req->execute([
        "MENU_STATUT" => "NON-ARCHIVE",
        "MENU_PRIX" => $prix,
        "MENU_NOM" => $nom,
        "MENU_DESCRIPTION" => $description,
        "MENU_IMAGE" => $image,
        "MENU_ID" => $id
    ]);
}

function supprimer_menu($db, $id){
    $req = $db->prepare("UPDATE CB_MENU SET MENU_STATUT = :MENU_STATUT
                        WHERE MENU_ID = :MENU_ID");
    $req->execute([
        "MENU_STATUT" => "ARCHIVE",
        "MENU_ID" => $id
    ]);
}

function get_all_menu($db){
    $req = $db->prepare("SELECT * FROM CB_MENU");
    $req->execute();
    return $req->fetchAll(PDO::FETCH_ASSOC);
}

//recupere le menu du jours suivant la date au format YYYY-mm-dd (2001-01-01) et si il est végétarien (1) ou non (0)
function get_menu_jour($db, $date, $vege){
    $req = $db->prepare("SELECT * FROM CB_MENU WHERE `MENU_DATE` = :date AND MENU_VEGETARIEN = :vege AND MENU_STATUT = :MENU_STATUT");
    $req->execute([
        "MENU_STATUT" => "NON-ARCHIVE",
        'date' => $date,
        'vege' => $vege]);
    return $req->fetch(PDO::FETCH_ASSOC);
}

//chat gpt : https://chatgpt.com/share/67093215-bce0-8011-81f7-3465554c2d6a
// fonction de validation de date avec comme format de base Y-m-d
function validateDate($date, $format = 'Y-m-d') {
    $d = DateTime::createFromFormat($format, $date);
    echo !($d && $d->format($format) === $date);
    return !($d && $d->format($format) === $date);
}

function insert_reservation_menu($db, $reservationId, $menuId, $qte){
    $req = $db->prepare("INSERT INTO RESERVATION_MENU (`MENU_ID`, `RESER_ID`, `QUANTITE`)
                        values(:MENU_ID, :RESER_ID, :QUANTITE)");
    $req->execute([
        "MENU_ID" => $menuId,
        "RESER_ID" => $reservationId,
        "QUANTITE" => $qte
    ]);
}

function get_nb_menu($db, $resertvatoinId, $vege){//
    $req = $db->prepare("SELECT QUANTITE FROM RESERVATION_MENU JOIN CB_MENU ON CB_MENU.`MENU_ID` = RESERVATION_MENU.`MENU_ID`
                        WHERE `RESER_ID` = :RESER_ID AND `MENU_VEGETARIEN` = :MENU_VEGETARIEN");
    $req->execute([
        "RESER_ID" => $resertvatoinId,
        'MENU_VEGETARIEN' => $vege]);
        $quantite = $req->fetchColumn(); // Pas besoin de passer un index
        if ($quantite !== false) {
            return $quantite; // Retourne la quantité
        } else {
            // Gérer le cas où aucune donnée n'est trouvée
            return 0; // Ou un autre traitement d'erreur approprié
        }
}

// fais par Diogo
function get_user_by_email($mail){
    $mysqlClient = dbConnect();
    $stmt = $mysqlClient->prepare("SELECT * FROM CB_UTILISATEUR WHERE UTI_EMAIL = :mail");
    $stmt->execute([
        'mail' => $mail,
    ]);
    return $stmt->fetch();
}

// Compter le nombre d'articles dans le panier
function compter_panier($conn, $uti_id) {
    $getCommandeID_query = $conn->prepare("
        SELECT COMCLI_ID FROM CB_COMMANDE_CLIENT 
        WHERE UTI_ID = :uti_id AND COMCLI_STATUT = 'NON-CONFIRME'
    ");
    $getCommandeID_query->execute(['uti_id' => $uti_id]);
    $comm_id_result = $getCommandeID_query->fetch(PDO::FETCH_ASSOC);

    if ($comm_id_result) {
        $comm_id = $comm_id_result['COMCLI_ID'];
        $nb_articles_query = $conn->prepare("
            SELECT COUNT(DISTINCT PROD_ID) AS nb_articles
            FROM CB_LOT_CLIENT 
            WHERE COMCLI_ID = :comm_id
        ");
        $nb_articles_query->execute(['comm_id' => $comm_id]);
        return $nb_articles_query->fetch(PDO::FETCH_ASSOC)['nb_articles'];
    } else {
        return 0; 
    }
}

function enregistrerActionUtilisateur($conn, $uti_id, $action_description) {
    $insert_action_query = $conn->prepare("
        INSERT INTO CB_ACTIONS (UTI_ID, ACTION_DESCRIPTION) 
        VALUES (:uti_id, :action_description)
    ");
    $insert_action_query->execute([
        'uti_id' => $uti_id,
        'action_description' => $action_description
    ]);
}




function getWeather($date, $city = "Vernier", $country = "CH") {
    $apiKey = "3a6753f5f3a44a1c8b691214240210"; // Ta clé API WeatherAPI

    // Déterminer si la date est aujourd'hui, dans le futur ou dans le passé
    $today = date('Y-m-d');
    $isToday = $date === $today;

    if ($isToday) {
        // Météo actuelle
        $apiUrl = "http://api.weatherapi.com/v1/current.json?key={$apiKey}&q={$city},{$country}&lang=fr";
    } elseif (strtotime($date) > strtotime($today)) {
        // Prévisions
        $apiUrl = "http://api.weatherapi.com/v1/forecast.json?key={$apiKey}&q={$city},{$country}&days=" . (strtotime($date) - strtotime($today)) / 86400 . "&lang=fr";
    } else {
        // Météo historique (nécessite un abonnement payant)
        $apiUrl = "http://api.weatherapi.com/v1/history.json?key={$apiKey}&q={$city},{$country}&dt={$date}&lang=fr";
    }

    // Initialisation de cURL
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $apiUrl);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    
    // Désactiver la vérification SSL si nécessaire
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

    $response = curl_exec($ch);

    if (curl_errno($ch)) {
        echo 'Erreur cURL: ' . curl_error($ch);
        return null;
    }

    curl_close($ch);

    // Décodage de la réponse JSON
    $weatherData = json_decode($response, true);

    if ($isToday) {
        if (!isset($weatherData['current'])) {
            echo "Erreur: " . $weatherData['error']['message'];
            return null;
        }

        // Retourner les données météo actuelles
        return [
            'temp' => $weatherData['current']['temp_c'],
            'feels_like' => $weatherData['current']['feelslike_c'],
            'weather' => $weatherData['current']['condition']['text'],
            'city' => $weatherData['location']['name'],
            'country' => $weatherData['location']['country'],
            'date' => $today,
        ];
    } elseif (strtotime($date) > strtotime($today)) {
        if (!isset($weatherData['forecast'])) {
            echo "Erreur: " . $weatherData['error']['message'];
            return null;
        }

        // Retourner les prévisions
        return [
            'temp' => $weatherData['forecast']['forecastday'][0]['day']['avgtemp_c'],
            'weather' => $weatherData['forecast']['forecastday'][0]['day']['condition']['text'],
            'city' => $weatherData['location']['name'],
            'country' => $weatherData['location']['country'],
            'date' => $date,
        ];
    } else {
        if (!isset($weatherData['forecast']['forecastday'][0])) {
            echo "Erreur: " . $weatherData['error']['message'];
            return null;
        }

        // Retourner la météo historique
        return [
            'temp' => $weatherData['forecast']['forecastday'][0]['day']['avgtemp_c'],
            'weather' => $weatherData['forecast']['forecastday'][0]['day']['condition']['text'],
            'city' => $weatherData['location']['name'],
            'country' => $weatherData['location']['country'],
            'date' => $date,
        ];
    }
}

// Fonction pour afficher la pagination
function afficherPagination($page, $totalPages, $filtre_categorie, $tri_prix, $recherche_nom) {
    echo '<div class="pagination">';
    if ($page > 1) {
        echo '<a href="Catalogue.php?page=' . ($page - 1) . '&categorie=' . htmlspecialchars($filtre_categorie) . '&tri_prix=' . htmlspecialchars($tri_prix) . '&recherche_nom=' . htmlspecialchars($recherche_nom) . '" class="btn">Précédent</a>';
    }

    for ($i = 1; $i <= $totalPages; $i++) {
        echo '<a href="Catalogue.php?page=' . $i . '&categorie=' . htmlspecialchars($filtre_categorie) . '&tri_prix=' . htmlspecialchars($tri_prix) . '&recherche_nom=' . htmlspecialchars($recherche_nom) . '" class="btn ' . ($i === $page ? 'active' : '') . '">' . $i . '</a>';
    }

    if ($page < $totalPages) {
        echo '<a href="Catalogue.php?page=' . ($page + 1) . '&categorie=' . htmlspecialchars($filtre_categorie) . '&tri_prix=' . htmlspecialchars($tri_prix) . '&recherche_nom=' . htmlspecialchars($recherche_nom) . '" class="btn">Suivant</a>';
    }
    echo '</div>';
}
?>



