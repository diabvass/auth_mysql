<?php session_start(); ?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        
    </style>
</head>

<body>
    <div class="container">
        <h2>Connectez-vous</h2>
        <div class="cardForm">
            <form id="loginForm">
                <div>
                    <input type="email" name="email" placeholder="Email">
                </div>
                <div>
                    <input type="password" name="passe" placeholder="Mot de passe">
                </div>

                <div>
                    <button type="submit">Se connecter</button>
                </div>
            </form>
        </div>


        <div class="infos">
            <?php
            if (!isset($_SESSION['idUser'])): ?>
                Pas de compte ou mot de pass oublié? <a href="./sign.php">
                    S'inscrire ici
                </a>
                <div class="message"></div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        const form = document.querySelector("#loginForm");
        const message = document.querySelector('.message');
        
        form.addEventListener("submit", async (e) => {
            e.preventDefault()
            const data = new FormData(form);
            data.append('connexion', true)

            try {
                const reponse = await fetch('./dir.log.php', {
                    method: 'POST',
                    body: data
                })

                const result = await reponse.json();
                if (!reponse.ok) {
                    throw new Error(result.message || 'Erreur de serveur')
                }

                if (result.statut === 'success') {
                    window.location.href = '../app.php';
                }
                message.textContent = (result.message)
            }
            catch (err) {
                console.log(err)
            }
        })
    </script>
</body>

</html>