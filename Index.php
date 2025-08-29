<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8" />
    <title>Accueil</title>
    <link rel="stylesheet" href="css/index.css" />
</head>

<body>
    <?php include("includes/Header.php"); ?>

    <section> <?php
    // FIN V2
                // -----fait par diogo

                // si mail est enregistré et qu'il contient la valeur send ca affiche un message (voir envoi_mail)
                if (isset($_GET['mail']) && $_GET['mail'] == 'send') {
                ?>
            <script>
                openPopup('Succès', "Regardez votre boîte mail", 3000);
            </script>
        <?php
                    // si password est enregistré et qu'il contient la valeur changed ca affiche un message (voir valider_changer_mdp)
                } elseif (isset($_GET['password']) && $_GET['password'] == 'changed') {
        ?>
            <script>
                openPopup('Succès', "Votre mot de passe a été modifié", 3000);
            </script>
        <?php
                    // si mail est enregistré et qu'il contient la valeur pasInscrit ca affiche un message (voir envoi_mail)
                } elseif (isset($_GET['mail']) && $_GET['mail'] == 'pasInscrit') {
        ?>
            <script>
                openPopup('Erreur', "Vous n'êtes pas inscrit", 3000);
            </script>
        <?php
                    // si token est enregistré et qu'il contient la valeur expired ca affiche un message (voir changer_mdp)
                } elseif (isset($_GET['token']) && $_GET['token'] == 'expired') {
        ?>
            <script>
                openPopup('Erreur', "Le lien de réinitialisation est invalide ou a expiré.", 3000);
            </script>
        <?php
                    // si token est enregistré et qu'il contient la valeur notDefined ca affiche un message (voir changer_mdp)
                } elseif (isset($_GET['token']) && $_GET['token'] == 'notDefined') {
        ?>
            <script>
                openPopup('Erreur', "Le lien de réinitialisation est invalide ou a expiré.", 3000);
            </script>
        <?php
                } elseif (isset($_GET['reservation']) && $_GET['reservation'] == 'enregistre') {
                    ?>
                        <script>
                            openPopup('Succès', "Votre réservation a été enregistrée", 3000);
                        </script>
                    <?php
                            }
                // ---------


        ?>
        <!--Redirection vers EasterEgg.php après 10 click sur le logo-->
        <script>
            let clickCount = 0;

            function handleClick() {
                clickCount++;
                if (clickCount === 10) {
                    window.location.href = "EasterEgg.php";
                }
            }
        </script>

        <div id="centerimg" onclick="handleClick()">
            <img src="image/Logo.png" alt="Logo">
        </div>
    </section>

    <?php include("includes/Footer.php"); ?>
</body>

</html>