CREATE DATABASE IF NOT EXISTS aurum_bijoux CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE aurum_bijoux;

DROP TABLE IF EXISTS ligne_commande;
DROP TABLE IF EXISTS commande;
DROP TABLE IF EXISTS produit;
DROP TABLE IF EXISTS categorie;
DROP TABLE IF EXISTS utilisateur;

CREATE TABLE categorie (
    code INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    description TEXT
) ENGINE=InnoDB;

CREATE TABLE produit (
    reference VARCHAR(30) PRIMARY KEY,
    designation VARCHAR(150) NOT NULL,
    description TEXT,
    prix DECIMAL(10,3) NOT NULL,
    qte_stock INT NOT NULL DEFAULT 0,
    photo VARCHAR(255) DEFAULT 'default.jpg',
    disponible TINYINT(1) NOT NULL DEFAULT 1,
    en_promotion TINYINT(1) NOT NULL DEFAULT 0,
    prix_promo DECIMAL(10,3) NULL,
    carat VARCHAR(20) DEFAULT '18K',
    poids_grammes DECIMAL(6,2) DEFAULT 4.50,
    code_categorie INT NOT NULL,
    FOREIGN KEY (code_categorie) REFERENCES categorie(code) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE utilisateur (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,
    telephone VARCHAR(30),
    adresse TEXT,
    role ENUM('client', 'admin') DEFAULT 'client'
) ENGINE=InnoDB;

CREATE TABLE commande (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_client INT NOT NULL,
    date_commande DATETIME DEFAULT CURRENT_TIMESTAMP,
    total DECIMAL(10,3) NOT NULL,
    statut ENUM('en_attente', 'validee', 'livree', 'annulee') DEFAULT 'en_attente',
    date_livraison DATE NULL,
    FOREIGN KEY (id_client) REFERENCES utilisateur(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE ligne_commande (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_commande INT NOT NULL,
    ref_produit VARCHAR(30) NOT NULL,
    quantite INT NOT NULL,
    prix_unitaire DECIMAL(10,3) NOT NULL,
    FOREIGN KEY (id_commande) REFERENCES commande(id) ON DELETE CASCADE,
    FOREIGN KEY (ref_produit) REFERENCES produit(reference) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Catégories de bijoux
INSERT INTO categorie (code, nom, description) VALUES
(1, 'Colliers', 'Colliers, ras-du-cou et pendentifs façonnés en or massif 18 carats.'),
(2, 'Boucles d''oreilles', 'Créoles sculptées, puces délicates et pendantes lumineuses.'),
(3, 'Bracelets', 'Joncs rigides, chaînes fines et gourmettes intemporelles.'),
(4, 'Bagues', 'Alliances, solitaires et bagues de création serties.');

-- Utilisateurs (mot de passe = 'password')
INSERT INTO utilisateur (nom, email, mot_de_passe, telephone, adresse, role) VALUES
('Administrateur Aurum', 'admin@aurum.tn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '74 000 000', 'Showroom Aurum, Sfax', 'admin'),
('Farah Ben Ali', 'client@aurum.tn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '22 345 678', 'Route de la Soukra Km 4, Sfax', 'client');

-- Catalogue initial
INSERT INTO produit (reference, designation, description, prix, qte_stock, photo, disponible, en_promotion, prix_promo, carat, poids_grammes, code_categorie) VALUES
('AUR-COL-01', 'Collier Soleil de Carthage 18K', 'Chaîne maille forçat accompagnée d''un médaillon solaire ciselé à la main par nos maîtres artisans.', 1450.000, 6, 'https://images.unsplash.com/photo-1599643478518-a784e5dc4c8f?w=700', 1, 1, 1290.000, '18K', 6.80, 1),
('AUR-COL-02', 'Pendentif Goutte Céleste', 'Pendentif minimaliste en or jaune poli miroir suspendu à une chaîne vénitienne délicate.', 1120.000, 4, 'https://images.unsplash.com/photo-1515562141207-7a88fb7ce338?w=700', 1, 0, NULL, '18K', 5.10, 1),
('AUR-BOU-01', 'Créoles Torsadées Éclat d''Or', 'Créoles creuses légères au motif torsadé captant chaque reflet de lumière.', 680.000, 10, 'https://images.unsplash.com/photo-1630019852942-f89202989a59?w=700', 1, 0, NULL, '18K', 3.40, 2),
('AUR-BOU-02', 'Pendantes Cascade Impériale', 'Boucles d''oreilles articulées en or jaune 18K idéales pour les grandes occasions.', 950.000, 5, 'https://images.unsplash.com/photo-1535632066927-ab7c9ab60908?w=700', 1, 1, 820.000, '18K', 4.60, 2),
('AUR-BRA-01', 'Bracelet Jonc Impérial', 'Jonc ouvert rigide à finition satinée et fermoir invisible haute sécurité.', 2100.000, 3, 'https://images.unsplash.com/photo-1611591437281-460bfbe1220a?w=700', 1, 1, 1890.000, '18K', 10.20, 3),
('AUR-BRA-02', 'Chaîne Maille Palmier Fine', 'Bracelet souple en or 18 carats offrant un tombé fluide et raffiné au poignet.', 1340.000, 7, 'https://images.unsplash.com/photo-1573408301185-9146fe634ad0?w=700', 1, 0, NULL, '18K', 6.20, 3),
('AUR-BAG-01', 'Bague Solitaire Étoile', 'Anneau fin en or jaune 18K sublimé par un serti quatre griffes lumineux.', 920.000, 8, 'https://images.unsplash.com/photo-1605100804763-247f67b3557e?w=700', 1, 0, NULL, '18K', 3.90, 4),
('AUR-BAG-02', 'Alliance Ruban d''Or Ciselé', 'Alliance confort bombée à l''intérieur avec gravure fine sur l''extérieur.', 790.000, 9, 'https://images.unsplash.com/photo-1603561591411-07134e71a2a9?w=700', 1, 1, 695.000, '18K', 3.50, 4);
