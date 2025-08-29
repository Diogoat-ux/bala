<?php
include("includes/Header.php"); 
$conn = dbConnect();

if (!isset($_SESSION['UTI_ID'])) {
    header('Location: index.php');
    exit();
}
$uti_id = $_SESSION["UTI_ID"];

$getCommandeID_query = $conn->prepare("SELECT COMCLI_ID FROM CB_COMMANDE_CLIENT WHERE UTI_ID = :uti_id AND COMCLI_STATUT = 'NON-CONFIRME'");
$getCommandeID_query->execute(['uti_id' => $uti_id]);
$comm_id_result = $getCommandeID_query->fetch(PDO::FETCH_ASSOC);

if ($comm_id_result) {
    $comm_id = $comm_id_result['COMCLI_ID'];
} else {
    $comm_id = null; 
}

// VERIFIER SUPPRESSION PRODUIT
if (isset($_GET['remove']) && isset($_GET['prod_id']) && $comm_id) {
    $prod_id = (int)$_GET['prod_id'];
    $delete_query = $conn->prepare("DELETE FROM CB_LOT_CLIENT WHERE COMCLI_ID = :comm_id AND PROD_ID = :prod_id");
    $delete_query->execute(['comm_id' => $comm_id, 'prod_id' => $prod_id]);
    ?>
        <script>
            openPopup('Succès', 'Produit supprimé' ,'5000');
        </script>

    <?php
}

// VERIFIER LA MISE A JOUR D'UN PRODUIT
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['prod_id']) && isset($_POST['quantite']) && $comm_id) {
    $prod_id = (int)$_POST['prod_id'];
    $quantite = (int)$_POST['quantite'];

    $update_query = $conn->prepare("UPDATE CB_LOT_CLIENT SET LOTCLI_QTE_PROD = :quantite WHERE COMCLI_ID = :comm_id AND PROD_ID = :prod_id");
    $update_query->execute(['quantite' => $quantite, 'comm_id' => $comm_id, 'prod_id' => $prod_id]);
}
// VALIDER PANIER
// VALIDER PANIER
if (isset($_POST['valider_panier']) && $comm_id) {
    $date_recuperation = $_POST['date_recuperation'];

    $total_query = $conn->prepare("
        SELECT SUM(P.PROD_PRIX_VENTE * LC.LOTCLI_QTE_PROD) AS TOTAL
        FROM CB_PRODUIT P
        JOIN CB_LOT_CLIENT LC ON P.PROD_ID = LC.PROD_ID
        WHERE LC.COMCLI_ID = :comm_id
    ");
    $total_query->execute(['comm_id' => $comm_id]);
    $total = $total_query->fetch(PDO::FETCH_ASSOC)['TOTAL'];

    if ($total === null) {
        $total = 0; 
    }

    // Mise à jour du prix et statut de la commande
    $update_price_query = $conn->prepare("
        UPDATE CB_COMMANDE_CLIENT 
        SET COMCLI_PRIX = :total, COMCLI_DATE_RECUPERATION = :date_recuperation, COMCLI_STATUT = 'EN-ATTENTE'
        WHERE COMCLI_ID = :comm_id
    ");
    $update_price_query->execute([
        'total' => $total,
        'date_recuperation' => $date_recuperation,
        'comm_id' => $comm_id
    ]);

    // Mise à jour du prix dans CB_LOT_CLIENT
    $update_stock_query = $conn->prepare("
        UPDATE CB_LOT_CLIENT LC
        JOIN CB_PRODUIT P ON LC.PROD_ID = P.PROD_ID
        SET LC.LOTCLI_PRIX_FIXE = P.PROD_PRIX_VENTE
        WHERE LC.COMCLI_ID = :comm_id
    ");
    $update_stock_query->execute(['comm_id' => $comm_id]);

    $description_action = "Validation panier";
    enregistrerActionUtilisateur($conn, $uti_id, $description_action);

    ?>
        <script>
            openPopup('Succès', 'Votre commande est confirmée' ,'5000');
            setTimeout(function() {
                window.location.href = 'Panier.php';
            }, 4000); // Délai avant la redirection
        </script>
    <?php
    exit();
}


// AFFICHER PANIER
if ($comm_id) {
    $query = $conn->prepare("
        SELECT P.PROD_ID, P.PROD_NOM, P.PROD_PRIX_VENTE, LC.LOTCLI_QTE_PROD, 
               (P.PROD_PRIX_VENTE * LC.LOTCLI_QTE_PROD) AS TOTAL
        FROM CB_PRODUIT P
        JOIN CB_LOT_CLIENT LC ON P.PROD_ID = LC.PROD_ID
        WHERE LC.COMCLI_ID = :comm_id
    ");
    $query->execute(['comm_id' => $comm_id]);
    $panier = $query->fetchAll(PDO::FETCH_ASSOC);
} else {
    $panier = [];
}

$total_panier = 0;
foreach ($panier as $item) {
    $total_panier += ($item['TOTAL'] ?? 0); 
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8" />
    <link rel="stylesheet" href="css/stylePanier.css" />
    <title>Votre Panier</title>
</head>
<body>
    <section>
        <h2>Votre Panier</h2>
        <?php if (count($panier) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Nom du produit</th>
                        <th>Prix Unitaire</th>
                        <th>Quantité</th>
                        <th>Total</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($panier as $item): ?>
                        <tr>
                            <td><?= htmlspecialchars($item['PROD_NOM']) ?></td>
                            <td><?= number_format($item['PROD_PRIX_VENTE'] ?? 0, 2) ?> CHF</td>
                            <td>
                                <form action="Panier.php" method="post">
                                    <input type="hidden" name="prod_id" value="<?= $item['PROD_ID'] ?>">
                                    <input type="number" name="quantite" value="<?= $item['LOTCLI_QTE_PROD'] ?>" min="1">
                                    <button type="submit" class="btn">Modifier</button>
                                </form>
                            </td>
                            <td><?= number_format($item['TOTAL'] ?? 0, 2) ?> CHF</td>
                            <td><a href="Panier.php?remove=1&prod_id=<?= $item['PROD_ID'] ?>" class="btn">Supprimer</a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <p><strong>Total du panier :</strong> <?= number_format($total_panier, 2) ?> CHF</p>
            <form action="Panier.php" method="post">
                <label for="date_recuperation">À quelle date souhaitez-vous venir chercher votre commande ?</label>
                <input class="input" type="date" id="date_recuperation" name="date_recuperation" required>
                <button type="submit" name="valider_panier" class="btn">Valider le panier</button>
            </form>
        <?php else: ?>
            <p>Aucun article</p>
        <?php endif; ?>
    </section>
    <?php include("includes/Footer.php"); ?>
</body>
</html>

