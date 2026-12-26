<?php
// connexion.php
session_start();
require __DIR__ . '/../config/database.php';
$erreur = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
$req = $pdo->prepare('SELECT * FROM users WHERE email = :email');
$req->execute([':email' => trim($_POST['email'] ?? '')]);
$membre = $req->fetch();
if ($membre && password_verify($_POST['password'] ?? '', $membre['password'])) {
session_regenerate_id(true);
$_SESSION['user_id'] = $membre['id'];
$_SESSION['full_name'] = $membre['full_name'];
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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Money Tracker | Connexion</title>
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
                    Bienvenue
                </p>

                <h2 class="text-3xl md:text-4xl font-bold mt-3">
                    Heureux de vous revoir !
                </h2>

                <p class="text-[#8B776A] mt-3">
                    Connectez-vous pour gérer vos finances.
                </p>
            </div>

            <!-- Login Card -->
            <div class="bg-white rounded-2xl shadow-lg shadow-[#3B2418]/5 border border-[#EADFD4] overflow-hidden">

                <div class="bg-[#F2E4D5] px-7 py-5 border-b border-[#EADFD4]">
                    <h3 class="text-lg font-bold text-[#5C3825]">
                        Connexion à votre compte
                    </h3>

                    <p class="text-sm text-[#8B776A] mt-1">
                        Entrez vos informations personnelles.
                    </p>
                </div>

                <form action="connexion.php" method="POST" class="p-7 space-y-6">
                        <p style="color:red;">
                        <?= htmlspecialchars($erreur) ?>
                        </p>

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
                            placeholder="Votre mot de passe"
                            required
                            class="w-full border border-[#E4D5C7] rounded-xl px-4 py-3 outline-none focus:border-[#A65324] focus:ring-2 focus:ring-[#D97732]/20 transition"
                        >
                    </div>

                    <!-- Submit -->
                    <button
                        type="submit"
                        class="w-full bg-[#A65324] hover:bg-[#823F1C] text-white font-semibold py-3.5 rounded-xl shadow-md shadow-[#A65324]/20 transition duration-300"
                    >
                        Se connecter
                    </button>

                </form>

            </div>

            <!-- Register Link -->
            <p class="text-center text-sm text-[#8B776A] mt-7">
                Vous n'avez pas encore de compte ?

                <a href="register.php"
                   class="text-[#A65324] font-bold hover:text-[#D97732] transition">
                    S'inscrire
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
