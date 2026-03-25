-- ============================================
--  Base de données : GlamourShop (Make-up)
-- ============================================

CREATE DATABASE IF NOT EXISTS glamourshop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE glamourshop;

-- Table des catégories
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    description TEXT,
    image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table des produits
CREATE TABLE produits (
    id INT AUTO_INCREMENT PRIMARY KEY,
    categorie_id INT NOT NULL,
    nom VARCHAR(200) NOT NULL,
    description TEXT,
    prix DECIMAL(10,2) NOT NULL,
    stock INT DEFAULT 0,
    image VARCHAR(255),
    marque VARCHAR(100),
    couleur VARCHAR(100),
    actif TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (categorie_id) REFERENCES categories(id) ON DELETE CASCADE
);

-- Table des utilisateurs (clients)
CREATE TABLE utilisateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    mot_de_passe VARCHAR(255) NOT NULL,
    telephone VARCHAR(20),
    adresse TEXT,
    ville VARCHAR(100),
    code_postal VARCHAR(10),
    role ENUM('client','admin') DEFAULT 'client',
    actif TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table des commandes
CREATE TABLE commandes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    utilisateur_id INT NOT NULL,
    total DECIMAL(10,2) NOT NULL,
    statut ENUM('en attente','confirmée','expédiée','livrée','annulée') DEFAULT 'en attente',
    adresse_livraison TEXT,
    note TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id) ON DELETE CASCADE
);

-- Table des détails de commande
CREATE TABLE commande_details (
    id INT AUTO_INCREMENT PRIMARY KEY,
    commande_id INT NOT NULL,
    produit_id INT NOT NULL,
    quantite INT NOT NULL,
    prix_unitaire DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (commande_id) REFERENCES commandes(id) ON DELETE CASCADE,
    FOREIGN KEY (produit_id) REFERENCES produits(id) ON DELETE CASCADE
);

-- Table des avis
CREATE TABLE avis (
    id INT AUTO_INCREMENT PRIMARY KEY,
    produit_id INT NOT NULL,
    utilisateur_id INT NOT NULL,
    note INT CHECK (note BETWEEN 1 AND 5),
    commentaire TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (produit_id) REFERENCES produits(id) ON DELETE CASCADE,
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id) ON DELETE CASCADE
);

-- ============================================
-- Données de démonstration
-- ============================================

-- Catégories
INSERT INTO categories (nom, description, image) VALUES
('Lèvres', 'Rouges à lèvres, gloss, contours et soins lèvres', 'lipstick.jpg'),
('Yeux', 'Mascaras, eye-liners, fards à paupières et khôl', 'eyes.jpg'),
('Teint', 'Fonds de teint, BB crèmes, blush et highlighter', 'foundation.jpg'),
('Soins', 'Sérums, crèmes hydratantes, masques visage', 'skincare.jpg'),
('Ongles', 'Vernis à ongles, top coat, base et nail art', 'nails.jpg');

-- Produits
INSERT INTO produits (categorie_id, nom, description, prix, stock, image, marque, couleur) VALUES
(1, 'Rouge à Lèvres Velours Rouge Passion', 'Longue tenue 24h, texture velours mat, formule hydratante à l\'huile de rose', 28.90, 50, 'rouge_passion.jpg', 'GlamourLux', 'Rouge'),
(1, 'Gloss Repulpant Rose Nude', 'Effet repulpant immédiat, brillance miroir, parfum vanille', 19.90, 75, 'gloss_rose.jpg', 'GlamourLux', 'Rose nude'),
(1, 'Rouge à Lèvres Corail Sunset', 'Couleur éclatante, formule légère et confortable', 24.50, 40, 'corail_sunset.jpg', 'BeautyPro', 'Corail'),
(2, 'Mascara Volume Extrême Noir', 'Formule épaississante, brosse courbe, résistant à l\'eau', 22.00, 60, 'mascara_noir.jpg', 'GlamourLux', 'Noir'),
(2, 'Palette Fards Smoky Eyes', '12 teintes fumées et irisées, longue tenue, pigments intenses', 45.00, 30, 'smoky_palette.jpg', 'ArtDeco', 'Multicolore'),
(2, 'Eyeliner Précision Noir', 'Trait ultra-précis, séchage rapide, longue tenue 48h', 18.50, 55, 'eyeliner_noir.jpg', 'BeautyPro', 'Noir'),
(3, 'Fond de Teint Satiné Beige Naturel', 'Couvrance modulable, fini satiné, SPF 15', 38.00, 45, 'fond_teint.jpg', 'GlamourLux', 'Beige naturel'),
(3, 'Blush Bonne Mine Pêche', 'Texture fondante, couleur naturelle, longue tenue', 25.00, 35, 'blush_peche.jpg', 'ArtDeco', 'Pêche'),
(3, 'Highlighter Poudre Dorée', 'Éclat intense, texture légère, dôme pearlescent', 32.00, 28, 'highlighter_or.jpg', 'GlamourLux', 'Doré'),
(4, 'Sérum Acide Hyaluronique', 'Hydratation profonde, anti-âge, texture légère non grasse', 55.00, 20, 'serum.jpg', 'PureSkin', 'Transparent'),
(4, 'Crème Hydratante Rose 24h', 'Nourrissante, apaisante, parfum rose naturel', 42.00, 25, 'creme_rose.jpg', 'PureSkin', 'Blanc rosé'),
(5, 'Vernis Rouge Classique', 'Formule longue tenue, brillance intense, sans toluène', 12.50, 80, 'vernis_rouge.jpg', 'NailArt', 'Rouge'),
(5, 'Vernis Nude Sophistiqué', 'Finition naturelle élégante, formule végane', 12.50, 70, 'vernis_nude.jpg', 'NailArt', 'Nude');

-- Administrateur (mot de passe : admin123)
INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, role) VALUES
('Admin', 'GlamourShop', 'admin@glamourshop.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Client test (mot de passe : client123)
INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, telephone, adresse, ville, code_postal, role) VALUES
('Dupont', 'Sophie', 'sophie@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '06 12 34 56 78', '15 Rue de la Beauté', 'Paris', '75001', 'client');