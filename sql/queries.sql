 --toutes les transactions enregistrées.
 SELECT * FROM transactions;
-- uniquement les revenus.
SELECT * FROM transactions WHERE type = 'income';
-- uniquement les dépenses.
SELECT * FROM transactions WHERE type = 'expense';
--les transactions dont le montant dépasse 500 DH.
SELECT * FROM transactions WHERE amount >500;
--les transactions effectuées entre deux dates.
SELECT * FROM transactions WHERE transaction_date BETWEEN '2026-09-01' AND '2026-10-20';
-- les transactions appartenant à une catégorie précise.
SELECT * FROM transactions WHERE transaction_id = 3;
--les transactions dont la description contient un mot précis.
SELECT * FROM transactions WHERE description LIKE '%facture%';
--les transactions triées par date ou par montant.
SELECT * FROM transactions
ORDER BY transaction_date DESC;

SELECT * FROM transactions 
ORDER BY amount ASC;
--les 5 transactions ayant les montants les plus élevés.
SELECT * FROM transactions
ORDER BY amount DESC 
LIMIT 5;
--les 10 dernières transactions enregistrées.
SELECT * FROM transactions 
ORDER BY id DESC 
LIMIT 10;

-------------------------------------------------------------
--le total des revenus.
SELECT SUM(amount) AS total_income
FROM transactions WHERE type = 'income';
-- le total des dépenses.
SELECT SUM(amount) AS total_expense
FROM transactions WHERE type = 'expense';
--le solde actuel (revenus - dépenses).
SELECT SUM(CASE WHEN type ='income' THEN amount ELSE 0 END) - SUM(CASE WHEN type ='expense' THEN amount ELSE 0 END) AS solde_actuel
FROM transactions ;

--le nombre total de transactions.
SELECT COUNT(*) from transactions;
-- le montant moyen des dépenses.
SELECT AVG(CASE WHEN type ='expense' THEN amount ELSE 0 END) FROM transactions;
--la dépense la plus élevée.
SELECT MAX(CASE WHEN type ='expense' THEN amount ELSE NULL END) FROM transactions;
--la dépense la moins élevée.
SELECT MIN(CASE WHEN type ='expense' THEN amount ELSE NULL END) FROM transactions;
--le montant total des dépenses effectuées pendant un mois précis.
SELECT SUM(CASE WHEN type = 'expense' THEN amount ELSE 0 END) FROM transactions
WHERE transaction_date BETWEEN '2026-09-01' AND '2026-09-30';
 --le montant total des revenus effectués pendant un mois précis.
SELECT SUM(CASE WHEN type = 'income' THEN amount ELSE 0 END) FROM transactions
WHERE transaction_date BETWEEN '2026-08-01' AND '2026-08-31';

SELECT * FROM transactions, categories;