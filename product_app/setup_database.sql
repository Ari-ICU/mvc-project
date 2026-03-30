CREATE DATABASE IF NOT EXISTS project_mvc;
USE project_mvc;

-- Create products table
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    qty INT NOT NULL DEFAULT 0,
    img VARCHAR(255) NULL   
);

-- Insert some sample data (optional)
INSERT INTO products (name, price, qty, img) VALUES 
('Laptop', 999.99, 10, 'laptop.jpg'),
('Mouse', 25.50, 50, 'mouse.jpg'),
('Keyboard', 75.00, 30, 'keyboard.jpg');



