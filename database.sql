-- ============================================
-- Mxd Market - Base de données MySQL
-- Fichier d'initialisation
-- ============================================

-- Créer la base de données
CREATE DATABASE IF NOT EXISTS mxd_market CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE mxd_market;

-- ============================================
-- Table des catégories
-- ============================================
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) NOT NULL UNIQUE,
    description TEXT,
    image VARCHAR(255),
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================
-- Table des utilisateurs (clients et admins)
-- ============================================
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(20),
    password VARCHAR(255) NOT NULL,
    role ENUM('client', 'admin') DEFAULT 'client',
    address TEXT,
    city VARCHAR(50),
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================
-- Table des produits
-- ============================================
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    name VARCHAR(200) NOT NULL,
    slug VARCHAR(200) NOT NULL UNIQUE,
    description TEXT,
    short_description VARCHAR(500),
    price DECIMAL(10, 0) NOT NULL,
    old_price DECIMAL(10, 0) DEFAULT NULL,
    stock INT DEFAULT 0,
    image VARCHAR(255),
    image2 VARCHAR(255),
    image3 VARCHAR(255),
    is_featured TINYINT(1) DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================
-- Table des commandes
-- ============================================
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    order_number VARCHAR(20) NOT NULL UNIQUE,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    address TEXT NOT NULL,
    city VARCHAR(50) NOT NULL,
    notes TEXT,
    subtotal DECIMAL(10, 0) NOT NULL,
    shipping_fee DECIMAL(10, 0) DEFAULT 0,
    total DECIMAL(10, 0) NOT NULL,
    payment_method ENUM('wave', 'orange_money') NOT NULL,
    payment_status ENUM('pending', 'paid', 'failed', 'refunded') DEFAULT 'pending',
    order_status ENUM('pending', 'confirmed', 'processing', 'shipped', 'delivered', 'cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================
-- Table des articles de commande
-- ============================================
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT,
    product_name VARCHAR(200) NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10, 0) NOT NULL,
    total DECIMAL(10, 0) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================
-- Table des paiements
-- ============================================
CREATE TABLE IF NOT EXISTS payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    payment_method ENUM('wave', 'orange_money') NOT NULL,
    transaction_id VARCHAR(100),
    amount DECIMAL(10, 0) NOT NULL,
    status ENUM('pending', 'success', 'failed', 'cancelled') DEFAULT 'pending',
    response_data TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================
-- Données de démonstration
-- ============================================

-- Catégories
INSERT INTO categories (name, slug, description, image) VALUES
('Énergie & Vitalité', 'energie-vitalite', 'Produits naturels pour booster votre énergie et votre vitalité au quotidien.', 'categorie_energie.jpg'),
('Soins du Visage', 'soins-visage', 'Masques et soins pour affiner, sublimer et prendre soin de votre visage.', 'categorie_visage.jpg'),
('Sport & Récupération', 'sport-recuperation', 'Bandes et accessoires pour le soutien musculaire et la récupération sportive.', 'categorie_sport.jpg');

-- Administrateur par défaut (mot de passe : admin123)
INSERT INTO users (first_name, last_name, email, phone, password, role, city) VALUES
('Admin', 'MxdMarket', 'admin@mxdmarket.com', '+221770000000', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'Dakar');

-- Client de démonstration (mot de passe : client123)
INSERT INTO users (first_name, last_name, email, phone, password, role, address, city) VALUES
('Fatou', 'Diallo', 'fatou@example.com', '+221771234567', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'client', '123 Rue de Dakar', 'Dakar');

-- Produits
INSERT INTO products (category_id, name, slug, description, short_description, price, old_price, stock, image, is_featured) VALUES
(1, 'Maca Bio en Poudre - 200g', 'maca-bio-poudre-200g', 
'La Maca Bio est un superaliment originaire du Pérou, reconnu pour ses propriétés énergisantes et revitalisantes. Notre poudre de Maca est 100% biologique, sans additifs ni conservateurs.\n\nBienfaits :\n- Augmente l''énergie et la vitalité\n- Améliore l''endurance physique\n- Soutient l''équilibre hormonal\n- Renforce le système immunitaire\n\nConseils d''utilisation : Mélangez 1 à 2 cuillères à café dans vos smoothies, jus ou yaourts. Peut aussi être ajoutée à vos pâtisseries.',
'Poudre de Maca 100% bio pour booster votre énergie et votre vitalité naturellement.',
8500, 10000, 50, 'maca_poudre.jpg', 1),

(1, 'Maca en Gélules - 60 capsules', 'maca-gelules-60',
'Gélules de Maca concentrée pour une prise facile et pratique. Chaque gélule contient 500mg d''extrait de Maca pure.\n\nBienfaits :\n- Énergie durable tout au long de la journée\n- Amélioration de la concentration\n- Soutien de la libido\n- Format pratique à emporter partout\n\nPosologie : 2 gélules par jour avec un grand verre d''eau, de préférence le matin.',
'Gélules de Maca concentrée - Format pratique pour une énergie quotidienne.',
12000, 15000, 35, 'maca_gelules.jpg', 1),

(2, 'Masque Affinant Visage - Or 24K', 'masque-affinant-or-24k',
'Masque luxueux à l''or 24K pour affiner et sublimer les traits du visage. Enrichi en collagène et acide hyaluronique pour une peau éclatante.\n\nBienfaits :\n- Affine les traits du visage\n- Raffermit et tonifie la peau\n- Éclat doré et lumineux\n- Hydratation profonde\n- Anti-âge puissant\n\nUtilisation : Appliquez sur visage propre, laissez poser 20-30 minutes, puis retirez délicatement. Utilisez 2-3 fois par semaine.',
'Masque luxueux à l''or 24K pour affiner et sublimer votre visage.',
15000, 18000, 25, 'masque_or.jpg', 1),

(2, 'Masque Peel-Off Charbon Actif', 'masque-peel-off-charbon',
'Masque peel-off au charbon actif pour un nettoyage en profondeur. Élimine les points noirs et resserre les pores pour une peau nette et purifiée.\n\nBienfaits :\n- Élimine les points noirs\n- Resserre les pores\n- Purifie la peau en profondeur\n- Absorbe l''excès de sébum\n\nUtilisation : Appliquez une couche uniforme sur le visage en évitant le contour des yeux. Laissez sécher 15-20 minutes puis retirez de bas en haut.',
'Masque peel-off au charbon actif - Nettoyage profond et pores resserrés.',
7500, 9000, 40, 'masque_charbon.jpg', 1),

(2, 'Sérum Vitamine C - Éclat du Teint', 'serum-vitamine-c-eclat',
'Sérum concentré en Vitamine C pure pour un teint éclatant et uniforme. Formule légère et non grasse qui pénètre rapidement.\n\nBienfaits :\n- Illumine le teint\n- Unifie la couleur de la peau\n- Antioxydant puissant\n- Stimule la production de collagène\n\nUtilisation : Appliquez 3-4 gouttes matin et soir sur visage propre avant votre crème hydratante.',
'Sérum Vitamine C concentré pour un teint lumineux et uniforme.',
11000, NULL, 30, 'serum_vitc.jpg', 0),

(3, 'Bandes Kinesiology - Pack de 5 mètres', 'bandes-kinesiology-5m',
'Bandes de kinésiologie professionnelles pour le soutien musculaire et articulaire. Élastiques, résistantes à l''eau et hypoallergéniques.\n\nCaractéristiques :\n- Longueur : 5 mètres\n- Largeur : 5 cm\n- Résistantes à l''eau\n- Hypoallergéniques\n- Adhésif médical de qualité\n\nUtilisations : Soulagement des douleurs musculaires, soutien articulaire, récupération sportive, correction posturale.',
'Bandes kinesiology professionnelles 5m - Soutien musculaire et récupération.',
6500, 8000, 60, 'bande_kinesio.jpg', 1),

(3, 'Kit Bandes Kinesiology - 3 Rouleaux', 'kit-bandes-kinesiology-3',
'Kit complet de 3 rouleaux de bandes kinesiology de couleurs différentes (noir, bleu, beige). Idéal pour varier les applications.\n\nContenu :\n- 1 rouleau noir (5m x 5cm)\n- 1 rouleau bleu (5m x 5cm)\n- 1 rouleau beige (5m x 5cm)\n- Guide d''application inclus\n\nParfait pour les sportifs réguliers et les professionnels de santé.',
'Kit de 3 rouleaux de bandes kinesiology - Noir, bleu et beige avec guide.',
16000, 19500, 20, 'kit_bandes.jpg', 1),

(3, 'Rouleau de Massage Musculaire', 'rouleau-massage-musculaire',
'Rouleau de massage en mousse haute densité pour la récupération musculaire et le soulagement des tensions. Surface texturée pour un massage en profondeur.\n\nCaractéristiques :\n- Mousse EVA haute densité\n- Surface texturée multi-zones\n- Longueur : 45 cm\n- Diamètre : 14 cm\n\nIdéal pour : échauffement, récupération post-entraînement, soulagement des tensions musculaires.',
'Rouleau de massage haute densité pour récupération et soulagement musculaire.',
9500, 12000, 15, 'rouleau_massage.jpg', 0);

-- Commande de démonstration
INSERT INTO orders (user_id, order_number, first_name, last_name, email, phone, address, city, subtotal, shipping_fee, total, payment_method, payment_status, order_status) VALUES
(2, 'MXD-2024-0001', 'Fatou', 'Diallo', 'fatou@example.com', '+221771234567', '123 Rue de Dakar', 'Dakar', 21000, 2000, 23000, 'wave', 'paid', 'delivered');

INSERT INTO order_items (order_id, product_id, product_name, quantity, price, total) VALUES
(1, 1, 'Maca Bio en Poudre - 200g', 1, 8500, 8500),
(1, 4, 'Masque Peel-Off Charbon Actif', 1, 7500, 7500),
(1, 6, 'Bandes Kinesiology - Pack de 5 mètres', 1, 5000, 5000);

INSERT INTO payments (order_id, payment_method, transaction_id, amount, status) VALUES
(1, 'wave', 'WAVE-TXN-123456789', 23000, 'success');
