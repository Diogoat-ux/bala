<!-- DIOGO -->

<head>
    <meta charset="utf-8" />
    <title>Mot de passe oublié</title>
    <link rel="stylesheet" href="css/styleFormMDPOublie.css" />
</head>

<body>
    <!-- include du header pour pouvoir l'afficher -->
    <?php include("includes/Header.php"); ?>

    <section>
        <h1>Entrez votre email</h1>
        <!-- formulaire avec redirection vers envoi_mail -->
        <div id="formulaireOublie">
            <form class="input-group" action="Envoi_Mail.php" method="post">
                <fieldset>
                    <label class="lbl-input" for="email">Email:</label><br>
                    <input class="input" type="email" id="email" name="email"><br><br>
                    <button class="btn" type="submit" name="envoyer" value="envoyer">Envoyer</button>
                </fieldset>
            </form>
        </div>
    </section>

    <!-- include du footer pour pouvoir l'afficher -->
    <?php include("includes/Footer.php"); ?>
</body>

</html>