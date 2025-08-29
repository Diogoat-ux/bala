<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?php echo isset($produit['PROD_NOM']) ? htmlspecialchars($produit['PROD_NOM']) : 'Détails du produit'; ?></title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/styleCatalogue_detail.css">

</head>
<body>  
<script src="Javascript/Popup.js"></script>
<?php
    include("crud/Functions.php");
    include("includes/Header.php"); 





    // RECUPERER L'ID DU PRODUIT
    if (isset($_GET['id'])) {
        $produitId = $_GET['id'];
        $db = dbConnect();

        $query = $db->prepare('
            SELECT * 
            FROM CB_PRODUIT 
            WHERE PROD_ID = :id 
            AND PROD_STATUT = "NON-ARCHIVE"
        ');
        $query->bindValue(':id', $produitId, PDO::PARAM_INT);
        $query->execute();
        $produit = $query->fetch(PDO::FETCH_ASSOC);
    }

    // AJOUT AU PANIER
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['prod_id'], $_POST['quantity'])) {
        if (!isset($_SESSION['UTI_ID'])) {
            // Si l'utilisateur n'est pas connecté, ne pas ajoute au panier
            ?>
            <script>
                openModal(document.getElementById("connexion"));
                openPopup('Erreur', 'Veuillez vous connecter' ,'5000');
            </script>

            <?php
        } else {
            $prod_id = (int)$_POST['prod_id'];
            $quantity = (int)$_POST['quantity'];
            $uti_id = $_SESSION["UTI_ID"];
            
            $query = $db->prepare("
                SELECT COMCLI_ID 
                FROM CB_COMMANDE_CLIENT 
                WHERE UTI_ID = :uti_id 
                AND COMCLI_STATUT = 'NON-CONFIRME'
            ");
            $query->execute(['uti_id' => $uti_id]);
            $commande = $query->fetch(PDO::FETCH_ASSOC);
            
            if (!$commande) {
                $insert_commande = $db->prepare("
                    INSERT INTO CB_COMMANDE_CLIENT (UTI_ID, COMCLI_STATUT, COMCLI_DATE_COMMANDE)
                    VALUES (:uti_id, 'NON-CONFIRME', NOW())
                ");
                $insert_commande->execute(['uti_id' => $uti_id]);

                $comcli_id = $db->lastInsertId();
            } else {
                $comcli_id = $commande['COMCLI_ID'];
            }

            $check_query = $db->prepare("
                SELECT * FROM CB_LOT_CLIENT 
                WHERE PROD_ID = :prod_id 
                AND COMCLI_ID = :comcli_id
            ");
            $check_query->execute(['prod_id' => $prod_id, 'comcli_id' => $comcli_id]);
            $produit_existant = $check_query->fetch(PDO::FETCH_ASSOC);

            if ($produit_existant) {
                $new_quantity = $produit_existant['LOTCLI_QTE_PROD'] + $quantity;
                $update_query = $db->prepare("
                    UPDATE CB_LOT_CLIENT 
                    SET LOTCLI_QTE_PROD = :new_quantity 
                    WHERE PROD_ID = :prod_id 
                    AND COMCLI_ID = :comcli_id
                ");
                $update_query->execute(['new_quantity' => $new_quantity, 'prod_id' => $prod_id, 'comcli_id' => $comcli_id]);
            } else {
                $insert_query = $db->prepare("
                    INSERT INTO CB_LOT_CLIENT (PROD_ID, COMCLI_ID, LOTCLI_QTE_PROD) 
                    VALUES (:prod_id, :comcli_id, :quantity)
                ");
                $insert_query->execute(['prod_id' => $prod_id, 'comcli_id' => $comcli_id, 'quantity' => $quantity]);
            }

            ?>
        <script>
            openPopup('Succès', 'Article ajouté au panier !', 4000);
            setTimeout(function() {
                window.location.href = 'Catalogue.php';
            }, 4000); // Délai avant la redirection
        </script>
        <?php
            
            exit();
        }
    }
    ?>

    <section class="produit-detail">
        <div class="produit-container">
            <div class="produit-image">
                <?php if (!empty($produit['PROD_IMAGE'])): ?>
                    <img src="data:image/jpg;base64,<?php echo htmlspecialchars(base64_encode($produit['PROD_IMAGE'])); ?>" alt="<?php echo htmlspecialchars($produit['PROD_NOM']); ?>">
                <?php else: ?>
                    <img src="image/nodata.jpg" alt="Image non disponible">
                <?php endif; ?>
            </div>
            <div class="produit-info">
                <h1><?php echo isset($produit['PROD_NOM']) ? htmlspecialchars($produit['PROD_NOM']) : 'Pas de nom'; ?></h1>
                <p class="produit-price">Prix: <?php echo isset($produit['PROD_PRIX_VENTE']) ? number_format($produit['PROD_PRIX_VENTE'], 2, ',', ' ') . ' CHF' : 'Prix non disponible'; ?></p>
                <div class="produit-description">
                    <p>
                        <details>
                            <summary>Détails</summary>
                            <?php echo !empty($produit['PROD_DETAIL']) ? nl2br(htmlspecialchars($produit['PROD_DETAIL'])) : 'Aucune description'; ?>
                        </details>
                    </p>
                </div>
                <p class="produit-stock">
                    <?php echo isset($produit['PROD_QTE_STOCK']) && $produit['PROD_QTE_STOCK'] > 0 ? 'En stock' : 'Indisponible'; ?>
                </p>

                <form action="" method="post">
                    <input type="hidden" name="prod_id" value="<?php echo $produit['PROD_ID']; ?>">
                    <div class="produit-quantity">
                        <label for="quantity">Quantité :</label>
                        <div class="input-group">
                        <select id="quantity" name="quantity" class="input">
                            <?php
                            $maxQuantity = min(20, $produit['PROD_QTE_STOCK']);
                            for ($i = 1; $i <= $maxQuantity; $i++): ?>
                                <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    <button type="submit" class="btn">Ajouter au panier</button>
                </form>
            </div>
        </div>
    </section>

<?php include("includes/Footer.php"); ?>
</body>
</html>