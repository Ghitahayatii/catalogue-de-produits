-- Création de la base de données
CREATE DATABASE IF NOT EXISTS magasin_electronique
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE magasin_electronique;

-- Table des catégories de produits
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    description TEXT
);

-- Table des fabricants
CREATE TABLE IF NOT EXISTS fabricants (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    pays VARCHAR(100),
    site_web VARCHAR(255)
);

-- Table des produits
CREATE TABLE IF NOT EXISTS produits (
    id INT AUTO_INCREMENT PRIMARY KEY,
    reference VARCHAR(50) NOT NULL,
    nom VARCHAR(255) NOT NULL,
    description TEXT,
    prix_ht DECIMAL(10, 2) NOT NULL,
    tva DECIMAL(5, 2) DEFAULT 20.00,
    id_categorie INT,
    image VARCHAR(255),
    en_stock BOOLEAN DEFAULT TRUE,
    quantite_stock INT DEFAULT 0,
    date_ajout DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_categorie) REFERENCES categories(id)
);

-- Table de liaison produit <-> fabricant
CREATE TABLE IF NOT EXISTS produit_fabricant (
    id_produit INT,
    id_fabricant INT,
    PRIMARY KEY (id_produit, id_fabricant),
    FOREIGN KEY (id_produit) REFERENCES produits(id) ON DELETE CASCADE,
    FOREIGN KEY (id_fabricant) REFERENCES fabricants(id) ON DELETE CASCADE
);

-- Table des caractéristiques techniques
CREATE TABLE IF NOT EXISTS caracteristiques (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_produit INT,
    nom VARCHAR(100) NOT NULL,
    valeur VARCHAR(255) NOT NULL,
    FOREIGN KEY (id_produit) REFERENCES produits(id) ON DELETE CASCADE
);

-- Table des clients
CREATE TABLE IF NOT EXISTS clients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    telephone VARCHAR(20),
    adresse TEXT,
    date_inscription DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Table des commandes
CREATE TABLE IF NOT EXISTS commandes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_client INT,
    date_commande DATETIME DEFAULT CURRENT_TIMESTAMP,
    statut ENUM('en attente', 'confirmée', 'expédiée', 'livrée', 'annulée') DEFAULT 'en attente',
    montant_total DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (id_client) REFERENCES clients(id) ON DELETE SET NULL
);

-- Table des lignes de commande
CREATE TABLE IF NOT EXISTS ligne_commande (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_commande INT,
    id_produit INT,
    quantite INT NOT NULL,
    prix_unitaire DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (id_commande) REFERENCES commandes(id) ON DELETE CASCADE,
    FOREIGN KEY (id_produit) REFERENCES produits(id) ON DELETE SET NULL
);

-- Exemples d'insertion de catégories
INSERT INTO categories (nom, description) VALUES 
('Smartphones', 'Téléphones intelligents de différentes marques et modèles'),
('Ordinateurs portables', 'Ordinateurs portables pour tous les besoins'),
('Tablettes', 'Tablettes tactiles de différentes tailles'),
('Accessoires', 'Accessoires pour appareils électroniques'),
('Écrans', 'Moniteurs et écrans de différentes résolutions');

-- Exemples d'insertion de fabricants
INSERT INTO fabricants (nom, pays, site_web) VALUES 
('Samsung', 'Corée du Sud', 'https://www.samsung.com'),
('Apple', 'États-Unis', 'https://www.apple.com'),
('Xiaomi', 'Chine', 'https://www.mi.com'),
('Dell', 'États-Unis', 'https://www.dell.com'),
('Asus', 'Taïwan', 'https://www.asus.com');

-- Exemples d'insertion de produits
INSERT INTO produits (reference, nom, description, prix_ht, id_categorie, image, en_stock, quantite_stock) VALUES 
('SM-G990F', 'Samsung Galaxy S21 FE', 'Smartphone Android avec écran 6.4" AMOLED, processeur Exynos 2100', 599.99, 1, 'images/uploads/galaxy-s21-fe.jpg', TRUE, 25),
('IP-13PM', 'iPhone 13 Pro Max', 'Smartphone Apple avec écran 6.7" Super Retina XDR, puce A15 Bionic', 1099.99, 1, 'images/uploads/iphone-13-pro-max.jpg', TRUE, 15),
('MI-11T', 'Xiaomi 11T Pro', 'Smartphone avec écran 6.67" AMOLED, processeur Snapdragon 888', 499.99, 1, 'images/uploads/xiaomi-11t-pro.jpg', TRUE, 30),
('XPS-15', 'Dell XPS 15', 'Ordinateur portable 15" avec processeur Intel Core i7, 16 GB RAM, 512 GB SSD', 1499.99, 2, 'images/uploads/dell-xps-15.jpg', TRUE, 10),
('MB-PRO', 'MacBook Pro 14', 'Ordinateur portable Apple avec puce M1 Pro, 16 GB RAM, 512 GB SSD', 1999.99, 2, 'images/uploads/macbook-pro-14.jpg', TRUE, 8);

-- Exemples de liaisons produit/fabricant
INSERT INTO produit_fabricant (id_produit, id_fabricant) VALUES 
(1, 1), -- Galaxy S21 FE / Samsung
(2, 2), -- iPhone 13 Pro Max / Apple
(3, 3), -- Xiaomi 11T Pro / Xiaomi
(4, 4), -- Dell XPS 15 / Dell
(5, 2); -- MacBook Pro / Apple

-- Exemples d'insertion de caractéristiques techniques
INSERT INTO caracteristiques (id_produit, nom, valeur) VALUES 
(1, 'Écran', '6.4" AMOLED 120Hz'),
(1, 'Processeur', 'Exynos 2100'),
(1, 'RAM', '6 GB'),
(1, 'Stockage', '128 GB'),
(2, 'Écran', '6.7" Super Retina XDR'),
(2, 'Processeur', 'A15 Bionic'),
(2, 'RAM', '6 GB'),
(2, 'Stockage', '256 GB'),
(3, 'Écran', '6.67" AMOLED 120Hz'),
(3, 'Processeur', 'Snapdragon 888'),
(3, 'RAM', '8 GB'),
(3, 'Stockage', '128 GB'),
(4, 'Écran', '15.6" 4K OLED'),
(4, 'Processeur', 'Intel Core i7-11800H'),
(4, 'RAM', '16 GB'),
(4, 'Stockage', '512 GB SSD'),
(5, 'Écran', '14" Liquid Retina XDR'),
(5, 'Processeur', 'Apple M1 Pro'),
(5, 'RAM', '16 GB'),
(5, 'Stockage', '512 GB SSD');

-- Exemples d'insertion de clients
INSERT INTO clients (nom, prenom, email, telephone, adresse) VALUES 
('Dubois', 'Jean', 'jean.dubois@email.com', '0123456789', '15 rue des Lilas, 75001 Paris'),
('Martin', 'Sophie', 'sophie.martin@email.com', '0234567890', '27 avenue Victor Hugo, 69002 Lyon'),
('Bernard', 'Thomas', 'thomas.bernard@email.com', '0345678901', '8 boulevard Gambetta, 33000 Bordeaux');

-- Exemples d'insertion de commandes
INSERT INTO commandes (id_client, statut, montant_total) VALUES 
(1, 'confirmée', 599.99),
(2, 'expédiée', 3499.98),
(3, 'livrée', 499.99);

-- Exemples d'insertion de lignes de commande
INSERT INTO ligne_commande (id_commande, id_produit, quantite, prix_unitaire) VALUES 
(1, 1, 1, 599.99),
(2, 2, 1, 1099.99),
(2, 4, 1, 1499.99),
(2, 5, 0.5, 1999.99),
(3, 3, 1, 499.99);