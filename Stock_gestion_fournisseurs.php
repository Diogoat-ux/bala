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


// Ajout fournisseur
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_FOURNISSEUR'])) {
    $FOURN_NOM = trim($_POST['FOURN_NOM']);
    $FOURN_ADRESSE = trim($_POST['FOURN_ADRESSE']);
    $FOURN_CONTACT = trim($_POST['FOURN_CONTACT']);

    if (!empty($FOURN_NOM) && !empty($FOURN_ADRESSE) && !empty($FOURN_CONTACT)) {

        $check_query = $conn->prepare("SELECT * FROM CB_FOURNISSEUR WHERE FOURN_NOM = :FOURN_NOM");
        $check_query->execute(['FOURN_NOM' => $FOURN_NOM]);

        if ($check_query->rowCount() == 0) {

            $insert_query = $conn->prepare("INSERT INTO CB_FOURNISSEUR (FOURN_NOM, FOURN_ADRESSE, FOURN_CONTACT) VALUES (:FOURN_NOM, :FOURN_ADRESSE, :FOURN_CONTACT)");
            $insert_query->execute([
                'FOURN_NOM' => $FOURN_NOM,
                'FOURN_ADRESSE' => $FOURN_ADRESSE,
                'FOURN_CONTACT' => $FOURN_CONTACT
            ]);
            $message = "Le Fournisseur a été ajouté avec succès.";
            // Enregistrer l'action d'ajout
        enregistrerActionUtilisateur($conn, $_SESSION['UTI_ID'], "Ajout du Fournisseur : " . $FOURN_NOM);
            
        } else {
            $message = "Ce Fournisseur existe déjà.";
        }
    } else {
        $message = "Veuillez remplir tous les champs.";
    }
    ?>
    <script>
        openPopup('Succès', 'Fournisseur enregistré !' ,'5000');
    </script>
    <?php
}

//Modifier fournisseur
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['edit_FOURNISSEUR'])) {
    $FOURN_ID = (int)$_POST['FOURN_ID'];
    $new_nom = trim($_POST['new_nom']);
    $new_adresse = trim($_POST['new_adresse']);
    $new_contact = trim($_POST['new_contact']);

    $fields = [];
    if (!empty($new_nom)) {
        $fields['FOURN_NOM'] = $new_nom;
    }
    if (!empty($new_adresse)) {
        $fields['FOURN_ADRESSE'] = $new_adresse;
    }
    if (!empty($new_contact)) {
        $fields['FOURN_CONTACT'] = $new_contact;
    }

    if (count($fields) > 0) {
        $set_clause = implode(', ', array_map(fn($field) => "$field = :$field", array_keys($fields)));
        $update_query = $conn->prepare("UPDATE CB_FOURNISSEUR SET $set_clause WHERE FOURN_ID = :FOURN_ID");

        $params = array_merge($fields, ['FOURN_ID' => $FOURN_ID]);
        $update_query->execute($params);
        $message = "Le Fournisseur a été modifié avec succès.";
        // Enregistrer l'action de modification
        enregistrerActionUtilisateur($conn, $_SESSION['UTI_ID'], "Modification du Fournisseur ID $FOURN_ID");
    } else {
        $message = "Veuillez entrer au moins une valeur à modifier.";
    }

    ?>
    <script>
        openPopup('Succès', 'Fournisseur modifié !' ,'5000');
    </script>
    <?php
}


$query = $conn->prepare("SELECT FOURN_ID, FOURN_NOM, FOURN_ADRESSE, FOURN_CONTACT FROM CB_FOURNISSEUR");
$query->execute();
$FOURNISSEURS = $query->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Fournisseurs</title>
    <link rel="stylesheet" href="css/style.css">
    
</head>
<body>
    <section>
        <h2>Gestion des Fournisseurs</h2>
        <?php if (isset($message)): ?>
            
            <script>
                openPopup('Action effectuée', '<?=$message?>',3000);
            </script>
        
        <?php endif; ?>

        <form action="Stock_gestion_fournisseurs.php" method="post">
            <h3>Ajouter un nouveau Fournisseur</h3>
            <label for="FOURN_NOM">Nom du Fournisseur :</label>
            <input type="text" name="FOURN_NOM" id="FOURN_NOM" required>
            <label for="FOURN_ADRESSE">Adresse :</label>
            <input type="text" name="FOURN_ADRESSE" id="FOURN_ADRESSE" required>
            <label for="FOURN_CONTACT">Contact :</label>
            <input type="text" name="FOURN_CONTACT" id="FOURN_CONTACT" required>
            <button type="submit" name="add_FOURNISSEUR" class="btn">Ajouter</button>
        </form>
        <hr style="border: 1px solid #ccc; width: 100%;"/>
        <h3>Liste des Fournisseurs</h3>
        <?php if (count($FOURNISSEURS) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nom du Fournisseur</th>
                        <th>Adresse</th>
                        <th>Contact</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($FOURNISSEURS as $FOURNISSEUR): ?>
                        <tr>
                            <td><?= htmlspecialchars($FOURNISSEUR['FOURN_ID']) ?></td>
                            <td><?= htmlspecialchars($FOURNISSEUR['FOURN_NOM']) ?></td>
                            <td><?= htmlspecialchars($FOURNISSEUR['FOURN_ADRESSE']) ?></td>
                            <td><?= htmlspecialchars($FOURNISSEUR['FOURN_CONTACT']) ?></td>
                            <td>
                                <form action="Stock_gestion_fournisseurs.php" method="post">
                                    <input type="hidden" name="FOURN_ID" value="<?= $FOURNISSEUR['FOURN_ID'] ?>">
                                    <input type="text" name="new_nom" placeholder="Nouveau nom">
                                    <input type="text" name="new_adresse" placeholder="Nouvelle adresse">
                                    <input type="text" name="new_contact" placeholder="Nouveau contact">
                                    <button type="submit" name="edit_FOURNISSEUR" class="btn">Modifier</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>Aucun Fournisseur disponible.</p>
        <?php endif; ?>
    </section>
</body>
</html>
