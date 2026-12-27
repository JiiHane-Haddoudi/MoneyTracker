<?php
session_start();

require __DIR__ . '/../config/database.php';
if (!isset($_SESSION['user_id'])) {
    header('Location: connexion.php');
    exit;
}
//requete pour afficher tous les transactions
$req = $pdo->prepare(
    'SELECT transactions.*, categories.name AS name
    FROM transactions
    INNER JOIN categories
    ON transactions.categories_id = categories.id
    WHERE transactions.user_id = :users
    ORDER BY transactions.transaction_date DESC'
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


$req5 = $pdo->prepare('SELECT name FROM categories') ;

$req->execute();

$categories = $req->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>MoneyTracker | Dashboard</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>lucide.createIcons();</script>
</head>

<body class="bg-[#FAF6F1] text-[#3B2418]">





    <nav class="bg-[#3B2418] text-white px-6 md:px-12 py-5 flex justify-between items-center shadow-md">

        <h1 class="text-2xl font-bold tracking-wide">
            Money<span class="text-[#D97732]">Tracker</span>
        </h1>

        <div class="flex items-center gap-6 text-sm md:text-base">
            <a href="addTransaction.php"
               class=" text-white/80 hover:text-[#D97732] transition">
                Ajouter
            </a>

            <a href="dashboard.php"
               class=" text-[#D97732] font-semibold border-b-2 border-[#D97732] pb-1">
                Statistiques
            </a>
        </div>

        <div class="">
            <a href="logout.php"
               class="block text-white/80 hover:text-[#D97732] px-4 py-3">
                Déconnexion
            </a>
        </div>

    </nav>






    <!-- Main Content -->
    <main class=" flex-1 p-8">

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
                            <th class="p-4">Actions</th>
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

                                <!-- Actions -->
                                <td class="p-4">
                                    <div class="flex items-center gap-2">

                                        <!-- Modifier -->
                                        <a href="editTransaction.php?id=<?= (int) $transaction['id'] ?>"
                                        title="Modifier"
                                        class="p-2 rounded-lg text-[#A65324] hover:bg-[#F1E2D5] transition">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" 
                                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                             class="lucide lucide-pencil preview-icon">
                                             <path d="M21.174 6.812a1 1 0 0 0-3.986-3.987L3.842 16.174a2 2 0 0 0-.5.83l-1.321 4.352a.5.5 0 0 0 .623.622l4.353-1.32a2 2 0 0 0 .83-.497z"/>
                                             <path d="m15 5 4 4"/></svg>
                                        </a>

                                        <!-- Supprimer -->
                                        <form action="deleteTransaction.php" method="POST"
                                            onsubmit="return confirm('Voulez-vous vraiment supprimer cette transaction ?');">
                                            <input type="hidden" name="id" value="<?= (int) $transaction['id'] ?>">

                                            <button type="submit" title="Supprimer"
                                                    class="p-2 rounded-lg text-red-700 hover:bg-red-100 transition">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" 
                                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                class="lucide lucide-trash preview-icon"><path d="M10 11v6"/><path d="M14 11v6"/>
                                                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/><path d="M3 6h18"/><path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                                            </button>
                                        </form>

                                    </div>
                                </td>

                            </tr>
                        <?php endforeach; ?>

                        <?php if (empty($transactions)): ?>
                            <tr>
                                <td colspan="6" class="p-8 text-center text-[#8B776A]">
                                    Aucune transaction enregistrée.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>

                </table>
            </div>

            </div>

        </div>

    </main>

</div>

</body>
</html>

