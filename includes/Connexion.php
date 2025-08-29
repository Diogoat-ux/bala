<div id="connexion" class="modal">
    <label for="login_email">Mail:</label>
    <input type="email" id="login_email" name="login_email" required>
    <label for="login_motDePasse">Mot de passe:</label>
    <input type="password" id="login_motDePasse" name="login_motDePasse" required>
    <button id="login_submit">connexion</button>
    <a href="Login_Inscription.php">Créer un compte</a>
    <a href="Login_Mot_De_Passe_Oublié.php">Mot de passe oublié?</a>
    <script>
        var input_email = document.getElementById('login_email');
        var input_motdepass = document.getElementById('login_motDePasse');
        //envoyer la demande de connexion
        document.getElementById('login_submit').addEventListener('click', function() {
            document.body.style.cursor = 'wait';
            var xmlhttp = new XMLHttpRequest();
            xmlhttp.onreadystatechange = function() {
                if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
                    var jsonData = JSON.parse(xmlhttp.responseText);
                    document.body.style.cursor = 'default';
                    if (jsonData.success) {
                        reload_structure();
                        openPopup('Succès',jsonData.message,3000);
                        closeModal(document.getElementById("connexion"));
                    }else{
                        openPopup('Erreur',jsonData.message,3000);
                        input_email.value = NULL;
                        input_motdepass.value = NULL;
                    }
                    //que faire a la récéption de la page web ( afficher une réponse/message d'erreur ou les liste ect...)
                }
            };
            //reception des donnée et traitement de celle ci
            let data = new FormData();

            data.append('email',input_email.value);
            data.append('motDePasse', input_motdepass.value);

            xmlhttp.open("POST", "crud/Login/Login_Connexion.php");//la page de connexion
            xmlhttp.send(data);       
        });
    </script>
</div>
