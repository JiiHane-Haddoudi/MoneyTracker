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
