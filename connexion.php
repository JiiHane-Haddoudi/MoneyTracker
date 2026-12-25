<?php
// connexion.php
session_start();
require __DIR__ . '/config/database.php';
$erreur = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
$req = $pdo->prepare('SELECT * FROM users WHERE email = :email');
$req->execute([':email' => trim($_POST['email'] ?? '')]);
$membre = $req->fetch();
if ($membre && password_verify($_POST['password'] ?? '', $membre['password'])) {
session_regenerate_id(true);
$_SESSION['membre_id'] = $membre['id'];
$_SESSION['membre_nom'] = $membre['full_name'];
header('Location: dashboard.php');
exit;
}
$erreur = 'Email ou mot de passe incorrect.';
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription</title>
</head>
<body>

<h2>Créer un compte</h2>

 
    <p style="color:red;">
        <?= htmlspecialchars($erreur) ?>
    </p>


<form action="" method="POST">


    <div>
        <label for="email">Email</label>
        <input type="email" id="email" name="email" required>
    </div>

    <div>
        <label for="mot_de_passe">Mot de passe</label>
        <input type="password" id="password"
               name="password" required>
    </div>

    <button type="submit">S'inscrire</button>

</form>

</body>
</html>
