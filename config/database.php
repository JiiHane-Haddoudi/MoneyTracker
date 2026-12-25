<?php

$host = "127.0.0.1";
$port = "3308";
$dbname = "money_tracker";
$user = "root";
$password = "root";

try {

    $pdo = new PDO(
        "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4",
        $user,
        $password
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);


} catch (PDOException $e) {

    echo "Erreur de connexion : " . $e->getMessage();

}

?>