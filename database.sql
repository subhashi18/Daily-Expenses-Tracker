CREATE DATABASE IF NOT EXISTS expense_tracker_db;
USE expense_tracker_db;

CREATE TABLE IF NOT EXISTS expenses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    category VARCHAR(50) NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    expense_date DATE NOT NULL
);

INSERT INTO expenses (title, category, amount, expense_date) VALUES
('Lunch at Canteen', 'Food', 350.00, '2026-12-28'),
('Bus Fare', 'Transport', 120.00, '2026-12-29');
