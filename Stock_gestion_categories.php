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


if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_CATEGORIE'])) {
    $CATEGORIE_nom = trim($_POST['CATEGORIE_nom']);
    
    if (!empty($CATEGORIE_nom)) {
        $check_query = $conn->prepare("SELECT * FROM CB_CATEGORIE WHERE CATEGORIE_NOM = :CATEGORIE_nom");
        $check_query->execute(['CATEGORIE_nom' => $CATEGORIE_nom]);
        
        if ($check_query->rowCount() == 0) {
            $insert_query = $conn->prepare("INSERT INTO CB_CATEGORIE (CATEGORIE_NOM) VALUES (:CATEGORIE_nom)");
            $insert_query->execute(['CATEGORIE_nom' => $CATEGORIE_nom]);
            $message = "La Catégorie a été ajoutée avec succès.";
            // Enregistrer l'action après l'ajout réussi de la catégorie
            enregistrerActionUtilisateur($conn, $_SESSION['UTI_ID'], "Ajout d'une nouvelle catégorie : " . $CATEGORIE_nom);
        } else {
            $message = "Cette Catégorie existe déjà.";
        }
    } else {
        $message = "Veuillez entrer un nom de Catégorie.";
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['edit_CATEGORIE'])) {
    foreach ($_POST['CATEGORIE_id'] as $key => $CATEGORIE_id) {
        $new_nom = trim($_POST['new_nom'][$key]);

        if (!empty($new_nom)) {
            $check_query = $conn->prepare("SELECT * FROM CB_CATEGORIE WHERE CATEGORIE_NOM = :new_nom AND CATEGORIE_ID != :CATEGORIE_id");
            $check_query->execute(['new_nom' => $new_nom, 'CATEGORIE_id' => $CATEGORIE_id]);

            if ($check_query->rowCount() == 0) {
                $update_query = $conn->prepare("UPDATE CB_CATEGORIE SET CATEGORIE_NOM = :new_nom WHERE CATEGORIE_ID = :CATEGORIE_id");
                $update_query->execute(['new_nom' => $new_nom, 'CATEGORIE_id' => $CATEGORIE_id]);
                $message = "La Catégorie avec ID $CATEGORIE_id a été modifiée avec succès.";
                // Enregistrer l'action après la modification réussie de la catégorie
                enregistrerActionUtilisateur($conn, $_SESSION['UTI_ID'], "Modification de la catégorie ID $CATEGORIE_id en : " . $new_nom);
            } else {
                $message = "Le nom de Catégorie $new_nom existe déjà pour une autre catégorie.";
            }
        }
    }
}

$query = $conn->prepare("SELECT CATEGORIE_ID, CATEGORIE_NOM FROM CB_CATEGORIE");
$query->execute();
$CATEGORIEs = $query->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Catégories de produits</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <section>
        <h2>Gestion des Catégories de produits</h2>

        <?php if (isset($message)): ?>
            <script>
                openPopup('Action effectuée', '<?=$message?>',3000);
            </script>
        <?php endif; ?>

        <form action="Stock_gestion_categories.php" method="post">
            <h3>Ajouter une nouvelle Catégorie</h3>
            <label for="CATEGORIE_nom">Nom de la Catégorie :</label>
            <input type="text" name="CATEGORIE_nom" id="CATEGORIE_nom" required>
            <button type="submit" name="add_CATEGORIE" class="btn">Ajouter</button>
        </form>

        <h3>Liste des Catégories</h3>
        <?php if (count($CATEGORIEs) > 0): ?>
            <form action="Stock_gestion_categories.php" method="post">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nom de la Catégorie</th>
                            <th>Nouveau nom</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($CATEGORIEs as $CATEGORIE): ?>
                            <tr>
                                <td><?= htmlspecialchars($CATEGORIE['CATEGORIE_ID']) ?></td>
                                <td><?= htmlspecialchars($CATEGORIE['CATEGORIE_NOM']) ?></td>
                                <td>
                                    <input type="hidden" name="CATEGORIE_id[]" value="<?= $CATEGORIE['CATEGORIE_ID'] ?>">
                                    <input type="text" name="new_nom[]" placeholder="Nouveau nom" value="<?= htmlspecialchars($CATEGORIE['CATEGORIE_NOM']) ?>" required>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <button type="submit" name="edit_CATEGORIE" class="btn">Modifier</button>
            </form>
        <?php else: ?>
            <p>Aucune Catégorie disponible.</p>
        <?php endif; ?>
    </section>
    <?php include("includes/Footer.php"); ?>
</body>
</html>

