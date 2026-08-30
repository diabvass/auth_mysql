<?php
require_once dirname(__DIR__) . "/ini.php";



$host = $_ENV['DB_HOST'];
$user = $_ENV['DB_USER'];
$pass = $_ENV['DB_PASS'];
$db = $_ENV['DB_NAME'];

try {

    $connect = new mysqli($host, $user, $pass, $db);
    if ($connect->connect_error) {
        throw new ErrorException('erreur');
    }

} catch (\Throwable $th) {
    echo json_encode([
        'statut' => 'error',
        'messsage' => 'Problème rencontré lors de la connexion'
    ]);
    exit();
}