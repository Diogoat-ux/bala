<!DOCTYPE html> 
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Mots Bannis</title>
    <link rel="stylesheet" href="css/styleGestionMots.css">
</head>
<body>

<?php
include("includes/Header.php"); 

$conn = dbConnect();

// Fonction pour traiter les mots (séparés par , ; ou retour à la ligne)
function traiterMots($input) {
    $input = str_replace(["\n", "\r", ";"], ',', $input);
    $mots = array_map('trim', explode(',', $input));
    return array_filter($mots); // On enlève les éléments vides
}


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $mots_ajoutes = [];

    if (isset($_FILES['file_mots']) && $_FILES['file_mots']['tmp_name']) {
        $file = $_FILES['file_mots']['tmp_name'];
        $content = file_get_contents($file);
        $mots_ajoutes = array_merge($mots_ajoutes, traiterMots($content));
    }

    if (!empty($_POST['new_mot'])) {
        $mots_ajoutes = array_merge($mots_ajoutes, traiterMots($_POST['new_mot']));
    }


    foreach ($mots_ajoutes as $mot) {
        try {
            $insert_query = $conn->prepare("INSERT INTO CB_MOTS_BANNI (MOT) VALUES (:mot)");
            $insert_query->execute(['mot' => htmlspecialchars($mot)]);
        } catch (PDOException $e) {
            echo "<p>Erreur : le mot '$mot' existe déjà ou est invalide.</p>";
        }
    }
    echo "<p>Mots ajoutés avec succès !</p>";
}


if (isset($_GET['delete_mot_id'])) {
    $mot_id = (int)$_GET['delete_mot_id'];
    $delete_query = $conn->prepare("DELETE FROM CB_MOTS_BANNI WHERE MOT_ID = :mot_id");
    $delete_query->execute(['mot_id' => $mot_id]);
    echo "<p>Mot supprimé avec succès !</p>";
}


if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['mot_id'])) {
    foreach ($_POST['mot_id'] as $key => $mot_id) {
        $mot = htmlspecialchars($_POST['mot'][$key]);

        $update_query = $conn->prepare("UPDATE CB_MOTS_BANNI SET MOT = :mot WHERE MOT_ID = :mot_id");
        $update_query->execute(['mot' => $mot, 'mot_id' => $mot_id]);
    }
    echo "<p>Mots modifiés avec succès !</p>";
}


$search_term = '';
if (isset($_GET['search_mot'])) {
    $search_term = htmlspecialchars($_GET['search_mot']);
}

$query = $conn->prepare("
    SELECT MOT_ID, MOT 
    FROM CB_MOTS_BANNI
    WHERE MOT LIKE :search_term
    ORDER BY MOT ASC
");
$query->execute(['search_term' => '%' . $search_term . '%']);
$mots = $query->fetchAll(PDO::FETCH_ASSOC);
?>

<section>
    <h2>Gestion des Mots Bannis</h2>

    <form method="POST" enctype="multipart/form-data" action="Idee_mot_banni.php">
        <div class="input-group">
            <textarea name="new_mot" placeholder="Ajouter des mots interdits (séparés par des virgules, points-virgules ou retours à la ligne)"></textarea>
        </div>
        <div class="input-group">
            <input type="file" name="file_mots" accept=".txt">
        </div>
        <button type="submit" class="btn">Ajouter</button>
    </form>

    <form method="GET" action="Idee_mot_banni.php">
        <div class="input-group">
            <input type="text" name="search_mot" value="<?= htmlspecialchars($search_term) ?>" placeholder="Rechercher un mot interdit" onkeyup="this.form.submit()">
        </div>
    </form>

    <?php if (count($mots) > 0): ?>
        <form method="POST" action="Idee_mot_banni.php">
            <table>
                <thead>
                    <tr>
                        <th>Mot</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($mots as $mot): ?>
                        <tr>
                            <td>
                                <input type="hidden" name="mot_id[]" value="<?= $mot['MOT_ID'] ?>">
                                <input type="text" name="mot[]" value="<?= htmlspecialchars($mot['MOT']) ?>">
                            </td>
                            <td>
                                <a href="Idee_mot_banni.php?delete_mot_id=<?= $mot['MOT_ID'] ?>" class="btn">Supprimer</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <button type="submit" class="btn">Valider les modifications</button>
        </form>
    <?php else: ?>
        <p>Aucun mot banni trouvé.</p>
    <?php endif; ?>
</section>

<?php include("includes/Footer.php"); ?>

</body>
</html>
