<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8" />
    <link rel="stylesheet" href="css/styleCatalogue.css" />
    <title>Catalogue</title>
</head>
<body>

<?php
include("includes/Header.php"); 
$db = dbConnect();

// Validation ajout panier (Catalogue_detail.php)
if (isset($_SESSION['message'])) {
    echo '<script>alert("' . $_SESSION['message'] . '");</script>';
    unset($_SESSION['message']); // Efface le message après l'affichage
}

// Variable pagination
$produitsParPage = 20;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $produitsParPage;

// Variable filtre et tri
$filtre_categorie = isset($_GET['categorie']) ? $_GET['categorie'] : '';
$tri_prix = isset($_GET['tri_prix']) ? $_GET['tri_prix'] : 'ASC';
$recherche_nom = isset($_GET['recherche_nom']) ? $_GET['recherche_nom'] : '';

$where_clauses = [];
$params = [];
$where_clauses[] = "PROD_STATUT = 'NON-ARCHIVE'";
$where_clauses[] = "PROD_QTE_STOCK >= 0";

// Filtre par catégorie
if ($filtre_categorie) {
    $where_clauses[] = "CATEGORIE_ID = :categorie";
    $params[':categorie'] = $filtre_categorie;
}

// Recherche par nom de produit
if ($recherche_nom) {
    $where_clauses[] = "PROD_NOM LIKE :recherche_nom";
    $params[':recherche_nom'] = '%' . $recherche_nom . '%';
}

$where_query = implode(' AND ', $where_clauses);
$query = $db->prepare("
    SELECT * 
    FROM CB_PRODUIT 
    WHERE $where_query 
    ORDER BY PROD_PRIX_VENTE $tri_prix
    LIMIT :offset, :limit
");
$query->bindValue(':offset', $offset, PDO::PARAM_INT);
$query->bindValue(':limit', $produitsParPage, PDO::PARAM_INT);
if ($filtre_categorie) {
    $query->bindValue(':categorie', $filtre_categorie);
}
if ($recherche_nom) {
    $query->bindValue(':recherche_nom', '%' . $recherche_nom . '%');
}
$query->execute();
$produits = $query->fetchAll(PDO::FETCH_ASSOC);

$queryTotal = $db->prepare("
    SELECT COUNT(*) as total 
    FROM CB_PRODUIT 
    WHERE $where_query
");
if ($filtre_categorie) {
    $queryTotal->bindValue(':categorie', $filtre_categorie);
}
if ($recherche_nom) {
    $queryTotal->bindValue(':recherche_nom', '%' . $recherche_nom . '%');
}
$queryTotal->execute();
$totalProduits = $queryTotal->fetch(PDO::FETCH_ASSOC)['total'];
$totalPages = ceil($totalProduits / $produitsParPage);


?>
<section class="contenu">
    <h1>Catalogue des Produits</h1> 
    <div class="filtres">
        <form method="GET" action="Catalogue.php">
            <div class="input-group">
                <select name="categorie" id="categorie" class="input" onchange="this.form.submit()">
                    <option value="">Toutes les catégories</option>
                    <?php
                    $queryCategories = $db->prepare("SELECT CATEGORIE_ID, CATEGORIE_NOM FROM CB_CATEGORIE WHERE CATEGORIE_STATUT = 'NON-ARCHIVE'");
                    $queryCategories->execute();
                    $categories = $queryCategories->fetchAll(PDO::FETCH_ASSOC);

                    foreach ($categories as $categorie) {
                        $selected = ($filtre_categorie == $categorie['CATEGORIE_ID']) ? 'selected' : '';
                        echo '<option value="' . htmlspecialchars($categorie['CATEGORIE_ID']) . '" ' . $selected . '>' . htmlspecialchars($categorie['CATEGORIE_NOM']) . '</option>';
                    }
                    ?>
                </select>
            </div>

            <div class="input-group">
                <select name="tri_prix" id="tri_prix" class="input" onchange="this.form.submit()">
                    <option value="ASC" <?= ($tri_prix == 'ASC') ? 'selected' : '' ?>>Prix croissant</option>
                    <option value="DESC" <?= ($tri_prix == 'DESC') ? 'selected' : '' ?>>Prix décroissant</option>
                </select>
            </div>

            <div class="input-group">
                <input type="text" class="input" name="recherche_nom"  value="<?= htmlspecialchars($recherche_nom) ?>" placeholder="Nom du produit..." onkeyup="this.form.submit()" autofocus/>
            </div>
        </form>
    </div>

    <div class="catalogue-container">
        <?php if (count($produits) > 0): ?>
            <?php foreach ($produits as $produit): ?>
                <div class="produit-card">
                    <?php if ($produit['PROD_IMAGE']): ?>
                        <img src="data:image/jpg;base64,<?php echo base64_encode($produit['PROD_IMAGE']) ?>" alt="<?php echo htmlspecialchars($produit['PROD_NOM']); ?>" class="produit-image">
                    <?php else: ?>
                        <img src="image/nodata.jpg" alt="Pas d'image" class="produit-image">
                    <?php endif; ?>
                    <div class="produit-details">
                        <h2><?php echo htmlspecialchars($produit['PROD_NOM']); ?></h2>
                        <p>Prix: <?php echo number_format($produit['PROD_PRIX_VENTE'], 2, ',', ' '); ?> CHF</p>
                        <p>
                            <?php echo $produit['PROD_QTE_STOCK'] > 0 ? 'En stock' : 'Indisponible'; ?>
                        </p>
                        <a href="Catalogue_Detail.php?id=<?php echo $produit['PROD_ID']; ?>" class="btn">Voir les détails</a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>Aucun produit disponible.</p>
        <?php endif; ?>
    </div>

    <!-- Appel de la fonction pour afficher la pagination -->
    <?php afficherPagination($page, $totalPages, $filtre_categorie, $tri_prix, $recherche_nom); ?>
</section>

<?php include("includes/Footer.php"); ?>
</body>
</html>
