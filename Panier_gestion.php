<!DOCTYPE html> 
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Commandes</title>
    <link rel="stylesheet" href="css/stylePanierGestion.css">
    <link rel="stylesheet" href="css/styleCentreListe.css">
</head>
<body>

<?php
include("includes/Header.php");
$conn = dbConnect();
if (!isset($_SESSION['UTI_ID'])) {
    header('Location: index.php');
    exit();
}

$type = $_SESSION['UTI_TYPE'];
if ($type == 'CLIENT') {
    header('Location: index.php');
    exit();
}

$uti_id = $_SESSION["UTI_ID"];


// Traitement des modifications
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    foreach ($_POST['comcli_id'] as $key => $comcli_id) {
        $comcli_statut = htmlspecialchars($_POST['comcli_statut'][$key]);
        
        // Vérifier si le prix est défini et non nul
        if (!isset($_POST['comcli_prix'][$key]) || $_POST['comcli_prix'][$key] === '') {
            $comcli_prix = 0.00; // Définit un prix par défaut si non fourni
        } else {
            $comcli_prix = htmlspecialchars($_POST['comcli_prix'][$key]);
        }
    
        // Récupérer les valeurs actuelles (statut et prix) pour comparer
        $current_query = $conn->prepare("SELECT COMCLI_STATUT, COMCLI_PRIX FROM CB_COMMANDE_CLIENT WHERE COMCLI_ID = :comcli_id");
        $current_query->execute(['comcli_id' => $comcli_id]);
        $commande = $current_query->fetch(PDO::FETCH_ASSOC);
    
        $current_statut = $commande['COMCLI_STATUT'];
        $current_prix = $commande['COMCLI_PRIX'];
    
        // Mettre à jour la commande
        $update_query = $conn->prepare("
        UPDATE CB_COMMANDE_CLIENT 
        SET COMCLI_STATUT = :comcli_statut, COMCLI_PRIX = :comcli_prix 
        WHERE COMCLI_ID = :comcli_id
        ");
        $update_query->execute([
            'comcli_statut' => $comcli_statut,
            'comcli_prix' => $comcli_prix,
            'comcli_id' => $comcli_id
        ]);

        // Enregistrement de l'action si le statut a changé
        if ($comcli_statut != $current_statut) {
            $action_description = "Changement de statut pour la commande n°" . $comcli_id . " de '" . $current_statut . "' à '" . $comcli_statut . "'";
            enregistrerActionUtilisateur($conn, $uti_id, $action_description);
        }




        // Gestion du stock
        if ($current_statut === 'PAYEE' && $comcli_statut === 'PAYEE' ) {
            // Réajout du stock
            $produits_query = $conn->prepare("
                SELECT PROD_ID, LOTCLI_QTE_PROD 
                FROM CB_LOT_CLIENT 
                WHERE COMCLI_ID = :comcli_id
            ");
            $produits_query->execute(['comcli_id' => $comcli_id]);
            $produits = $produits_query->fetchAll(PDO::FETCH_ASSOC);

            foreach ($produits as $produit) {
                $reajouter_stock_query = $conn->prepare("
                    UPDATE CB_PRODUIT
                    SET PROD_QTE_STOCK = PROD_QTE_STOCK + :quantite 
                    WHERE PROD_ID = :prod_id
                ");
                $reajouter_stock_query->execute([
                    'quantite' => $produit['LOTCLI_QTE_PROD'],
                    'prod_id' => $produit['PROD_ID']
                ]);
            }
        } elseif ($current_statut !== 'PAYEE' && $comcli_statut === 'PAYEE') {
            // Soustraction du stock
            $produits_query = $conn->prepare("
                SELECT PROD_ID, LOTCLI_QTE_PROD 
                FROM CB_LOT_CLIENT 
                WHERE COMCLI_ID = :comcli_id
            ");
            $produits_query->execute(['comcli_id' => $comcli_id]);
            $produits = $produits_query->fetchAll(PDO::FETCH_ASSOC);

            foreach ($produits as $produit) {
                $soustraire_stock_query = $conn->prepare("
                    UPDATE CB_PRODUIT
                    SET PROD_QTE_STOCK = PROD_QTE_STOCK - :quantite 
                    WHERE PROD_ID = :prod_id
                ");
                $soustraire_stock_query->execute([
                    'quantite' => $produit['LOTCLI_QTE_PROD'],
                    'prod_id' => $produit['PROD_ID']
                ]);
            }
        }
    }
    ?>
        <script>
            openPopup('Succès', 'Modifications enregistrées avec succès !' ,'5000');
        </script>

    <?php
}

$order_by = "U.UTI_NOM";
$order_dir = "ASC";
$filter_status = "EN-ATTENTE"; // Valeur par défaut si non défini
$filtre_date = isset($_GET['date']) ? htmlspecialchars($_GET['date']) : ""; // Initialisation de $filtre_date
$search_name = "";

// Gestion des tris
if (isset($_GET['sort'])) {
    if ($_GET['sort'] == 'nom_az') {
        $order_by = "U.UTI_NOM";
        $order_dir = "ASC";
    } elseif ($_GET['sort'] == 'nom_za') {
        $order_by = "U.UTI_NOM";
        $order_dir = "DESC";
    }
}

// Gestion des filtres
if (isset($_GET['status'])) {
    $filter_status = $_GET['status'];
}
if (isset($_GET['search_name'])) {
    $search_name = htmlspecialchars($_GET['search_name']);
}

// Préparation de la requête avec les filtres
$where_clauses = [];
$params = [];

if ($filter_status) {
    $where_clauses[] = "C.COMCLI_STATUT = :status";
    $params[':status'] = $filter_status;
}

if ($filtre_date) {
    $where_clauses[] = "C.COMCLI_DATE_RECUPERATION = :date";
    $params[':date'] = $filtre_date;
}

if ($search_name) {
    $where_clauses[] = "U.UTI_NOM LIKE :search_name";
    $params[':search_name'] = '%' . $search_name . '%';
}

$where_query = $where_clauses ? 'WHERE ' . implode(' AND ', $where_clauses) : '';

$query = $conn->prepare("
    SELECT C.COMCLI_ID, U.UTI_NOM, U.UTI_PRENOM, C.COMCLI_DATE_COMMANDE, C.COMCLI_DATE_RECUPERATION, C.COMCLI_STATUT, C.COMCLI_PRIX
    FROM CB_COMMANDE_CLIENT C
    JOIN CB_UTILISATEUR U ON C.UTI_ID = U.UTI_ID
    $where_query
    ORDER BY $order_by $order_dir
");

$query->execute($params);
$commandes = $query->fetchAll(PDO::FETCH_ASSOC);
?>

<section>
    <h2>Gestion des Commandes</h2>

    <div class="filtres">
        <form method="GET" action="Panier_gestion.php">
            <div class="input-group">
                <select name="sort" id="sort" class="input" onchange="this.form.submit()">
                    <option value="nom_az" <?= (isset($_GET['sort']) && $_GET['sort'] == 'nom_az') ? 'selected' : '' ?>>Nom A à Z</option>
                    <option value="nom_za" <?= (isset($_GET['sort']) && $_GET['sort'] == 'nom_za') ? 'selected' : '' ?>>Nom Z à A</option>
                </select>
            </div>

            <div class="input-group">
                <select name="status" id="status" class="input" onchange="this.form.submit()">
                    <option value="">Tous les statuts</option>
                    <option value="EN-ATTENTE" <?= ($filter_status == 'EN-ATTENTE') ? 'selected' : '' ?>>En attente</option>
                    <option value="PAYEE" <?= ($filter_status == 'PAYEE') ? 'selected' : '' ?>>Payée</option>
                    <option value="ANNULEE" <?= ($filter_status == 'ANNULEE') ? 'selected' : '' ?>>Annulée</option>
                </select>
            </div>
            <div>
                <input type="date" name="date" class="input" id="date" value="<?= htmlspecialchars($filtre_date) ?>" onchange="this.form.submit()">
            </div>

            <div class="input-group">
                <input type="text" class="input" name="search_name" value="<?= htmlspecialchars($search_name) ?>" placeholder="Nom du client" onkeyup="this.form.submit()">
            </div>
        </form>
    </div>
    <hr style="border: 1px solid #ccc; width: 100%;"/>
    <?php if (count($commandes) > 0): ?>
        <form method="POST" action="Panier_gestion.php">
            <table>
            <thead>
    <tr>
        <th>Nom</th>
        <th>Date de commande</th>
        <th>Date de récupération</th>
        <th>Statut</th>
        <th>Prix</th>
        <th>Détails</th>
    </tr>
</thead>
<tbody>
    <?php foreach ($commandes as $commande): ?>
        <?php
        // Calcul du total pour les produits non annulés
        $query = $conn->prepare("
            SELECT SUM(LC.LOTCLI_PRIX_FIXE * LC.LOTCLI_QTE_PROD) AS TOTAL
            FROM CB_LOT_CLIENT LC
            WHERE LC.COMCLI_ID = :comcli_id
        ");
        $query->execute(['comcli_id' => $commande['COMCLI_ID']]);
        $total_non_annule = $query->fetchColumn();
        ?>

        <tr>
            <td><?= htmlspecialchars($commande['UTI_NOM']) . ' ' . htmlspecialchars($commande['UTI_PRENOM']) ?></td>
            <td><?= htmlspecialchars($commande['COMCLI_DATE_COMMANDE']) ?></td>
            <td><?= htmlspecialchars($commande['COMCLI_DATE_RECUPERATION']) ?></td>
            <td><?= htmlspecialchars($commande['COMCLI_STATUT']) ?></td>
                <!--<input type="hidden" name="comcli_id[]" value="<?= htmlspecialchars($commande['COMCLI_ID']) ?>">
                <select name="comcli_statut[]">
                    <option value="EN-ATTENTE" <?= ($commande['COMCLI_STATUT'] == 'EN-ATTENTE') ? 'selected' : '' ?>>En attente</option>
                    <option value="PAYEE" <?= ($commande['COMCLI_STATUT'] == 'PAYEE') ? 'selected' : '' ?>>Payée</option>
                    <option value="ANNULEE" <?= ($commande['COMCLI_STATUT'] == 'ANNULEE') ? 'selected' : '' ?>>Annulée</option>
                </select>-->
            <td><?= number_format($total_non_annule, 2) ?> CHF</td>
            <td><a href="Panier_gestion_detail.php?comcli_id=<?= htmlspecialchars($commande['COMCLI_ID']) ?>" class="btn">Voir détails</a></td>
        </tr>
    <?php endforeach; ?>
</tbody>



            </table>
            <button type="submit" class="btn">Enregistrer les modifications</button>
        </form>
    <?php else: ?>
        <p>Aucune commande trouvée.</p>
    <?php endif; ?>
</section>

<?php include("includes/Footer.php"); ?>
</body>
</html>
