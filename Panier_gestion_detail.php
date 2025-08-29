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

if (isset($_GET['comcli_id'])) {
    $comcli_id = (int)$_GET['comcli_id'];
    // Récupérer les détails des produits dans la commande
    $query = $conn->prepare("
        SELECT P.PROD_ID, P.PROD_NOM, LC.LOTCLI_PRIX_FIXE, LC.LOTCLI_QTE_PROD, (LC.LOTCLI_PRIX_FIXE * LC.LOTCLI_QTE_PROD) AS TOTAL
        FROM CB_PRODUIT P
        JOIN CB_LOT_CLIENT LC ON P.PROD_ID = LC.PROD_ID
        WHERE LC.COMCLI_ID = :comcli_id
    ");
    $query->execute(['comcli_id' => $comcli_id]);
    $articles = $query->fetchAll(PDO::FETCH_ASSOC);

    // Récupérer les détails des articles annulés
    $annule_query = $conn->prepare("
        SELECT P.PROD_ID, P.PROD_NOM, LCA.LOTCLIANNUL_PRIX_FIXE, LCA.LOTCLIANNUL_QTE_ANNULEE, (LCA.LOTCLIANNUL_PRIX_FIXE * LCA.LOTCLIANNUL_QTE_ANNULEE) AS TOTAL
        FROM CB_PRODUIT P
        JOIN CB_LOT_CLIENT_ANNULEE LCA ON P.PROD_ID = LCA.PROD_ID
        WHERE LCA.COMCLI_ID = :comcli_id
    ");
    $annule_query->execute(['comcli_id' => $comcli_id]);
    $articles_annules = $annule_query->fetchAll(PDO::FETCH_ASSOC);

    // Récupérer les informations de la commande et du client
    $client_query = $conn->prepare("
        SELECT U.UTI_NOM, CC.COMCLI_DATE_COMMANDE, CC.COMCLI_DATE_RECUPERATION, CC.COMCLI_STATUT
        FROM CB_COMMANDE_CLIENT CC
        JOIN CB_UTILISATEUR U ON CC.UTI_ID = U.UTI_ID
        WHERE CC.COMCLI_ID = :comcli_id
    ");
    $client_query->execute(['comcli_id' => $comcli_id]);
    $client_info = $client_query->fetch(PDO::FETCH_ASSOC);

} else {
    echo "Aucune commande sélectionnée.";
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['statut']) && isset($_POST['date_recuperation'])) {
        $new_statut = $_POST['statut'];
        $new_date_recuperation = $_POST['date_recuperation'];
        $previous_statut = $client_info['COMCLI_STATUT'];

        // Mettre à jour le statut et la date de récupération dans la base de données
        $update_commande_query = $conn->prepare("
            UPDATE CB_COMMANDE_CLIENT
            SET COMCLI_STATUT = :statut, COMCLI_DATE_RECUPERATION = :date_recuperation
            WHERE COMCLI_ID = :comcli_id
        ");
        $update_commande_query->execute([
            'statut' => $new_statut,
            'date_recuperation' => $new_date_recuperation,
            'comcli_id' => $comcli_id
        ]);

        // Gestion du stock en fonction du changement de statut
        if ($previous_statut === 'PAYEE' && $new_statut !== 'PAYEE') {
            $article_query = $conn->prepare("
                SELECT PROD_ID, LOTCLI_QTE_PROD FROM CB_LOT_CLIENT
                WHERE COMCLI_ID = :comcli_id
            ");
            $article_query->execute(['comcli_id' => $comcli_id]);
            $articles = $article_query->fetchAll(PDO::FETCH_ASSOC);

            foreach ($articles as $article) {
                $update_stock_query = $conn->prepare("
                    UPDATE CB_PRODUIT P
                    SET P.PROD_QTE_STOCK = P.PROD_QTE_STOCK + :quantity
                    WHERE P.PROD_ID = :prod_id
                ");
                $update_stock_query->execute(['quantity' => $article['LOTCLI_QTE_PROD'], 'prod_id' => $article['PROD_ID']]);
            }
        } elseif ($previous_statut !== 'PAYEE' && $new_statut === 'PAYEE') {
            // La commande passe à "PAYEE"
            // => Réduire le stock
            $article_query = $conn->prepare("
                SELECT PROD_ID, LOTCLI_QTE_PROD FROM CB_LOT_CLIENT
                WHERE COMCLI_ID = :comcli_id
            ");
            $article_query->execute(['comcli_id' => $comcli_id]);
            $articles = $article_query->fetchAll(PDO::FETCH_ASSOC);

            foreach ($articles as $article) {
                $update_stock_query = $conn->prepare("
                    UPDATE CB_PRODUIT P
                    SET P.PROD_QTE_STOCK = P.PROD_QTE_STOCK - :quantity
                    WHERE P.PROD_ID = :prod_id
                ");
                $update_stock_query->execute(['quantity' => $article['LOTCLI_QTE_PROD'], 'prod_id' => $article['PROD_ID']]);
            }
        }
        }
        // Mise à jour des quantités dans la commande et la section des articles annulés
        foreach ($_POST['prod_id'] as $key => $prod_id) {
            //echo " <br> POST : ";
            //print_r($_POST);
            $new_quantity = (int)$_POST['quantite'][$key];
            $new_annule_quantity = isset($_POST['annule_quantite'][$key]) ? (int)$_POST['annule_quantite'][$key] : 0;

            // Récupérer l'ancienne quantité dans la commande et les articles annulés
            $existing_query = $conn->prepare("
                SELECT LC.LOTCLI_QTE_PROD, LCA.LOTCLIANNUL_QTE_ANNULEE
                FROM CB_LOT_CLIENT LC
                LEFT JOIN CB_LOT_CLIENT_ANNULEE LCA ON LC.PROD_ID = LCA.PROD_ID AND LC.COMCLI_ID = LCA.COMCLI_ID
                WHERE LC.COMCLI_ID = :comcli_id AND LC.PROD_ID = :prod_id
            ");
            $existing_query->execute(['comcli_id' => $comcli_id, 'prod_id' => $prod_id]);
            $existing_data = $existing_query->fetch(PDO::FETCH_ASSOC);

            $current_quantity = (int)$existing_data['LOTCLI_QTE_PROD'];
            $current_annule_quantity = (int)$existing_data['LOTCLIANNUL_QTE_ANNULEE'];

            // Mise à jour de la quantité dans la commande
            if ($new_quantity >= 0 && $new_quantity != $current_quantity) {
                $update_query = $conn->prepare("
                    UPDATE CB_LOT_CLIENT
                    SET LOTCLI_QTE_PROD = :quantity
                    WHERE COMCLI_ID = :comcli_id AND PROD_ID = :prod_id
                ");
                $update_query->execute(['quantity' => $new_quantity, 'comcli_id' => $comcli_id, 'prod_id' => $prod_id]);

                // Calculer la différence et ajuster la quantité annulée
                $difference = $current_quantity - $new_quantity;

                if ($difference > 0) {  
                    // Ajouter la différence aux articles annulés
                    if ($current_annule_quantity > 0) {
                        $update_annule_query = $conn->prepare("
                            UPDATE CB_LOT_CLIENT_ANNULEE
                            SET LOTCLIANNUL_QTE_ANNULEE = LOTCLIANNUL_QTE_ANNULEE + :difference
                            WHERE COMCLI_ID = :comcli_id AND PROD_ID = :prod_id
                        ");
                        $update_annule_query->execute(['difference' => $difference, 'comcli_id' => $comcli_id, 'prod_id' => $prod_id]);
                    } else {
                        // Si l'article n'est pas encore annulé, l'ajouter dans la table des annulés
                        $insert_annule_query = $conn->prepare("
                            INSERT INTO CB_LOT_CLIENT_ANNULEE (COMCLI_ID, PROD_ID, LOTCLIANNUL_PRIX_FIXE, LOTCLIANNUL_QTE_ANNULEE)
                            VALUES (:comcli_id, :prod_id, :prix_fix, :annule_quantity)
                        ");
                        $insert_annule_query->execute([
                            'comcli_id' => $comcli_id,
                            'prod_id' => $prod_id,
                            'prix_fix' => $_POST['prix'][$key], // Utilisation de prix[] ici
                            'annule_quantity' => $difference
                        ]);
                    }
                
                

                }

            }

            // Mise à jour des articles annulés
            if ($new_annule_quantity >= 0 && $new_annule_quantity != $current_annule_quantity) {
                // Si la quantité annulée diminue, la remettre dans la commande
                if ($new_annule_quantity < $current_annule_quantity) {
                    $difference = $current_annule_quantity - $new_annule_quantity;

                    // Ajouter la différence à la quantité dans la commande
                    $update_commande_query = $conn->prepare("
                        UPDATE CB_LOT_CLIENT
                        SET LOTCLI_QTE_PROD = LOTCLI_QTE_PROD + :difference
                        WHERE COMCLI_ID = :comcli_id AND PROD_ID = :prod_id
                    ");
                    $update_commande_query->execute(['difference' => $difference, 'comcli_id' => $comcli_id, 'prod_id' => $prod_id]);
                
                }

                // Mise à jour ou insertion dans la table des articles annulés
                if ($current_annule_quantity > 0) {
                    $update_annule_query = $conn->prepare("
                        UPDATE CB_LOT_CLIENT_ANNULEE
                        SET LOTCLIANNUL_QTE_ANNULEE = :annule_quantity
                        WHERE COMCLI_ID = :comcli_id AND PROD_ID = :prod_id
                    ");
                    $update_annule_query->execute(['annule_quantity' => $new_annule_quantity, 'comcli_id' => $comcli_id, 'prod_id' => $prod_id]);
                } else {
                    // Si l'article n'est pas encore dans les annulés, l'ajouter
                    $insert_annule_query = $conn->prepare("
                        INSERT INTO CB_LOT_CLIENT_ANNULEE (COMCLI_ID, PROD_ID, LOTCLIANNUL_PRIX_FIXE, LOTCLIANNUL_QTE_ANNULEE)
                        VALUES (:comcli_id, :prod_id, :prix_fix, :annule_quantity)
                    ");
                    $insert_annule_query->execute([
                        'comcli_id' => $comcli_id,
                        'prod_id' => $prod_id,
                        'prix_fix' => $_POST['prix'][$key],
                        'annule_quantity' => $new_annule_quantity
                    ]);
                }
                

            }
        }
    
        header("Location: Panier_gestion_detail.php?comcli_id=$comcli_id");
        exit();
}


// Calcul du total de la commande
$total_commande = 0;
foreach ($articles as $article) {
    $total_commande += $article['TOTAL'];
}

// Calcul du total des articles annulés
$total_annules = 0;
foreach ($articles_annules as $article_annule) {
    $total_annules += $article_annule['TOTAL'];
}


$dateCommande = new DateTime($client_info['COMCLI_DATE_COMMANDE']);
$formattedDate = $dateCommande->format('d/m/Y');

?>

<div>
    
    
    <h2>Détails de la commande de <?= htmlspecialchars($client_info['UTI_NOM']) ?></h2>
    <p>Date de commande: <?= htmlspecialchars($formattedDate) ?></p>
    
    <form method="POST" action="">
        <label for="statut">Statut de la commande:</label>
        <select name="statut" id="statut" class="input" value="<?= $comcli_id ?>" onchange="this.form.submit()">
            <option value="EN-ATTENTE" <?= $client_info['COMCLI_STATUT'] === 'EN-ATTENTE' ? 'selected' : '' ?>>En attente</option>
            <option value="PAYEE" <?= $client_info['COMCLI_STATUT'] === 'PAYEE' ? 'selected' : '' ?>>Payée</option>
            <option value="ANNULEE" <?= $client_info['COMCLI_STATUT'] === 'ANNULEE' ? 'selected' : '' ?>>Annulée</option>
        </select>

        <label for="date_recuperation">Date de récupération:</label>
        <input type="date" name="date_recuperation" id="date_recuperation" class="input" value="<?= htmlspecialchars($client_info['COMCLI_DATE_RECUPERATION']) ?>" onchange="this.form.submit()" min="2010-01-02">
    </form>

    <hr>

    <h2>Articles dans la commande</h2>
    <table>
        <tr>
            <th>Produit</th>
            <th>Prix</th>
            <th>Quantité</th>
            <th>Total</th>
        </tr>
        <?php foreach ($articles as $article): ?>
            <?php if ($article['LOTCLI_QTE_PROD'] > 0): ?> <!-- Vérification pour afficher uniquement les articles avec une quantité > 0 -->
                <tr>
                    <td><?= htmlspecialchars($article['PROD_NOM']) ?></td>
                    <td><?= htmlspecialchars($article['LOTCLI_PRIX_FIXE']) ?> CHF</td>
                    <td>
                        <form method="POST" action="">
                            <input type="hidden" name="prod_id[]" value="<?= htmlspecialchars($article['PROD_ID']) ?>">
                            <input type="number" name="quantite[]" class="input" value="<?= htmlspecialchars($article['LOTCLI_QTE_PROD']) ?>">
                            <input type="hidden" name="prix[]" value="<?= htmlspecialchars($article['LOTCLI_PRIX_FIXE']) ?>">
                            <?php if ($client_info['COMCLI_STATUT'] !== 'PAYEE') : ?>
                                <button type="submit" class="btn">Modifier</button>
                            <?php endif; ?>

                        </form>
                    </td>
                    <td><?= htmlspecialchars($article['TOTAL']) ?> CHF</td>
                </tr>
            <?php endif; ?>
        <?php endforeach; ?>
    </table>
    <p>Total de la commande: <?= htmlspecialchars($total_commande) ?> CHF</p>

    <hr>

    <h2>Articles annulés</h2>
    <table>
        <tr>
            <th>Produit</th>
            <th>Prix</th>
            <th>Quantité</th>
        </tr>
        <?php foreach ($articles_annules as $article_annule): ?>
            <?php if ($article_annule['LOTCLIANNUL_QTE_ANNULEE'] > 0): ?> 
                <tr>
                    <td><?= htmlspecialchars($article_annule['PROD_NOM']) ?></td>
                    <td><?= htmlspecialchars($article_annule['LOTCLIANNUL_PRIX_FIXE']) ?> CHF</td>
                    <td><?= htmlspecialchars($article_annule['LOTCLIANNUL_QTE_ANNULEE']) ?></td>
                </tr>
            <?php endif; ?>
        <?php endforeach; ?>
    </table>
    <p>Total des articles annulés: <?= htmlspecialchars($total_annules) ?> CHF</p>
</div>
