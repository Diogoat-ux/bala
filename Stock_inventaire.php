<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8" />
    <link rel="stylesheet" href="css/style.css" />
    <title>Gestion stock</title>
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



if ($_SERVER["REQUEST_METHOD"] == "POST") {
    foreach ($_POST['prod_id'] as $key => $prod_id) {
        $prod_nom = htmlspecialchars($_POST['prod_nom'][$key]);
        $prod_statut = htmlspecialchars($_POST['prod_statut'][$key]);
        $prod_prix_achat = htmlspecialchars($_POST['prod_prix_achat'][$key]);
        $prod_prix_vente = htmlspecialchars($_POST['prod_prix_vente'][$key]);
        $prod_qte_stock = htmlspecialchars($_POST['prod_qte_stock'][$key]);
        $prod_stock_min = htmlspecialchars($_POST['prod_stock_min'][$key]);

        $update_query = $conn->prepare("UPDATE CB_PRODUIT SET 
            PROD_NOM = :prod_nom, 
            PROD_STATUT = :prod_statut, 
            PROD_PRIX_ACHAT = :prod_prix_achat, 
            PROD_PRIX_VENTE = :prod_prix_vente, 
            PROD_QTE_STOCK = :prod_qte_stock, 
            PROD_STOCK_MIN = :prod_stock_min 
            WHERE PROD_ID = :prod_id");

        $update_query->execute([
            'prod_nom' => $prod_nom,
            'prod_statut' => $prod_statut,
            'prod_prix_achat' => $prod_prix_achat,
            'prod_prix_vente' => $prod_prix_vente,
            'prod_qte_stock' => $prod_qte_stock,
            'prod_stock_min' => $prod_stock_min,
            'prod_id' => $prod_id
        ]);

        // Enregistrement de l'action dans CB_ACTIONS
        $action_description = "Mise à jour du produit n° $prod_id ($prod_nom)";
        $log_action_query = $conn->prepare("INSERT INTO CB_ACTIONS (UTI_ID, ACTION_DESCRIPTION) VALUES (:uti_id, :action_description)");
        $log_action_query->execute([
            'uti_id' => $_SESSION['UTI_ID'],
            'action_description' => $action_description
        ]);
    }

    ?>
    <script>
        openPopup('Succès', 'Modifications enregistrées avec succès !' ,'5000');
    </script>
    <?php
}

$order_by = "PROD_NOM";
$order_dir = "ASC";

$nom_search = '';
$statut_filtre = ['NON-ARCHIVE'];

if (isset($_GET['sort'])) {
    switch ($_GET['sort']) {
        case 'nom_az':
            $order_by = "PROD_NOM";
            $order_dir = "ASC";
            break;
        case 'nom_za':
            $order_by = "PROD_NOM";
            $order_dir = "DESC";
            break;
        case 'prix_achat_asc':
            $order_by = "PROD_PRIX_ACHAT";
            $order_dir = "ASC";
            break;
        case 'prix_achat_desc':
            $order_by = "PROD_PRIX_ACHAT";
            $order_dir = "DESC";
            break;
        case 'prix_vente_asc':
            $order_by = "PROD_PRIX_VENTE";
            $order_dir = "ASC";
            break;
        case 'prix_vente_desc':
            $order_by = "PROD_PRIX_VENTE";
            $order_dir = "DESC";
            break;
        case 'qte_asc':
            $order_by = "PROD_QTE_STOCK";
            $order_dir = "ASC";
            break;
        case 'qte_desc':
            $order_by = "PROD_QTE_STOCK";
            $order_dir = "DESC";
            break;
    }
}

if (isset($_GET['nom'])) {
    $nom_search = htmlspecialchars($_GET['nom']);
}

if (isset($_GET['statut'])) {
    $statut_filtre = $_GET['statut'];
}

$query_conditions = [];
$query_params = [];

if ($nom_search) {
    $query_conditions[] = "PROD_NOM LIKE :nom";
    $query_params[':nom'] = '%' . $nom_search . '%';
}

if (!empty($statut_filtre)) {
    $statut_placeholders = [];
    foreach ($statut_filtre as $index => $statut) {
        $placeholder = ":statut" . $index;
        $statut_placeholders[] = $placeholder;
        $query_params[$placeholder] = $statut;
    }
    $query_conditions[] = "PROD_STATUT IN (" . implode(", ", $statut_placeholders) . ")";
}

$query_conditions = !empty($query_conditions) ? ' WHERE ' . implode(' AND ', $query_conditions) : '';

$query = $conn->prepare("SELECT PROD_ID, PROD_NOM, PROD_STATUT, PROD_PRIX_ACHAT, PROD_PRIX_VENTE, PROD_QTE_STOCK, PROD_STOCK_MIN 
                         FROM CB_PRODUIT 
                         $query_conditions 
                         ORDER BY $order_by $order_dir");
$query->execute($query_params);
$produits = $query->fetchAll(PDO::FETCH_ASSOC);

?>

<section>
    <h2>Gestion du Stock</h2>
    <div class="filtres">
        <form method="GET" action="Stock_inventaire.php">
            <label for="nom">Nom :</label>
            <input type="text" name="nom" id="nom" class="input" value="<?= htmlspecialchars($nom_search, ENT_QUOTES, 'UTF-8') ?>" placeholder="Rechercher par nom...">
            
            <label for="statut">Statut :</label>
            <input type="checkbox" name="statut[]" value="NON-ARCHIVE" <?= in_array('NON-ARCHIVE', $statut_filtre) ? 'checked' : '' ?>> Non-archivé
            <input type="checkbox" name="statut[]" value="ARCHIVE" <?= in_array('ARCHIVE', $statut_filtre) ? 'checked' : '' ?>> Archivé
            
            <label for="sort">Trier par :</label>
            <select name="sort" class="input" id="sort" onchange="this.form.submit()">
                <option value="nom_az" <?= (isset($_GET['sort']) && $_GET['sort'] == 'nom_az') ? 'selected' : '' ?>>Nom A à Z</option>
                <option value="nom_za" <?= (isset($_GET['sort']) && $_GET['sort'] == 'nom_za') ? 'selected' : '' ?>>Nom Z à A</option>
                <option value="prix_achat_asc" <?= (isset($_GET['sort']) && $_GET['sort'] == 'prix_achat_asc') ? 'selected' : '' ?>>Prix Achat Croissant</option>
                <option value="prix_achat_desc" <?= (isset($_GET['sort']) && $_GET['sort'] == 'prix_achat_desc') ? 'selected' : '' ?>>Prix Achat Décroissant</option>
                <option value="prix_vente_asc" <?= (isset($_GET['sort']) && $_GET['sort'] == 'prix_vente_asc') ? 'selected' : '' ?>>Prix Vente Croissant</option>
                <option value="prix_vente_desc" <?= (isset($_GET['sort']) && $_GET['sort'] == 'prix_vente_desc') ? 'selected' : '' ?>>Prix Vente Décroissant</option>
                <option value="qte_asc" <?= (isset($_GET['sort']) && $_GET['sort'] == 'qte_asc') ? 'selected' : '' ?>>Quantité Croissante</option>
                <option value="qte_desc" <?= (isset($_GET['sort']) && $_GET['sort'] == 'qte_desc') ? 'selected' : '' ?>>Quantité Décroissante</option>
            </select>
            
            <button type="submit" class="btn">Filtrer</button>
        </form>
    </div>
    <hr style="border: 1px solid #ccc; width: 100%;"/>
    <form action="Stock_inventaire.php" method="post">
        <table>
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Statut</th>
                    <th>Prix d'Achat</th>
                    <th>Prix de Vente</th>
                    <th>Quantité en Stock</th>
                    <th>Stock Minimum</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($produits as $produit): ?>
                <tr>
                    <input type="hidden" name="prod_id[]" value="<?= htmlspecialchars($produit['PROD_ID'], ENT_QUOTES, 'UTF-8') ?>">
                    <td><input type="text" name="prod_nom[]" value="<?= htmlspecialchars($produit['PROD_NOM'], ENT_QUOTES, 'UTF-8') ?>" required></td>
                    <td>
                        <select name="prod_statut[]" required>
                            <option value="NON-ARCHIVE" <?= $produit['PROD_STATUT'] == 'NON-ARCHIVE' ? 'selected' : '' ?>>Non-Archivé</option>
                            <option value="ARCHIVE" <?= $produit['PROD_STATUT'] == 'ARCHIVE' ? 'selected' : '' ?>>Archivé</option>
                        </select>
                    </td>
                    <td><input type="number" step="0.05" name="prod_prix_achat[]" value="<?= htmlspecialchars($produit['PROD_PRIX_ACHAT'], ENT_QUOTES, 'UTF-8') ?>" required></td>
                    <td><input type="number" step="0.05" name="prod_prix_vente[]" value="<?= htmlspecialchars($produit['PROD_PRIX_VENTE'], ENT_QUOTES, 'UTF-8') ?>" required></td>
                    <td><input type="number" name="prod_qte_stock[]" value="<?= htmlspecialchars($produit['PROD_QTE_STOCK'], ENT_QUOTES, 'UTF-8') ?>" required></td>
                    <td><input type="number" name="prod_stock_min[]" value="<?= htmlspecialchars($produit['PROD_STOCK_MIN'], ENT_QUOTES, 'UTF-8') ?>" required></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <button type="submit" class="btn">Enregistrer les modifications</button>
    </form>
                </section>

<?php include("includes/Footer.php"); ?>

</body>
</html>
