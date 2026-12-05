CREATE DATABASE IF NOT EXISTS boutique_demo CHARACTER SET utf8mb4;
USE boutique_demo;
CREATE TABLE IF NOT EXISTS produits(id INT PRIMARY KEY, nom VARCHAR(100) NOT NULL, description VARCHAR(200) NOT NULL, prix DECIMAL(8,2) NOT NULL);
CREATE TABLE IF NOT EXISTS utilisateurs(id INT AUTO_INCREMENT PRIMARY KEY, email VARCHAR(150) NOT NULL UNIQUE, password_hash VARCHAR(255) NOT NULL);
INSERT IGNORE INTO produits VALUES (1,'Clavier compact','Clavier USB pour le bureau',29.90),(2,'Souris sans fil','Souris ergonomique',19.90),(3,'Casque audio','Casque filaire',39.90),(4,'Support ordinateur','Support réglable',24.90);
