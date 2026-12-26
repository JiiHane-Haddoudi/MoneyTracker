-- Active: 1797112987860@@127.0.0.1@3308@money_tracker
SHOW DATABASES ;
USE money_tracker;

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL UNIQUE ,
    description VARCHAR(150) 
);

CREATE TABLE transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    amount DECIMAL(3,1) NOT NULL CHECK(amount>0),
    description VARCHAR(150) NOT NULL,
    type ENUM('income', 'expense') NOT NULL,
    transaction_id INT NOT NULL,
    FOREIGN KEY(transaction_id) REFERENCES categories(id) 
);

ALTER TABLE transactions
RENAME COLUMN transaction_id TO categories_id;

AlTER table transactions 
ADD transaction_date DATE NOT NULL;

SELECT * FROM transactions;

ALTER TABLE transactions
MODIFY amount DECIMAL;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
ALTER TABLE transactions
ADD user_id INT NOT NULL;
ALTER TABLE transactions
ADD CONSTRAINT f_tr_user FOREIGN KEY (user_id) REFERENCES users(id);

UPDATE transactions
SET user_id = 1;
