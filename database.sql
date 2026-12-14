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

AlTER table transactions 
ADD transaction_date DATE NOT NULL;

SELECT * FROM transactions;

ALTER TABLE transactions
MODIFY amount DECIMAL;
