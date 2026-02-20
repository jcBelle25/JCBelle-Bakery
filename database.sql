-- JCBelle Bakery Database Schema
-- Run this in phpMyAdmin or MySQL

CREATE DATABASE IF NOT EXISTS jcbelle_bakery;
USE jcbelle_bakery;

-- Users Table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Products Table
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    quantity INT NOT NULL,
    picture VARCHAR(500) NOT NULL,
    description TEXT NOT NULL,
    archived TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert Sample Data
INSERT INTO products (name, price, quantity, picture, description, archived) VALUES
('Chocolate Cake', 25.99, 15, 'https://images.unsplash.com/photo-1578985545062-69928b1d9587?w=400', 'Rich and moist chocolate cake with chocolate frosting', 0),
('Croissant', 3.50, 50, 'https://images.unsplash.com/photo-1555507036-ab1f4038808a?w=400', 'Buttery, flaky French pastry perfect for breakfast', 0),
('Red Velvet Cupcake', 4.99, 30, 'https://images.unsplash.com/photo-1614707267537-b85aaf00c4b7?w=400', 'Classic red velvet cupcake with cream cheese frosting', 0),
('Strawberry Cake', 28.99, 10, 'https://images.unsplash.com/photo-1565958011703-44f9829ba187?w=400', 'Fresh strawberry cake with whipped cream', 0);
