<?php
session_start();
require __DIR__ . '/../config/database.php';
$id = $_GET['id'];

$req = $pdo -> prepare(' DELETE FROM transactions WHERE id = :id');
$req->execute(['id'=> $id]);
$transaction = $req->fetch(PDO::FETCH_ASSOC);

if ($req){
        header('Location: dashboard.php');
        exit;
}

?>

