<!-- DIOGO -->
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8" />
    <link rel="stylesheet" href="css/styleFormIdee.css" />
    <title>Changement des informations de l'idée</title>
</head>
<body>



    <!-- include du header pour pouvoir l'afficher -->
    <?php include("includes/Header.php");?>
    <section> 
    <?php 

if (!isset($_SESSION['UTI_ID'])) {
    header('Location: index.php');
    exit();
}


$type = $_SESSION['UTI_TYPE'];
if ($type == 'CLIENT' || $type == 'EMPLOYEE') {
    header('Location: index.php');
    exit();
}

?><?php
    // récupération de l'id de l'idée
    $id = $_POST['id'];

    // ajout de la base de donnée dans la page
    require_once('crud/BDD_Connexion.php');

    // connexion à la base de donnée avec dbConnect()
    $mysqlClient = dbConnect();

    // requete pour récupérer l'idée selon son id
    $Idee = $mysqlClient->prepare("SELECT * FROM CB_IDEE WHERE IDEE_ID = :id");
    // attribution des variables
    $Idee->execute([
        'id' => $id,
    ]);
    $uneIdee = $Idee->fetch(PDO::FETCH_ASSOC); ?>
            
    <div id="formulaireIdee">
        <!-- formulaire qui va afficher automatiquement le contenu de l'idée choisie et redirection vers Idee_Validation_Modif-->
    <form action="Idee_Validation_Modif.php" method="post">
            
    <fieldset>
        <div class="input-group">
            <label class="lbl_input" for="contenu">Donnez vos idées !</label>
            <!--  htmlspecialchars($uneIdee['IDEE_CONTENU']);  sert a afficher le contenu de l'idée choisie et l'employé-e peut modifier et valider le contenu -->
            <textarea type="text" class="input" id="contenu" name="contenu" maxlength="240" required><?= htmlspecialchars($uneIdee['IDEE_CONTENU']); ?></textarea><br><br>
        </div>
        <!-- soummetre l'idée avec le contenu mis à jour -->
        <input type="hidden" name="id" value="<?= $id; ?>">
        <input type="submit" class="btn" value="Soumettre">
    </fieldset>
    </form>
            


        

           
         
</div>
        
        
    </section>
    <!-- include du footer pour pouvoir l'afficher -->
    <?php include("includes/Footer.php"); ?>
</body>

</html>