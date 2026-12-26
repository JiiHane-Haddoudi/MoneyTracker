<?php
session_start();

require __DIR__ . '/../config/database.php';
if (!isset($_SESSION['user_id'])) {
    header('Location: connexion.php');
    exit;
}
//requete pour afficher tous les transactions
$req = $pdo->prepare(
    'SELECT *
    FROM transactions, categories
    WHERE user_id = :users
    ORDER BY transaction_date DESC'
);

$req->execute([
    ':users' => $_SESSION['user_id']
]);

$transactions = $req->fetchAll(PDO::FETCH_ASSOC);


//requete pour afficher le total des incomes  
$req2 = $pdo->prepare(
    "SELECT SUM(amount) FROM transactions WHERE type = 'income' AND user_id = :user "
);

$req2->execute([
    ':user' => $_SESSION['user_id']
]);

$income = $req2 -> fetchColumn();

//requete pour afficher le total des expenses
$req3 = $pdo-> prepare(
    "SELECT SUM(amount) FROM transactions WHERE type = 'expense' AND user_id = :user"
);

$req3 -> execute([
    ':user' => $_SESSION['user_id']
]);

$expenses = $req3 -> fetchColumn();

//requete pour afficher le solde disponible

$req4 = $pdo -> prepare(
    "SELECT SUM(CASE WHEN type ='income' THEN amount ELSE 0 END) - SUM(CASE WHEN type ='expense' THEN amount ELSE 0 END) AS solde_actuel
FROM transactions WHERE user_id = :user "
);

$req4 -> execute([':user' => $_SESSION['user_id']]);

$total_solde = $req4 -> fetchColumn();



?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>MoneyTracker | Dashboard</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#FAF6F1] text-[#3B2418]">

<div class="min-h-screen flex">

    <!-- Sidebar -->
    <aside class="w-64 bg-[#3B2418] text-white fixed inset-y-0 left-0 p-6">

        <h1 class="text-2xl font-bold mb-12">
            Money<span class="text-[#D97732]">Tracker</span>
        </h1>

        <p class="text-xs uppercase tracking-widest text-[#A18B7B] mb-4">
            Menu principal
        </p>

        <nav class="space-y-3">

            <a href="dashboard.php"
               class="block bg-[#A65324] text-white rounded-xl px-4 py-3 font-semibold">
                Dashboard
            </a>

            <a href="categories.php"
               class="block text-white/80 hover:bg-white/10 rounded-xl px-4 py-3 transition">
                Paramètres / Catégories
            </a>

        </nav>

        <div class="absolute bottom-6 left-6 right-6">
            <a href="logout.php"
               class="block text-white/80 hover:text-[#D97732] px-4 py-3">
                Déconnexion
            </a>
        </div>

    </aside>


    <!-- Main Content -->
    <main class="ml-64 flex-1 p-8">

        <!-- Header -->
        <div class="mb-8">

            <p class="text-sm uppercase tracking-[3px] text-[#A65324] font-semibold">
                Gestion financière
            </p>

            <h2 class="text-3xl font-bold mt-2">
                Tableau de bord
            </h2>

            <p class="text-[#8B776A] mt-2">
                Suivez vos revenus et vos dépenses.
            </p>

        </div>


        <?php if (isset($_GET['success'])): ?>
            <div class="bg-green-100 text-green-800 p-4 rounded-xl mb-6">
                Transaction ajoutée avec succès !
            </div>
        <?php endif; ?>


        <!-- Statistics -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-8">

            <div class="bg-white p-6 rounded-2xl border border-[#EADFD4] shadow-sm">
                <p class="text-[#8B776A] text-sm">Total des revenus</p>
                <h3 class="text-3xl font-bold text-[#A65324] mt-3">
                    <?= number_format((float)$income, 2) ?> DH
                </h3>
            </div>

            <div class="bg-white p-6 rounded-2xl border border-[#EADFD4] shadow-sm">
                <p class="text-[#8B776A] text-sm">Total des dépenses</p>
                <h3 class="text-3xl font-bold text-[#8B3A24] mt-3">
                    <?= number_format((float)$expenses, 2) ?> DH
                </h3>
            </div>

            <div class="bg-white p-6 rounded-2xl border border-[#EADFD4] shadow-sm">
                <p class="text-[#8B776A] text-sm">Solde disponible</p>
                <h3 class="text-3xl font-bold text-[#3B2418] mt-3">
                    <?= number_format((float)$total_solde, 2) ?> DH
                </h3>
            </div>

        </div>


        <!-- Add Transaction -->
        <div class="bg-white rounded-2xl border border-[#EADFD4] shadow-sm mb-8 overflow-hidden">

            <div class="bg-[#F2E4D5] px-6 py-5">
                <h3 class="font-bold text-lg">Ajouter une transaction</h3>
                <p class="text-sm text-[#8B776A]">
                    Enregistrez un nouveau revenu ou une dépense.
                </p>
            </div>

            <form method="POST" class="p-6 grid grid-cols-1 md:grid-cols-2 gap-5">

                <div>
                    <label class="block text-sm font-semibold mb-2">
                        Montant (DH)
                    </label>

                    <input type="number"
                           name="amount"
                           min="0.01"
                           step="0.01"
                           required
                           placeholder="Ex : 250.00"
                           class="w-full border border-[#E4D5C7] rounded-xl px-4 py-3 outline-none focus:border-[#A65324]">
                </div>

                <div>
                    <label class="block text-sm font-semibold mb-2">
                        Description
                    </label>

                    <input type="text"
                           name="description"
                           maxlength="150"
                           required
                           placeholder="Ex : Courses alimentaires"
                           class="w-full border border-[#E4D5C7] rounded-xl px-4 py-3 outline-none focus:border-[#A65324]">
                </div>

                <div>
                    <label class="block text-sm font-semibold mb-2">
                        Date
                    </label>

                    <input type="date"
                           name="date"
                           value="<?= date('Y-m-d') ?>"
                           required
                           class="w-full border border-[#E4D5C7] rounded-xl px-4 py-3 outline-none focus:border-[#A65324]">
                </div>

                <div>
                    <label class="block text-sm font-semibold mb-2">
                        Type
                    </label>

                    <select name="type" required
                            class="w-full border border-[#E4D5C7] rounded-xl px-4 py-3 bg-white outline-none focus:border-[#A65324]">

                        <option value="">Choisir le type</option>
                        <option value="income">Revenu</option>
                        <option value="expense">Dépense</option>

                    </select>
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold mb-2">
                        Catégorie
                    </label>

                    <select name="category_id" required
                            class="w-full border border-[#E4D5C7] rounded-xl px-4 py-3 bg-white outline-none focus:border-[#A65324]">

                        <option value="">Choisir une catégorie</option>

                        <?php foreach ($categories as $category): ?>
                            <option value="<?= $category['id'] ?>">
                                <?= htmlspecialchars($category['name']) ?>
                            </option>
                        <?php endforeach; ?>

                    </select>
                </div>

                <div class="md:col-span-2">
                    <button type="submit"
                            name="add_transaction"
                            class="bg-[#A65324] hover:bg-[#823F1C] text-white font-semibold px-8 py-3 rounded-xl transition">
                        + Ajouter la transaction
                    </button>
                </div>

            </form>

        </div>


        <!-- Transactions Table -->
        <div class="bg-white rounded-2xl border border-[#EADFD4] shadow-sm overflow-hidden">

            <div class="bg-[#F2E4D5] px-6 py-5">
                <h3 class="text-lg font-bold">Historique des transactions</h3>
                <p class="text-sm text-[#8B776A]">
                    Retrouvez toutes vos opérations financières.
                </p>
            </div>

            <div class="overflow-x-auto">

                <table class="w-full text-left">

                    <thead class="bg-[#FAF6F1] text-[#8B776A] text-sm">
                        <tr>
                            <th class="p-4">Date</th>
                            <th class="p-4">Description</th>
                            <th class="p-4">Catégorie</th>
                            <th class="p-4">Type</th>
                            <th class="p-4">Montant</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($transactions as $transaction): ?>

                            <tr class="border-t border-[#F0E7DF] hover:bg-[#FFF9F3]">

                                <td class="p-4 text-sm">
                                    <?= htmlspecialchars($transaction['transaction_date']) ?>
                                </td>

                                <td class="p-4 font-semibold">
                                    <?= htmlspecialchars($transaction['description']) ?>
                                </td>

                                <td class="p-4">
                                    <?= htmlspecialchars($transaction['name']) ?>
                                </td>

                                <td class="p-4">
                                    <?php if ($transaction['type'] === 'income'): ?>
                                        <span class="text-green-700 bg-green-100 px-3 py-1 rounded-full text-xs font-semibold">
                                            Revenu
                                        </span>
                                    <?php else: ?>
                                        <span class="text-red-700 bg-red-100 px-3 py-1 rounded-full text-xs font-semibold">
                                            Dépense
                                        </span>
                                    <?php endif; ?>
                                </td>

                                <td class="p-4 font-bold <?= $transaction['type'] === 'income' ? 'text-green-700' : 'text-red-700' ?>">
                                    <?= $transaction['type'] === 'income' ? '+' : '-' ?>
                                    <?= number_format($transaction['amount'], 2) ?> DH
                                </td>

                            </tr>

                        <?php endforeach; ?>

                        <?php if (empty($transactions)): ?>
                            <tr>
                                <td colspan="5" class="p-8 text-center text-[#8B776A]">
                                    Aucune transaction enregistrée.
                                </td>
                            </tr>
                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </main>

</div>

</body>
</html>

