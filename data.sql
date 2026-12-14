USE money_tracker;

SHOW TABLES;

INSERT INTO categories(name, description) 
VALUES
('Alimentation', 'Achats de nourriture et boissons'),
('Transport', 'Bus, taxi et carburant'),
('Logement', 'Loyer et factures'),
('Santé', 'Médecin et médicaments'),
('Salaire', 'Revenus du travail'),
('Loisirs', 'Sorties et divertissements'),
('Shopping', 'Achats de vêtements et accessoires'),
('Épargne', 'Argent mis de côté chaque mois'),
('Charges mensuelles', 'Dépenses récurrentes chaque mois')
;

SELECT * FROM transactions;

INSERT INTO transactions (amount, description, type, transaction_date, transaction_id )
VALUES
(6500, 'Salaire mensuel', 'income', '2026-08-01', (SELECT id FROM categories WHERE name = 'Salaire')),

(2500, 'Loyer appartement', 'expense', '2026-08-02', (SELECT id FROM categories WHERE name = 'Logement')),

(450, 'Courses alimentaires', 'expense', '2026-08-05',
 (SELECT id FROM categories WHERE name = 'Alimentation')),

(180, 'Transport et taxi', 'expense', '2026-08-08',
 (SELECT id FROM categories WHERE name = 'Transport')),

(120, 'Consultation médicale', 'expense', '2026-08-12',
 (SELECT id FROM categories WHERE name = 'Santé')),

(200, 'Sortie entre amis', 'expense', '2026-08-15',
 (SELECT id FROM categories WHERE name = 'Loisirs')),

(300, 'Facture internet', 'expense', '2026-08-20',
 (SELECT id FROM categories WHERE name = 'Charges mensuelles')),

(380, 'Achats alimentaires', 'expense', '2026-08-25',
 (SELECT id FROM categories WHERE name = 'Alimentation')),

(6500, 'Salaire mensuel', 'income', '2026-09-01',
 (SELECT id FROM categories WHERE name = 'Salaire')),

(2500, 'Loyer appartement', 'expense', '2026-09-02',
 (SELECT id FROM categories WHERE name = 'Logement')),

(520, 'Courses du mois', 'expense', '2026-09-05',
 (SELECT id FROM categories WHERE name = 'Alimentation')),

(160, 'Abonnement transport', 'expense', '2026-09-08',
 (SELECT id FROM categories WHERE name = 'Transport')),

(350, 'Factures mensuelles', 'expense', '2026-09-10',
 (SELECT id FROM categories WHERE name = 'Charges mensuelles')),

(500, 'Épargne mensuelle', 'expense', '2026-09-15',
 (SELECT id FROM categories WHERE name = 'Épargne')),

(90, 'Médicaments', 'expense', '2026-09-18',
 (SELECT id FROM categories WHERE name = 'Santé')),

(150, 'Cinéma', 'expense', '2026-09-22',
 (SELECT id FROM categories WHERE name = 'Loisirs')),

(7000, 'Salaire mensuel', 'income', '2026-10-01',
 (SELECT id FROM categories WHERE name = 'Salaire')),

(2500, 'Loyer appartement', 'expense', '2026-10-02',
 (SELECT id FROM categories WHERE name = 'Logement')),

(480, 'Courses alimentaires', 'expense', '2026-10-06',
 (SELECT id FROM categories WHERE name = 'Alimentation')),

(200, 'Transport quotidien', 'expense', '2026-10-09',
 (SELECT id FROM categories WHERE name = 'Transport')),

(400, 'Eau et électricité', 'expense', '2026-10-12',
 (SELECT id FROM categories WHERE name = 'Charges mensuelles')),

(600, 'Épargne mensuelle', 'expense', '2026-10-15',
 (SELECT id FROM categories WHERE name = 'Épargne')),

(1200, 'Travail freelance', 'income', '2026-10-20',
 (SELECT id FROM categories WHERE name = 'Salaire')),

(6500, 'Salaire mensuel', 'income', '2026-11-01',
 (SELECT id FROM categories WHERE name = 'Salaire')),

(2500, 'Loyer appartement', 'expense', '2026-11-02',
 (SELECT id FROM categories WHERE name = 'Logement')),

(550, 'Courses alimentaires', 'expense', '2026-11-06',
 (SELECT id FROM categories WHERE name = 'Alimentation')),

(180, 'Transport et taxi', 'expense', '2026-11-09',
 (SELECT id FROM categories WHERE name = 'Transport')),

(250, 'Consultation médicale', 'expense', '2026-11-12',
 (SELECT id FROM categories WHERE name = 'Santé')),

(220, 'Restaurant et sortie', 'expense', '2026-11-18',
 (SELECT id FROM categories WHERE name = 'Loisirs')),

(500, 'Épargne mensuelle', 'expense', '2026-11-25',
 (SELECT id FROM categories WHERE name = 'Épargne'));

SELECT * FROM transactions ;

SELECT COUNT(*) FROM transactions;