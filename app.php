<?php
session_start();
if (!isset($_SESSION['user']['matricule'])) {
    header("Location: ./index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Authentification Manuelle</title>
    <link rel="stylesheet" href="./style.css">
    <style>
        .info {
            margin-bottom: 15px;
            font-size: 16px;
        }
        span {
            font-weight: bold;
            color: orangered;
        }
    </style>
</head>

<body>
    <div class="container">
        <div>
            <h3>Salut <?= $_SESSION['user']['nom'] . ' ' . $_SESSION['user']['prenom'] ?></h3>
            <div class="info"> 
                Vous êtes connecté au matricule 
                <span class="accent"><?= $_SESSION['user']['matricule'] ?></span>
            </div>
            <a href="./log/logout.php"><button type="button">Se deconnecter</button></a>
        </div>
    </div>
</body>

</html>