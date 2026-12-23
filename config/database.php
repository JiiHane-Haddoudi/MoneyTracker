<?php
$host = "localhost";
$dbname = "money_tracker";
$user = "root";
$password = "root";

try {

    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $user,
        $password
    );

    echo "Connexion réussie !";

} catch (PDOException $e) {

    echo "Erreur de connexion : " . $e->getMessage();

}

?>