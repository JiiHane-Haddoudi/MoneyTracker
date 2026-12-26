<?php

session_start();

require __DIR__ . '/../config/database.php';

$erreurs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nom = trim($_POST['nom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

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

        $verif = $pdo->prepare(
            'SELECT id FROM users WHERE email = :email'
        );

        $verif->execute([':email' => $email]);

        if ($verif->fetch()) {

            $erreurs[] = 'Cet email est déjà utilisé.';

        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $sql = $pdo->prepare('
                INSERT INTO users (full_name, email, password)
                VALUES (:nom, :email, :password)
            ');

            $sql->execute([
                ':nom' => $nom,
                ':email' => $email,
                ':password' => $hash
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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Money Tracker | Inscription</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen bg-[#FAF6F1] text-[#3B2418]">

    <!-- Navbar -->
    <nav class="bg-[#3B2418] text-white px-6 md:px-12 py-5 shadow-md">
        <h1 class="text-2xl font-bold tracking-wide">
            Money<span class="text-[#D97732]">Tracker</span>
        </h1>
    </nav>

    <!-- Main -->
    <main class="min-h-[85vh] flex items-center justify-center px-5 py-12">

        <div class="w-full max-w-md">

            <!-- Heading -->
            <div class="text-center mb-8">
                <p class="text-sm font-semibold tracking-[3px] text-[#A65324] uppercase">
                    Rejoignez-nous
                </p>

                <h2 class="text-3xl md:text-4xl font-bold mt-3">
                    Créez votre compte
                </h2>

                <p class="text-[#8B776A] mt-3">
                    Commencez à suivre vos revenus et dépenses.
                </p>
            </div>

            <!-- Register Card -->
            <div class="bg-white rounded-2xl shadow-lg shadow-[#3B2418]/5 border border-[#EADFD4] overflow-hidden">

                <div class="bg-[#F2E4D5] px-7 py-5 border-b border-[#EADFD4]">
                    <h3 class="text-lg font-bold text-[#5C3825]">
                        Informations personnelles
                    </h3>

                    <p class="text-sm text-[#8B776A] mt-1">
                        Remplissez les champs pour vous inscrire.
                    </p>
                </div>

                <form action="index.php" method="POST" class="p-7 space-y-5">
                    <?php foreach ($erreurs as $erreur): ?>
                        <p style="color:red;">
                        <?= htmlspecialchars($erreur) ?>
                        </p>
                    <?php endforeach; ?>

                    <!-- Full Name -->
                    <div>
                        <label for="nom" class="block text-sm font-semibold mb-2">
                            Nom complet
                            <span class="text-[#A65324]">*</span>
                        </label>

                        <input
                            type="text"
                            id="nom"
                            name="nom"
                            placeholder="Votre nom complet"
                            required
                            class="w-full border border-[#E4D5C7] rounded-xl px-4 py-3 outline-none focus:border-[#A65324] focus:ring-2 focus:ring-[#D97732]/20 transition"
                        >
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm font-semibold mb-2">
                            Adresse email
                            <span class="text-[#A65324]">*</span>
                        </label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="exemple@email.com"
                            required
                            class="w-full border border-[#E4D5C7] rounded-xl px-4 py-3 outline-none focus:border-[#A65324] focus:ring-2 focus:ring-[#D97732]/20 transition"
                        >
                    </div>

                    <!-- Password -->
                    <div>
                        <label for="password" class="block text-sm font-semibold mb-2">
                            Mot de passe
                            <span class="text-[#A65324]">*</span>
                        </label>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Minimum 8 caractères"
                            minlength="8"
                            required
                            class="w-full border border-[#E4D5C7] rounded-xl px-4 py-3 outline-none focus:border-[#A65324] focus:ring-2 focus:ring-[#D97732]/20 transition"
                        >
                    </div>


                    <!-- Submit -->
                    <button
                        type="submit"
                        class="w-full bg-[#A65324] hover:bg-[#823F1C] text-white font-semibold py-3.5 rounded-xl shadow-md shadow-[#A65324]/20 transition duration-300"
                    >
                        Créer mon compte
                    </button>

                </form>

            </div>

            <!-- Login Link -->
            <p class="text-center text-sm text-[#8B776A] mt-7">
                Vous avez déjà un compte ?

                <a href="php/connexion.php"
                   class="text-[#A65324] font-bold hover:text-[#D97732] transition">
                    Se connecter
                </a>
            </p>

            <!-- Footer -->
            <p class="text-center text-xs text-[#A18B7B] mt-8">
                Money Tracker · Gérez votre argent intelligemment.
            </p>

        </div>

    </main>

</body>
</html>
