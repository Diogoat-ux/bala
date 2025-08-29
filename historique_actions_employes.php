<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Historique des Actions Employé</title>
    <link rel="stylesheet" href="css/style.css">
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
if ($type == 'CLIENT' || $type == 'EMPLOYEE') {
    header('Location: index.php');
    exit();
}

$uti_id = $_SESSION["UTI_ID"];

// Récupération des utilisateurs
$utilisateurs_query = $conn->prepare("
    SELECT UTI_ID, UTI_NOM, UTI_PRENOM, UTI_TYPE 
    FROM CB_UTILISATEUR 
    WHERE UTI_TYPE IN ('EMPLOYEE', 'ADMINISTRATEUR')
");
$utilisateurs_query->execute();
$utilisateurs = $utilisateurs_query->fetchAll(PDO::FETCH_ASSOC);

$selected_user_actions = [];
if (isset($_POST['utilisateur'])) {
    $selected_user_id = htmlspecialchars($_POST['utilisateur']);
    
    // Récupération des actions de l'utilisateur sélectionné
    $actions_query = $conn->prepare("
        SELECT ACTION_DESCRIPTION, ACTION_DATE 
        FROM CB_ACTIONS 
        WHERE UTI_ID = :uti_id 
        ORDER BY ACTION_DATE DESC
    ");
    $actions_query->execute(['uti_id' => $selected_user_id]);
    $selected_user_actions = $actions_query->fetchAll(PDO::FETCH_ASSOC);
}
?>
<section>
    <h2>Historique des Actions Employé</h2>

    <form method="POST" action="historique_actions_employes.php">
        <div class="input-group">
            <label for="utilisateur">Sélectionnez un employé :</label>
            <select name="utilisateur" id="utilisateur" class="input" onchange="this.form.submit()">
                <option value="">-- Choisir un employé --</option>
                <?php foreach ($utilisateurs as $utilisateur): ?>
                    <option value="<?= $utilisateur['UTI_ID'] ?>" <?= (isset($selected_user_id) && $selected_user_id == $utilisateur['UTI_ID']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($utilisateur['UTI_PRENOM'] . ' ' . $utilisateur['UTI_NOM']) ?> (<?= htmlspecialchars($utilisateur['UTI_TYPE']) ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
    </form>

    <?php if (!empty($selected_user_actions)): ?>
        <h3>Actions de <?= htmlspecialchars($utilisateur['UTI_PRENOM'] . ' ' . $utilisateur['UTI_NOM']) ?></h3>
        <table>
            <thead>
                <tr>
                    <th>Description de l'action</th>
                    <th>Date de l'action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($selected_user_actions as $action): ?>
                    <tr>
                        <td><?= htmlspecialchars($action['ACTION_DESCRIPTION']) ?></td>
                        <td><?= htmlspecialchars((new DateTime($action['ACTION_DATE']))->format('d/m/Y H:i:s')) ?></td>

                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php elseif (isset($selected_user_id)): ?>
        <p>Aucune action trouvée pour cet employé.</p>
    <?php endif; ?>
</section>

<?php include("includes/Footer.php"); ?>
</body>
</html>
