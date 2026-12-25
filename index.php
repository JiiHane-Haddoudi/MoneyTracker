<?php

session_start();

require __DIR__ . '/config/database.php';

$erreurs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nom = trim($_POST['nom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // Validation
    if ($nom === '') {
        $erreurs[] = 'Le nom est obligatoire.';
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = 'Email invalide.';
    }

    if (strlen($password) < 8) {
        $erreurs[] = '8 caractères minimum.';
    }

    if (!$erreurs) {

        // Vérifier si l'email existe
        $verif = $pdo->prepare(
            'SELECT id FROM users WHERE email = :email'
        );

        $verif->execute([':email' => $email]);

        if ($verif->fetch()) {

            $erreurs[] = 'Cet email est déjà utilisé.';

        } else {

            // Hasher le mot de passe
            $hash = password_hash($password, PASSWORD_DEFAULT);

            // Insérer dans la base de données
            $sql = $pdo->prepare('
                INSERT INTO users (full_name, email, password)
                VALUES (:nom, :email, :mdp)
            ');

            $sql->execute([
                ':nom' => $nom,
                ':email' => $email,
                ':mdp' => $hash
            ]);

            header('Location: connexion.php');
            exit;
        }
    }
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

<?php foreach ($erreurs as $erreur): ?>
    <p style="color:red;">
        <?= htmlspecialchars($erreur) ?>
    </p>
<?php endforeach; ?>

<form action="" method="POST">

    <div>
        <label for="nom">Nom</label>
        <input type="text" id="nom" name="nom" required>
    </div>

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