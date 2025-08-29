<!-- DIOGO -->
<?php
session_start();


if (!isset($_SESSION['UTI_ID'])) {
    header('Location: index.php');
    exit();
}

$type = $_SESSION['UTI_TYPE'];
if ($type == 'CLIENT') {
    header('Location: index.php');
    exit();
}

?>
<?php
// ajout de la base de donnée dans la page
require_once('crud/BDD_Connexion.php');
require_once('crud/Functions.php');
// connexion à la base de donnée avec dbConnect()
$mysqlClient = dbConnect();

// requete qui va servir a afficher les idées selon un filtre potentiel
$listeReservation = "SELECT * FROM CB_RESERVATION WHERE TRUE";

// $param va servir a enregistrer les variables qui ont été récupérées avec le formulaire de filtre
$param = [];

// si le nom n'est pas vide, donc si une donnée a été récupérée, ça incrémente la requete avec le contenu
// et ca enregistre la variable et sa veleur dans $param
if (!empty($_POST['nom'])) {
    $listeReservation .= " AND RESER_NOM LIKE :nom";
    $param["nom"] = "%" . $_POST['nom'] . "%";
}

// si la date n'est pas vide, donc si une donnée a été récupérée, ça incrémente la requete avec le contenu
// et ca enregistre la variable et sa veleur dans $param
if (!empty($_POST['date'])) {
    $listeReservation .= " AND DATE_FORMAT(RESER_DATE, '%Y-%m-%d') = :date";
    $param["date"] = $_POST['date'];
}
// si le exte n'est pas vide, donc si une donnée a été récupérée, ça incrémente la requete avec le contenu
// et ca enregistre la variable et sa veleur dans $param
if (!empty($_POST['exte'])) {
    $listeReservation .= " AND RESER_EXTERIEUR = :exte";
    $param["exte"] = $_POST['exte'] == "oui" ? 1 : 0;
}

// si le stat n'est pas vide, donc si une donnée a été récupérée, ça incrémente la requete avec le contenu
// et ca enregistre la variable et sa veleur dans $param
if (!empty($_POST['stat'])) {
    $listeReservation .= " AND RESER_STATUT = :stat";
    $param["stat"] = $_POST['stat'];
}



$Reservation = $mysqlClient->prepare($listeReservation);
// recupération des variables enregistrées dans $param
$Reservation->execute($param);
$uneRese = $Reservation->fetchAll(PDO::FETCH_ASSOC);
?>
<div id="tableauRese">
    <!-- création d'un tableau pour afficher les réservations -->
    <table>
        <thead>
            <tr>
                <!-- en-tête du tableau -->
                <th>Numéro de réservation</th>
                <th>Nom de la réservation</th>
                <th>Nombre de personnes</th>
                <th>Date</th>
                <th>Contact</th>
                <th>Table extérieure ?</th>
                <th>Statut</th>
                <th>Nombre de menu carne</th>
                <th>Nombre de menu vege</th>
                <th>Changer Statut</th>
                <th>Changer Informations</th>
            </tr>
        </thead>
        <tbody>
            <!-- // pour chaque réservation qui doit être affichée, ça crée une nouvelle ligne avec les valeurs concernées -->
            <?php foreach ($uneRese as $res) {
            ?>
                <tr>
                    <td><?= $res['RESER_ID']; ?></td>
                    <td><?= htmlspecialchars($res['RESER_NOM']); ?></td>
                    <td><?= htmlspecialchars($res['RESER_QTE_PERSONNE']); ?></td>
                    <td><?php
                        $date = new DateTime($res['RESER_DATE']);
                        echo htmlspecialchars($date->format('d/m/Y H:i')); // Formate la date en jour/mois/année heure:minute
                        ?></td>
                    <td><?= htmlspecialchars($res['RESER_CONTACT']); ?></td>
                    <td><?php if ($res['RESER_EXTERIEUR'] == 1) {
                            echo "Oui";
                        } else {
                            echo "Non";
                        } ?> </td>
                    <td><?= $res['RESER_STATUT']; ?></td>
                    <td><?= get_nb_menu($mysqlClient, $res['RESER_ID'], 0) ?></td>
                    <td><?= get_nb_menu($mysqlClient, $res['RESER_ID'], 1) ?></td>
                    <td>
                        <!-- chatgpt pour ce formulaire et jai modifié un peu
                        https://chatgpt.com/c/1d5e2d56-7c9c-4fb6-a44e-4a22a8db4bf5-->
                        <!-- formulaire avec une liste déroulante pour pouoir changer le statut si besoin et redirection dans reservation_Changer_statut -->
                        <form action="Reservation_Changer_Statut.php" method="POST">
                            <!-- récuépration de l'id de la reservation qui a été choisi -->
                            <input type="hidden" name="id" value="<?= $res['RESER_ID']; ?>">
                            <div class="input-group">
                                <!-- submit on change pour "soummetre" le formulaire dès qu'un statut a été choisi -->
                                <select id="stat" class="input" name="stat" onchange="this.form.submit()">
                                    <option value="" disabled selected>-- Sélectionner un statut --</option>
                                    <option value="EN-ATTENTE">EN-ATTENTE</option>
                                    <option value="TERMINE">TERMINE</option>
                                    <option value="ANNULE">ANNULE</option>
                                </select>
                            </div>
                        </form>
                    </td>
                    <td>
                        <!-- bouton qui redirige vers reservation_Changer_Informations si une modification est nécessaire (faute d'orthographe ou autre) -->
                        <form id="submit" action="Reservation_Changer_Informations.php" method="POST">
                            <!-- récuépration de l'id de l'idée qui a été choisi -->
                            <input type="hidden" name="id" value="<?= $res['RESER_ID']; ?>">
                            <input type="submit" class="btn" value="Modifier">
                        </form>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
</div