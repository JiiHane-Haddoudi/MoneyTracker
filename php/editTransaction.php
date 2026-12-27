<?php
session_start();
require __DIR__ . '/../config/database.php';

$id = $_GET['id'];

$req = $pdo->prepare('SELECT * FROM transactions WHERE id = :id');
$req->execute(['id'=> $id]);
$transaction = $req->fetch(PDO::FETCH_ASSOC);

$erreurs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST'){

    $amount = trim($_POST['amount'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $type = $_POST['type'] ?? ''; 
    $categories_id = $_POST['categories_id'] ?? ''; 
    $transaction_date = $_POST['transaction_date'] ?? '';
    $user_id =$_SESSION['user_id'];


    if ($amount === '') {
        $erreurs[] = 'amount est obligatoire.';
    }

    if ($description === '') {
        $erreurs[] = 'desciption est obligatoire.';
    }
    if ($transaction_date === '') {
        $erreurs[] = 'La date est obligatoire.';
    }
    if ($type === '') {
        $erreurs[] = 'Le type est obligatoire.';
    }
    if ($categories_id === '') {
        $erreurs[] = 'La categorie est obligatoire.';
    }


    if (!$erreurs) {

        $req = $pdo->prepare("
            SELECT transactions.*, categories.name AS category_name
            FROM transactions
            INNER JOIN categories
            ON transactions.categories_id = categories.id
            WHERE transactions.id = :id
            AND transactions.user_id = :user_id
        ");

        $req->execute([
            ':user' => $_SESSION['user_id']
        ]);
        if ($req->fetch()) {
            $req1 = $pdo->prepare("
                UPDATE transactions 
                SET amount = :amount,
                description = :description,
                type = :type,
                categories_id = :categories_id,
                transaction_date = :transaction_date,
                WHERE id = :id AND user_id = :user_id
            ");

            $req1->execute([
                ':amount' => $amount,
                ':description' => $description,
                ':type' => $type,
                ':categories_id' => $categories_id,
                ':transaction_date' => $transaction_date,
                ':id' => $id,
                'user_id' => $user_id

            ]);
            header('Location: dashboard.php');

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
    <title>Money Tracker | Nouvelle transaction</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen bg-[#FAF6F1] text-[#3B2418]">

    <!-- Navbar -->
    <nav class="bg-[#3B2418] text-white px-6 md:px-12 py-5 flex justify-between items-center shadow-md">

        <h1 class="text-2xl font-bold tracking-wide">
            Money<span class="text-[#D97732]">Tracker</span>
        </h1>

        <div class="flex items-center gap-6 text-sm md:text-base">
            <a href="addTransaction.php"
               class="text-[#D97732] font-semibold border-b-2 border-[#D97732] pb-1">
                Ajouter
            </a>

            <a href="dashboard.php"
               class="text-white/80 hover:text-[#D97732] transition">
                Statistiques
            </a>
        </div>

    </nav>


    <!-- Main Content -->
    <main class=" flex-1 p-8">

        <!-- Page Heading -->
        <div class="mb-8">

            <p class="text-sm font-semibold tracking-[3px] text-[#A65324] uppercase">
                Gestion financière
            </p>

            <h2 class="text-3xl md:text-4xl font-bold mt-3 text-[#3B2418]">
                Nouvelle transaction
            </h2>

            <p class="text-[#8B776A] mt-3">
                Modifier votre transactions
            </p>

        </div>


        <!-- Form Card -->
        <div class="bg-white rounded-2xl shadow-lg shadow-[#3B2418]/5 border border-[#EADFD4] overflow-hidden">

            <!-- Card Header -->
            <div class="bg-[#F2E4D5] px-7 py-5 border-b border-[#EADFD4]">

                <h3 class="text-lg font-bold text-[#5C3825]">
                    Informations de la transaction
                </h3>

                <p class="text-sm text-[#8B776A] mt-1">
                    Tous les champs sont obligatoires.
                </p>

            </div>


            <!-- Form -->
            <form action="addTransaction.php" method="POST"  class="p-7 space-y-6">

                <!-- Amount -->
                <div>
                    <label for="amount" class="block text-sm font-semibold mb-2">
                        Montant <span class="text-[#A65324]">*</span>
                    </label>

                    <div class="relative">
                        <input
                            type="number"
                            value = "<?= htmlspecialchars($transaction['amount']) ?>"
                            id="amount"
                            name="amount"
                            min="0.01"
                            step="0.01"
                            placeholder="Ex : 250.00"
                            required
                            class="w-full border border-[#E4D5C7] rounded-xl px-4 py-3 pr-16 outline-none focus:border-[#A65324] focus:ring-2 focus:ring-[#D97732]/20 transition"
                        >

                        <span class="absolute right-4 top-1/2 -translate-y-1/2 text-[#A65324] font-semibold">
                            DH
                        </span>
                    </div>
                </div>


                <!-- Description -->
                <div>
                    <label for="description" class="block text-sm font-semibold mb-2">
                        Description <span class="text-[#A65324]">*</span>
                    </label>

                    <input
                        type="text"
                         value = "<?= htmlspecialchars($transaction['description']) ?>"
                        id="description"
                        name="description"
                        placeholder="Ex : Courses alimentaires"
                        required
                        class="w-full border border-[#E4D5C7] rounded-xl px-4 py-3 outline-none focus:border-[#A65324] focus:ring-2 focus:ring-[#D97732]/20 transition"
                    >
                </div>


                <!-- Date -->
                <div>
                    <label for="transaction_date" class="block text-sm font-semibold mb-2">
                        Date <span class="text-[#A65324]">*</span>
                    </label>

                    <input
                        type="date"
                         value = "<?= htmlspecialchars($transaction['transaction_date']) ?>"
                        id="transaction_date"
                        name="transaction_date"
                        required
                        class="w-full border border-[#E4D5C7] rounded-xl px-4 py-3 outline-none focus:border-[#A65324] focus:ring-2 focus:ring-[#D97732]/20 transition"
                    >
                </div>


                <!-- Transaction Type -->
                <div>
                    <label class="block text-sm font-semibold mb-3">
                        Type de transaction <span class="text-[#A65324]">*</span>
                    </label>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                        <!-- Income -->
                        <label class="flex items-center gap-3 border border-[#EAD4C0] rounded-xl p-4 cursor-pointer hover:bg-[#FFF8F0] transition">

                            <input
                                type="radio"
                                name="type"
                                value="income"
                                <?= $transaction['type'] === 'income' ? 'checked' : '' ?>

                                required
                                class="accent-[#D97732] w-4 h-4"
                            >

                            <div>
                                <p class="font-semibold text-[#A65324]">
                                    Revenu
                                </p>
                                <p class="text-xs text-[#9B8372] mt-1">
                                    Argent reçu
                                </p>
                            </div>

                        </label>


                        <!-- Expense -->
                        <label class="flex items-center gap-3 border border-[#E6D1C8] rounded-xl p-4 cursor-pointer hover:bg-[#FFF5F1] transition">

                            <input
                                type="radio"
                                name="type"
                                value="expense"
                                <?= $transaction['type'] === 'expense' ? 'checked' : '' ?>

                                class="accent-[#8B3A24] w-4 h-4"
                            >

                            <div>
                                <p class="font-semibold text-[#8B3A24]">
                                    Dépense
                                </p>
                                <p class="text-xs text-[#9B8372] mt-1">
                                    Argent dépensé
                                </p>
                            </div>

                        </label>

                    </div>
                </div>


                <!-- Category -->
                <div>
                    <label for="categories_id" class="block text-sm font-semibold mb-2">
                        Catégorie <span class="text-[#A65324]">*</span>
                    </label>

                    <select
                        id="categories_id"
                        name="categories_id"
                        required
                        class="w-full bg-white border border-[#E4D5C7] rounded-xl px-4 py-3 outline-none focus:border-[#A65324] focus:ring-2 focus:ring-[#D97732]/20 transition"
                    >
                        <option value="" >Choisir une catégorie</option>
                        <option value="1" <?= $transaction['categories_id'] == 1 ? 'selected' : '' ?> >Alimentation</option>
                        <option value="2" <?= $transaction['categories_id'] == 2 ? 'selected' : '' ?> >Transport</option>
                        <option value="3" <?= $transaction['categories_id'] == 3 ? 'selected' : '' ?> >Logement</option>
                        <option value="4" <?= $transaction['categories_id'] == 4 ? 'selected' : '' ?> >Santé</option>
                        <option value="5" <?= $transaction['categories_id'] == 5 ? 'selected' : '' ?> >Salaire</option>
                        <option value="6" <?= $transaction['categories_id'] == 6 ? 'selected' : '' ?> >Loisirs</option>
                        <option value="7" <?= $transaction['categories_id'] == 7 ? 'selected' : '' ?> >Shopping</option>
                        <option value="8" <?= $transaction['categories_id'] == 8 ? 'selected' : '' ?> >Épargne</option>
                        <option value="9" <?= $transaction['categories_id'] == 9 ? 'selected' : '' ?> >Charges mensuelles</option>
                    </select>
                </div>


                <!-- Buttons -->
                <div class="flex flex-col sm:flex-row gap-4 pt-5 border-t border-[#F0E7DF]">

                    <button
                        type="submit"
                        class="flex-1 bg-[#A65324] hover:bg-[#823F1C] text-white font-semibold py-3.5 rounded-xl shadow-md shadow-[#A65324]/20 transition duration-300"
                    >
                        Modifier
                    </button>

                </div>

            </form>

        </div>


        <!-- Footer Note -->
        <p class="text-center text-xs text-[#A18B7B] mt-7">
            Money Tracker · Gérez votre argent intelligemment.
        </p>

    </main>

</body>
</html>