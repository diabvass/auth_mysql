<?php
session_start();
if(isset($_SESSION['user']['matricule'])){
     header("Location: ./app.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Oauth Manuelle</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">
        <h2>Authentification PHP</h2>


        <div>
            <a href="./log/login.php"><button>Se connecter</button></a>
            <a href="./log/sign.php"><button>S'inscrire</button></a>
        </div>


    </div>

</body>


</html>