<?php

require_once dirname(__DIR__) . "/ini.php";
ini_set('display_errors', 0);
header('Content-Type: application/json');
require_once dirname(__DIR__) . "/database/connect.db.php";
session_start();


if (isset($_POST["connexion"])) {
    $email = htmlspecialchars($_POST["email"]);
    $passe = htmlspecialchars($_POST["passe"]);

    if (empty($email) || empty($passe)) {
        echo json_encode(['statut' => 'error', 'message' => 'Donnée manquantes']);
        exit();
    }

    // On cherche l'utilisateur par son email
    $verif = $connect->prepare("SELECT * FROM user WHERE email = ?");
    $verif->bind_param("s", $email);
    $verif->execute();
    $resultat = $verif->get_result();

    if ($resultat->num_rows === 1) {
        $user = $resultat->fetch_assoc();

        if (password_verify($passe, $user['passe'])) {
            echo json_encode(['statut' => 'success', 'message' => 'connexion reussie']);
            $_SESSION['user'] = [
                'nom' => $user['nom'],
                'prenom' => $user['prenoms'],
                'email' => $user['email'],
                'matricule' => $user['matricule']
            ];
        } else {
            echo json_encode(['error' => 'error', 'message' => 'Email ou mot de passe incorecte']);
        }
    } else {
        echo json_encode(['error' => 'error', 'message' => 'Email ou mot de passe incorecte']);
    }
    exit();
}



if (isset($_POST["inscription"])) {
    $nom = htmlspecialchars($_POST["nom"]);
    $prenom = htmlspecialchars($_POST["prenom"]);
    $email = htmlspecialchars($_POST["email"]);
    $passe = $_POST["passe"];
    $confirme = $_POST["confirme"];



    if (empty($nom) || empty($prenom) || empty($email) || empty($passe)) {
        echo json_encode([
            'statut' => 'error',
            'message' => 'Données manquantes',
        ]);
        exit();
    }

    if ($passe !== $confirme) {
        echo json_encode([
            'statut' => 'error',
            'message' => 'La confirmation du mot de passe est incorrecte'
        ]);
        exit();
    }

    $matricule = $nom[0] . $prenom[0] . (date('ysi')) - rand(1, 90);
    $passe = password_hash($passe, PASSWORD_DEFAULT);


    //  requête d'insertion
    try {

        $insert = $connect->prepare("INSERT INTO user (matricule, nom, prenoms, email, passe) VALUES(?,?,?,?,?)");
        $insert->bind_param("sssss", $matricule, $nom, $prenom, $email, $passe);

        if ($insert->execute()) {
            echo json_encode(['statut' => 'success', 'message' => 'Inscription acceptée']);
            $_SESSION['user'] = [
                'nom' => $nom,
                'prenom' => $prenom,
                'email' => $email,
                'matricule' => $matricule
            ];
        } else {
            echo json_encode(['statut' => 'error', 'message' => 'Erreur de serveur' . $connect->error]);
        }
        exit();

    } catch (\Throwable $th) {
        if ($th->getCode() === 1062) {
            echo json_encode(['statut' => "error", 'message' => 'Vous avez un compte inscrit à cet email']);
            exit();
        }
        echo json_encode(['statut' => "error", 'message' => 'Erreur rencontré. Réessayer svp']);

    }
}

