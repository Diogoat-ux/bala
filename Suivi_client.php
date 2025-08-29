<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Suivi de Commandes et Réservations</title>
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

$client_id = $_SESSION["UTI_ID"];


// Récupération des commandes du client, en excluant les commandes avec le statut 'NON-CONFIRME'
$commandes_query = $conn->prepare("
    SELECT COMCLI_ID, COMCLI_DATE_COMMANDE, COMCLI_DATE_RECUPERATION, COMCLI_STATUT, COMCLI_PRIX
    FROM CB_COMMANDE_CLIENT 
    WHERE UTI_ID = :client_id
    AND COMCLI_STATUT != 'NON-CONFIRME'
");

$commandes_query->execute(['client_id' => $client_id]);
$commandes = $commandes_query->fetchAll(PDO::FETCH_ASSOC);

// Récupération des réservations du client
$reservations_query = $conn->prepare("
    SELECT RESER_ID, RESER_DATE, RESER_STATUT 
    FROM CB_RESERVATION 
    WHERE UTI_ID = :client_id
");
$reservations_query->execute(['client_id' => $client_id]);
$reservations = $reservations_query->fetchAll(PDO::FETCH_ASSOC);

// Annuler une commande ou une réservation
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['cancel_command'])) {
        $command_id = htmlspecialchars($_POST['cancel_command']);
        $cancel_query = $conn->prepare("UPDATE CB_COMMANDE_CLIENT SET COMCLI_STATUT = 'ANNULEE' WHERE COMCLI_ID = :comcli_id");
        $cancel_query->execute(['comcli_id' => $command_id]);

        // Enregistrement de l'annulation
        $action_description = "Annulation de la commande ID $command_id";
        $log_action_query = $conn->prepare("INSERT INTO CB_ACTIONS (UTI_ID, ACTION_DESCRIPTION) VALUES (:uti_id, :action_description)");
        $log_action_query->execute([
            'uti_id' => $_SESSION['UTI_ID'],
            'action_description' => $action_description
        ]);

        ?>
            <script>
                openPopup('Action effectuée', 'Commande annulée',3000);
                setTimeout(function() {
                window.location.href = 'Suivi_client.php';
            }, 4000); // Délai avant la redirection
            </script>
        <?php
        //header("Location: Suivi_client.php");
        exit();

    } elseif (isset($_POST['cancel_reservation'])) {
        $RESER_ID = htmlspecialchars($_POST['cancel_reservation']);
        $cancel_query = $conn->prepare("UPDATE CB_RESERVATION SET RESER_STATUT = 'ANNULE' WHERE RESER_ID = :RESER_ID");
        $cancel_query->execute(['RESER_ID' => $RESER_ID]);

        // Enregistrement de l'annulation
        $action_description = "Annulation de la réservation ID $RESER_ID";
        $log_action_query = $conn->prepare("INSERT INTO CB_ACTIONS (UTI_ID, ACTION_DESCRIPTION) VALUES (:uti_id, :action_description)");
        $log_action_query->execute([
            'uti_id' => $_SESSION['UTI_ID'],
            'action_description' => $action_description
        ]);

        ?>
            <script>
                openPopup('Action effectuée', 'Réservation annulée',5000);
                setTimeout(function() {
                window.location.href = 'Suivi_client.php';
            }, 4000); // Délai avant la redirection
            </script>
        <?php
        //header("Location: Suivi_client.php");
        exit();
    }
    
}
?>

<section>
    <h2>Mes Commandes</h2>
    <?php if (empty($commandes)): ?>
        <p>Vous n'avez passé aucune commande.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Numéro de commande</th>
                    <th>Date de commande</th>
                    <th>Date de retrait</th>
                    <th>Statut</th>
                    <th>Prix total</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($commandes as $commande): ?>
                    <tr>
                        <td><?= htmlspecialchars($commande['COMCLI_ID']) ?></td>
                        <td><?= (new DateTime($commande['COMCLI_DATE_COMMANDE']))->format('d/m/Y') ?></td>
                        <td><?= (new DateTime($commande['COMCLI_DATE_RECUPERATION']))->format('d/m/Y') ?></td>
                        <td><?= htmlspecialchars($commande['COMCLI_STATUT']) ?></td>
                        <td><?= htmlspecialchars($commande['COMCLI_PRIX']) ?> CHF</td>
                        <td>
                            <?php if ($commande['COMCLI_STATUT'] === 'EN-ATTENTE'): ?>
                                <form method="POST" style="display:inline;">
                                    <input type="hidden" name="cancel_command" value="<?= $commande['COMCLI_ID'] ?>">
                                    <button type="submit" class="btn">Annuler</button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
    <hr style="border: 1px solid #ccc; width: 100%;"/>
    <h2>Mes Réservations</h2>
    <?php if (empty($reservations)): ?>
        <p>Vous n'avez fait aucune réservation.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Muméro de Réservation</th>
                    <th>Date de Réservation</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($reservations as $reservation): ?>
                    <tr>
                        <td><?= htmlspecialchars($reservation['RESER_ID']) ?></td>
                        <td><?= (new DateTime($reservation['RESER_DATE']))->format('d/m/Y') ?></td>
                        <td><?= htmlspecialchars($reservation['RESER_STATUT']) ?></td>
                        <td>
                            <?php if ($reservation['RESER_STATUT'] === 'EN-ATTENTE'): ?>
                                <form method="POST" style="display:inline;">
                                    <input type="hidden" name="cancel_reservation" value="<?= $reservation['RESER_ID'] ?>">
                                    <button type="submit" class="btn">Annuler</button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
    <hr style="border: 1px solid #ccc; width: 100%;"/>
</section>


<?php include("includes/Footer.php"); ?>
</body>
</html>
