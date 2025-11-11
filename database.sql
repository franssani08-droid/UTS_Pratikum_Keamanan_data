-- Buat database
CREATE DATABASE IF NOT EXISTS testdb;
USE testdb;

-- Buat tabel users untuk login
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL
);

-- Tambah data contoh user
INSERT INTO users (username, password) VALUES
('user1', 'pass1'),
('admin', 'admin123'),
('tester', 'testpass'); 
