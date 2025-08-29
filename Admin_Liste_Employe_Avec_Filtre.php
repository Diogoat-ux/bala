<!-- DIOGO -->
<?php 
session_start();


if (!isset($_SESSION['UTI_ID'])) {
    header('Location: index.php');
    exit();
}


$type = $_SESSION['UTI_TYPE'];
if ($type == 'CLIENT' || $type == 'EMPLOYEE') {
    header('Location: index.php');
    exit();
}

        ?>

<section>
    <?php
        // ajout de la base de donnée dans la page
        require_once('crud/BDD_Connexion.php');
        // connexion à la base de donnée avec dbConnect()
        $mysqlClient = dbConnect();

        // requete pour récupérer les utilisateurs selon un filtre potentiel
        $listeEmploye = "SELECT * FROM CB_UTILISATEUR WHERE TRUE";

        // $param va servir a enregistrer les variables qui ont été récupérées avec le formulaire de filtre
        $param = [];

        // si le nom n'est pas vide, donc si une donnée a été récupérée, ça incrémente la requete avec le contenu
        // et ca enregistre la variable et sa veleur dans $param
        if (!empty($_POST['nom'])) {
            $listeEmploye .= " AND UTI_NOM LIKE :nom";
            $param["nom"] = "%".$_POST['nom']. "%";
        }

        // si le prenom n'est pas vide, donc si une donnée a été récupérée, ça incrémente la requete avec le contenu
        // et ca enregistre la variable et sa veleur dans $param
        if (!empty($_POST['prenom'])) {
            $listeEmploye .= " AND UTI_PRENOM LIKE :prenom";
            $param["prenom"] = "%".$_POST['prenom']. "%";
        }

        // si l'email n'est pas vide, donc si une donnée a été récupérée, ça incrémente la requete avec le contenu
        // et ca enregistre la variable et sa veleur dans $param
        if (!empty($_POST['email'])) {
            $listeEmploye .= " AND UTI_EMAIL LIKE :email";
            $param["email"] = "%".$_POST['email']. "%";
        }

        // si le tel n'est pas vide, donc si une donnée a été récupérée, ça incrémente la requete avec le contenu
        // et ca enregistre la variable et sa veleur dans $param
        if (!empty($_POST['tel'])) {
            $listeEmploye .= " AND UTI_NUM_TEL LIKE :tel";
            $param["tel"] = "%".$_POST['tel']. "%";
        }

        // si la date n'est pas vide, donc si une donnée a été récupérée, ça incrémente la requete avec le contenu
        // et ca enregistre la variable et sa veleur dans $param
        if (!empty($_POST['date'])) {
            $listeEmploye .= " AND EMP_DATE_EMBAUCHE LIKE :date";
            $param["date"] = "%".$_POST['date']. "%";
        }

        // si le stat n'est pas vide, donc si une donnée a été récupérée, ça incrémente la requete avec le contenu
        // et ca enregistre la variable et sa veleur dans $param
        if (!empty($_POST['stat'])) {
            $listeEmploye .= " AND UTI_STATUT = :stat";
            $param["stat"] = $_POST['stat'];
        }

        // enregistrement du type de l'utilisateur voulu dans $param (des employés)
        $listeEmploye .= " AND UTI_TYPE = :type";
        $param["type"] = 'EMPLOYEE';


        $Employés = $mysqlClient->prepare($listeEmploye);
        // recupération des variables enregistrées dans $param
        $Employés->execute($param);

        $unEmpl = $Employés->fetchAll(PDO::FETCH_ASSOC); 

    ?>

    <div id="tableauEmploye">
        <!-- création d'un tableau pour afficher les employés -->
        <table>
            <thead>
                <tr>
                    <!-- en-tête du tableau -->
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Email</th>
                    <th>Tel</th>
                    <th>Date Embauche</th>
                    <th>Statut</th>
                    <th>Changer statut</th>
            </thead>
            <tbody>

            <?php
                // pour chaque employé qui doit être affiché, ça crée une nouvelle ligne avec les valeurs concernées
                foreach ($unEmpl as $empl) { ?>
                    <tr>
                        <td><?= htmlspecialchars($empl['UTI_NOM']); ?></td>
                        <td><?= htmlspecialchars($empl['UTI_PRENOM']); ?></td>
                        <td><?= htmlspecialchars($empl['UTI_EMAIL']); ?></td>
                        <td><?= htmlspecialchars($empl['UTI_NUM_TEL']); ?></td>
                        <td>
                        <?php
                        $date = new DateTime($empl['EMP_DATE_EMBAUCHE']);
                        echo htmlspecialchars($date->format('d/m/Y')); // Formate la date en jour/mois/année heure
                        ?></td>
                        <td><?= $empl['UTI_STATUT']; ?></td>
                        <td>
                            <!-- formulaire avec une liste déroulante pour pouoir changer le statut si besoin et redirection dans Admin_Employe_changer_statut -->
                            <form  action="Admin_Employe_changer_statut.php" method="POST">
                                <!-- récuépration de l'id de l'idée qui a été choisi -->
                                <input type="hidden" name="id" value="<?= $empl['UTI_ID']; ?>">
                                <div class="input-group">
                                        <!-- submit on change pour "soummetre" le formulaire dès qu'un statut a été choisi -->
                                    <select class="input" id="stat" name="stat" onchange="this.form.submit()">
                                        <option value="" disabled selected>-- Sélectionner un statut --</option>
                                        <option value="ARCHIVE" >ARCHIVE</option>
                                        <option value="NON-ARCHIVE" >NON-ARCHIVE</option>
                                    </select>
                                </div>
                            </form>
                        </td>
                        
                    </tr>
                <?php
                    }
                ?>
            </tbody>
        </table>
    </div>
    
</section>



</body>

</html>