-- Create Database
CREATE DATABASE IF NOT EXISTS inventory_db;
USE inventory_db;

-- Create Table Users
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

-- Create Table Produk
CREATE TABLE IF NOT EXISTS produk (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    kategori VARCHAR(50) NOT NULL,
    jenis VARCHAR(50) NOT NULL,
    kuantitas INT NOT NULL,
    harga DECIMAL(10,2) NOT NULL,
    foto VARCHAR(255) DEFAULT NULL
);

-- Insert Sample User (password plain text as requested for login logic)
INSERT INTO users (username, password) VALUES ('admin', 'admin123');

-- Insert Sample Products
INSERT INTO produk (nama, kategori, jenis, kuantitas, harga) VALUES 
('Laptop ASUS ROG', 'Elektronik', 'Laptop', 10, 15000000.00),
('Samsung Galaxy S21', 'Elektronik', 'Smartphone', 25, 12000000.00),
('Meja Kerja Minimalis', 'Furniture', 'Meja', 5, 750000.00);
