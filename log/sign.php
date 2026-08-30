<?php 
session_start();
$_SESSION['user'] = 'f' ;
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription</title>
    <link rel="stylesheet" href="../style.css">
</head>

<body>
    <div class="container login">
        <h2>Inscrivez-vous</h2>
        <div class="cardForm">
            <form id="signForm">
                <div>
                    <input type="text" name="nom" placeholder="Nom">
                </div>
                <div>
                    <input type="text" name="prenom" placeholder="Prénoms">
                </div>
                <div>
                    <input type="email" name="email" placeholder="Email">
                </div>
                <div>
                    <input type="password" name="passe" placeholder="Mot de passe">
                </div>
                <div>
                    <input type="password" name="confirme" placeholder="Confirmer le mot de passe">
                </div>

                <div>
                    <button type="submit">S'inscrire</button>
                </div>
            </form>
        </div>


        <div class="infos">
            <?php
            if (!isset($_SESSION['idUser'])): ?>
                Vous avez un compte ? <a href="./login.php">
                    Connexion
                </a>
                <div class="message"></div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        const form = document.querySelector("#signForm");
        const message = document.querySelector('.message')


        form.addEventListener("submit", async (e) => {
            e.preventDefault()
            const data = new FormData(form);
            data.append('inscription', true)

            try {
                const reponse = await fetch('./dir.log.php', {
                    method: 'POST',
                    body: data
                })

                const result = await reponse.json();

                if (!reponse.ok) {
                    throw new Error('Erreur de serveur')
                }
                if (result.statut === 'success') {
                    window.location.href = '../app.php';
                }
                message.textContent = result.message

            }
            catch (err) {
                message.textContent = err.message
            }
        })
    </script>
</body>

</html>