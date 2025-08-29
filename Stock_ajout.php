<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajout de Produit</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/styleStock_ajout.css">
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
    $categorie_id = htmlspecialchars($_POST['categorie_id']);
    $prod_statut = htmlspecialchars($_POST['prod_statut']);
    $prod_nom = htmlspecialchars($_POST['prod_nom']);
    $prod_detail = htmlspecialchars($_POST['prod_detail']);
    $prod_prix_achat = htmlspecialchars($_POST['prod_prix_achat']);
    $prod_prix_vente = htmlspecialchars($_POST['prod_prix_vente']);
    $prod_qte_stock = htmlspecialchars($_POST['prod_qte_stock']);
    $prod_alerte = isset($_POST['prod_alerte']) ? 1 : 0;
    $prod_stock_min = htmlspecialchars($_POST['prod_stock_min']);
    $fournisseur_id = htmlspecialchars($_POST['fournisseur_id']);

    $prod_image = null;
    if (isset($_FILES['prod_image']) && $_FILES['prod_image']['error'] == 0) {
        $image_temp = $_FILES['prod_image']['tmp_name'];
        $prod_image = file_get_contents($image_temp);  // Contenu de l'image déjà en base64
        //$image_data = file_get_contents($image_temp);
        //$prod_image = base64_encode($image_data); // Convertir l'image en base64 
    }

$insert_querry = $conn->prepare("INSERT INTO CB_PRODUIT (CATEGORIE_ID, PROD_STATUT, PROD_NOM, PROD_DETAIL, PROD_PRIX_ACHAT, PROD_PRIX_VENTE, PROD_QTE_STOCK, PROD_ALERTE, PROD_STOCK_MIN, PROD_IMAGE, PROD_FOURNISSEUR_ID) 
VALUES (:categorie_id, :prod_statut, :prod_nom, :prod_detail, :prod_prix_achat, :prod_prix_vente, :prod_qte_stock, :prod_alerte, :prod_stock_min, :prod_image, :fournisseur_id)");

$insert_querry->execute([
    'categorie_id' => $categorie_id,
    'prod_statut' => $prod_statut,
    'prod_nom' => $prod_nom,
    'prod_detail' => $prod_detail,
    'prod_prix_achat' => $prod_prix_achat,
    'prod_prix_vente' => $prod_prix_vente,
    'prod_qte_stock' => $prod_qte_stock,
    'prod_alerte' => $prod_alerte,
    'prod_stock_min' => $prod_stock_min,
    'prod_image' => $prod_image,
    'fournisseur_id' => $fournisseur_id
]);


    // Modifier lastInsertId apres implémentation login
    $prod_id = $conn->lastInsertId();
        $insert_fourn_query = $conn->prepare("INSERT INTO FOURNISSEUR_PRODUIT (FOURN_ID, PROD_ID) VALUES (:fournisseur_id, :prod_id)");
        $insert_fourn_query->execute([
            'fournisseur_id' => $fournisseur_id,
            'prod_id' => $prod_id
    ]);

    ?>
    <script>
        openPopup('Succès', 'Article ajouté au stock' ,'5000');
    </script>
    <?php
}

?>
    <section>
        <h2>Ajouter un Nouveau Produit</h2>
        <form action="Stock_ajout.php" method="post" enctype="multipart/form-data">
            <label for="categorie_id">Catégorie:</label>
            <select id="categorie_id" name="categorie_id" required>
                <?php
                
                $categories_query = $conn->prepare("SELECT CATEGORIE_ID, CATEGORIE_NOM FROM CB_CATEGORIE");
                $categories_query->execute();
                $categories_result = $categories_query->fetchAll(PDO::FETCH_ASSOC);
                if (count($categories_result) > 0) {
                    print("error");
                    foreach($categories_result as $row){
                        echo '<option value="' . htmlspecialchars($row["CATEGORIE_ID"], ENT_QUOTES, 'UTF-8') . '">' . htmlspecialchars($row["CATEGORIE_NOM"], ENT_QUOTES, 'UTF-8') . '</option>';
                    }
                } else {
                    echo '<option value="">Aucune catégorie disponible</option>';
                }
                ?>
            </select>

            <label for="fournisseur_id">Fournisseur:</label>
            <select id="fournisseur_id" name="fournisseur_id" required>
                <?php
                $fournisseur_query = $conn->prepare("SELECT FOURN_ID, FOURN_NOM FROM CB_FOURNISSEUR");
                $fournisseur_query->execute();
                $fournisseurs_result = $fournisseur_query->fetchAll(PDO::FETCH_ASSOC);
                if (count($fournisseurs_result) > 0) {
                    foreach($fournisseurs_result as $row){
                        echo '<option value="' . htmlspecialchars($row["FOURN_ID"], ENT_QUOTES, 'UTF-8') . '">' . htmlspecialchars($row["FOURN_NOM"], ENT_QUOTES, 'UTF-8') . '</option>';
                    }
                } else {
                    echo '<option value="">Aucun fournisseur disponible</option>';
                }
                ?>
            </select>

            <label for="prod_statut">Statut du Produit:</label>
            <select id="prod_statut" name="prod_statut" required>
                <option value="NON-ARCHIVE">Non-Archive</option>
                <option value="ARCHIVE">Archive</option>
            </select>

            <label for="prod_nom">Nom du Produit:</label>
            <input type="text" id="prod_nom" name="prod_nom" required>

            <label for="prod_detail">Détails du Produit:</label>
            <textarea id="prod_detail" name="prod_detail" required></textarea>

            <label for="prod_prix_achat">Prix d'Achat:</label>
            <input type="number" step="0.05" id="prod_prix_achat" name="prod_prix_achat" required>

            <label for="prod_prix_vente">Prix de Vente:</label>
            <input type="number" step="0.05" id="prod_prix_vente" name="prod_prix_vente" required>

            <label for="prod_qte_stock">Quantité en Stock:</label>
            <input type="number" id="prod_qte_stock" name="prod_qte_stock" required>

            <label for="prod_alerte">
                <input type="checkbox" id="prod_alerte" name="prod_alerte"> Alerte sur le Stock
            </label>

            <label for="prod_stock_min">Stock Minimum:</label>
            <input type="number" id="prod_stock_min" name="prod_stock_min">

            <label for="prod_image">Image du Produit:</label>
            <input type="file" id="prod_image" name="prod_image" accept="image/*">

            <button type="submit" class="btn">Ajouter le Produit</button>
        </form>
    </section>
    <?php include("includes/Footer.php"); ?>
</body>
</html>
