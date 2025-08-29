<!-- DIOGO -->
<section>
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
    <?php
    // ajout de la base de donnée dans la page
    require_once('crud/BDD_Connexion.php');

    // requete qui va servir a afficher les idées selon un filtre potentiel
    // avec un join sur CB_UTILISATEUR pour récupérer le nom et prénom de la personne qui a envoyé l'idée
    $listeIdees = "SELECT * FROM CB_IDEE JOIN CB_UTILISATEUR ON CB_IDEE.UTI_ID = CB_UTILISATEUR.UTI_ID WHERE TRUE";

    // $param va servir a enregistrer les variables qui ont été récupérées avec le formulaire de filtre
    // saiam m'a aidé pour le $param
    $param = [];

    // si le contenu n'est pas vide, donc si une donnée a été récupérée, ça incrémente la requete avec le contenu
    // et ca enregistre la variable et sa veleur dans $param
    if (!empty($_POST['contenu'])) {
        $listeIdees .= " AND IDEE_CONTENU LIKE :contenu";
        $param["contenu"] = "%" . $_POST['contenu'] . "%";
    }

    // si le statut n'est pas vide, donc si une donnée a été récupérée, ça incrémente la requete avec le contenu
    // et ca enregistre la variable et sa veleur dans $param
    if (!empty($_POST['stat'])) {
        $listeIdees .= " AND IDEE_STATUT = :stat";
        $param["stat"] = $_POST['stat'];
    }

    // connexion à la base de donnée avec dbConnect()
    $mysqlClient = dbConnect();
    $Idées = $mysqlClient->prepare($listeIdees);
    // recupération des variables enregistrées dans $param
    $Idées->execute($param);
    $uneiDee = $Idées->fetchAll(PDO::FETCH_ASSOC);

    ?>

    <div id="tableauIdee">
        <!-- création d'un tableau pour afficher les idées -->
        <table>
            <thead>
                <tr>
                    <!-- en-tête du tableau -->
                    <th>Nom</th>
                    <th>Contact</th>
                    <th>Contenu</th>
                    <th>Statut</th>
                    <th>Changer statut</th>
                    <th>Changer Info</th>
                </tr>
            </thead>
            <tbody>

                <?php
                // pour chaque idée qui doit être affichée, ça crée une nouvelle ligne avec les valeurs concernées
                foreach ($uneiDee as $idee) { ?>
                    <tr>
                        <td><?= htmlspecialchars($idee['UTI_NOM']); ?></td>
                        <td><?= htmlspecialchars($idee['UTI_EMAIL']); ?></td>
                        <td><?= htmlspecialchars($idee['IDEE_CONTENU']); ?></td>
                        <td><?= $idee['IDEE_STATUT']; ?></td>
                        <td>
                            <!-- formulaire avec une liste déroulante pour pouoir changer le statut si besoin et redirection dans Idee_Changer_statut -->
                            <form action="Idee_changer_statut.php" method="POST">
                                <!-- récuépration de l'id de l'idée qui a été choisi -->
                                <input type="hidden" name="id" value="<?= $idee['IDEE_ID']; ?>">
                                <div class="input-group">
                                    <!-- submit on change pour "soummetre" le formulaire dès qu'un statut a été choisi -->
                                    <select class="input" id="stat" name="stat" onchange="this.form.submit()">
                                        <option value="" disabled selected>-- Sélectionner un statut --</option>
                                        <option value="ARCHIVE">ARCHIVE</option>
                                        <option value="NON-ARCHIVE">NON-ARCHIVE</option>
                                    </select>
                                </div>
                            </form>
                        </td>
                        <td>
                            <!-- bouton qui redirige vers Idee_Changer_Informations si une modification est nécessaire (faute d'orthographe ou autre) -->
                            <form id="submit" action="Idee_Changer_Informations.php" method="POST">
                                <!-- récuépration de l'id de l'idée qui a été choisi -->
                                <input type="hidden" name="id" value="<?= $idee['IDEE_ID']; ?>">
                                <input class="btn" type="submit" value="Modifier">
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