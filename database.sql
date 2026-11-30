CREATE DATABASE IF NOT EXISTS luz_divina CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE luz_divina;

CREATE TABLE IF NOT EXISTS admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(190) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  slug VARCHAR(120) NOT NULL UNIQUE,
  name_es VARCHAR(160) NOT NULL,
  name_en VARCHAR(160) DEFAULT '',
  name_pt VARCHAR(160) DEFAULT '',
  name_fr VARCHAR(160) DEFAULT '',
  name_it VARCHAR(160) DEFAULT '',
  type ENUM('product','service') NOT NULL DEFAULT 'product',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  category_id INT NULL,
  slug VARCHAR(160) NOT NULL UNIQUE,
  sku VARCHAR(80) DEFAULT NULL,
  price DECIMAL(10,2) NOT NULL DEFAULT 0,
  stock INT NOT NULL DEFAULT 0,
  image VARCHAR(255) DEFAULT '',
  active TINYINT(1) NOT NULL DEFAULT 1,
  name_es VARCHAR(180) NOT NULL,
  name_en VARCHAR(180) DEFAULT '',
  name_pt VARCHAR(180) DEFAULT '',
  name_fr VARCHAR(180) DEFAULT '',
  name_it VARCHAR(180) DEFAULT '',
  desc_es TEXT,
  desc_en TEXT,
  desc_pt TEXT,
  desc_fr TEXT,
  desc_it TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS services (
  id INT AUTO_INCREMENT PRIMARY KEY,
  slug VARCHAR(160) NOT NULL UNIQUE,
  price DECIMAL(10,2) NOT NULL DEFAULT 0,
  duration_min INT NOT NULL DEFAULT 30,
  image VARCHAR(255) DEFAULT '',
  active TINYINT(1) NOT NULL DEFAULT 1,
  name_es VARCHAR(180) NOT NULL,
  name_en VARCHAR(180) DEFAULT '',
  name_pt VARCHAR(180) DEFAULT '',
  name_fr VARCHAR(180) DEFAULT '',
  name_it VARCHAR(180) DEFAULT '',
  desc_es TEXT,
  desc_en TEXT,
  desc_pt TEXT,
  desc_fr TEXT,
  desc_it TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  customer_name VARCHAR(160) NOT NULL,
  customer_email VARCHAR(190) NOT NULL,
  customer_phone VARCHAR(60) DEFAULT '',
  customer_country VARCHAR(80) DEFAULT '',
  notes TEXT,
  total DECIMAL(10,2) NOT NULL DEFAULT 0,
  status ENUM('pending','paid','shipped','completed','cancelled') NOT NULL DEFAULT 'pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS order_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  item_type ENUM('product','service') NOT NULL,
  item_id INT NOT NULL,
  name VARCHAR(180) NOT NULL,
  price DECIMAL(10,2) NOT NULL,
  qty INT NOT NULL DEFAULT 1,
  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS bookings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  service_id INT NULL,
  name VARCHAR(160) NOT NULL,
  email VARCHAR(190) NOT NULL,
  phone VARCHAR(60) DEFAULT '',
  preferred_date DATETIME NULL,
  message TEXT,
  status ENUM('new','confirmed','completed','cancelled') DEFAULT 'new',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (service_id) REFERENCES services(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS contacts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(160) NOT NULL,
  email VARCHAR(190) NOT NULL,
  phone VARCHAR(60) DEFAULT '',
  subject VARCHAR(180) DEFAULT '',
  message TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS testimonials (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(160) NOT NULL,
  locale VARCHAR(8) DEFAULT 'es',
  message TEXT NOT NULL,
  rating INT NOT NULL DEFAULT 5,
  active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS settings (
  `key` VARCHAR(120) PRIMARY KEY,
  `value` TEXT
);

INSERT IGNORE INTO categories (slug,name_es,name_en,name_pt,name_fr,name_it,type) VALUES
('barajas','Barajas Españolas','Spanish Decks','Baralhos Espanhóis','Jeux Espagnols','Mazzi Spagnoli','product'),
('amuletos','Amuletos y Velas','Amulets & Candles','Amuletos e Velas','Amulettes et Bougies','Amuleti e Candele','product'),
('lecturas','Lecturas Espirituales','Spiritual Readings','Leituras Espirituais','Lectures Spirituelles','Letture Spirituali','service');

INSERT IGNORE INTO services (slug,price,duration_min,image,active,name_es,name_en,name_pt,name_fr,name_it,desc_es,desc_en,desc_pt,desc_fr,desc_it) VALUES
('lectura-general',35.00,45,'https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=1200&q=80',1,
'Lectura General de Baraja Española','General Spanish Card Reading','Leitura Geral de Baralho Espanhol','Lecture Générale de Cartes Espagnoles','Lettura Generale con Carte Spagnole',
'Una lectura amorosa y clara para iluminar tu camino con la guía divina.','A loving and clear reading to illuminate your path with divine guidance.','Uma leitura amorosa e clara para iluminar seu caminho com orientação divina.','Une lecture aimante et claire pour illuminer votre chemin avec la guidance divine.','Una lettura amorevole e chiara per illuminare il tuo cammino con la guida divina.'),
('lectura-amor',39.00,45,'https://images.unsplash.com/photo-1516589178581-6cd7833ae3b2?auto=format&fit=crop&w=1200&q=80',1,
'Lectura de Amor y Relaciones','Love & Relationship Reading','Leitura de Amor e Relacionamentos','Lecture Amour et Relations','Lettura Amore e Relazioni',
'Descubre mensajes espirituales sobre el amor, vínculos y armonía del corazón.','Discover spiritual messages about love, bonds, and heart harmony.','Descubra mensagens espirituais sobre amor, vínculos e harmonia do coração.','Découvrez des messages spirituels sur l’amour, les liens et l’harmonie du cœur.','Scopri messaggi spirituali su amore, legami e armonia del cuore.'),
('lectura-prosperidad',45.00,60,'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=1200&q=80',1,
'Lectura de Prosperidad y Propósito','Prosperity & Purpose Reading','Leitura de Prosperidade e Propósito','Lecture Prospérité et But','Lettura Prosperità e Scopo',
'Orientación espiritual para abrir caminos de abundancia, propósito y claridad.','Spiritual guidance to open paths of abundance, purpose, and clarity.','Orientação espiritual para abrir caminhos de abundância, propósito e clareza.','Guidance spirituelle pour ouvrir des chemins d’abondance, de but et de clarté.','Guida spirituale per aprire sentieri di abbondanza, scopo e chiarezza.');

INSERT IGNORE INTO products (category_id,slug,sku,price,stock,image,active,name_es,name_en,name_pt,name_fr,name_it,desc_es,desc_en,desc_pt,desc_fr,desc_it)
VALUES
(1,'baraja-espanola-clasica','BE-001',19.90,25,'https://images.unsplash.com/photo-1570303345338-e1f0eddf4946?auto=format&fit=crop&w=1200&q=80',1,
'Baraja Española Clásica','Classic Spanish Deck','Baralho Espanhol Clássico','Jeu Espagnol Classique','Mazzo Spagnolo Classico',
'Baraja tradicional ideal para lecturas espirituales y prácticas personales.','Traditional deck ideal for spiritual readings and personal practice.','Baralho tradicional ideal para leituras espirituais e prática pessoal.','Jeu traditionnel idéal pour les lectures spirituelles et la pratique personnelle.','Mazzo tradizionale ideale per letture spirituali e pratica personale.'),
(2,'vela-intencion-luz','VL-001',12.50,40,'https://images.unsplash.com/photo-1519681393784-d120267933ba?auto=format&fit=crop&w=1200&q=80',1,
'Vela de Intención Luz Divina','Divine Light Intention Candle','Vela de Intenção Luz Divina','Bougie d’Intention Lumière Divine','Candela di Intenzione Luce Divina',
'Vela preparada para acompañar rituales de paz, claridad y protección.','Candle prepared to accompany rituals of peace, clarity, and protection.','Vela preparada para acompanhar rituais de paz, clareza e proteção.','Bougie préparée pour accompagner des rituels de paix, clarté et protection.','Candela preparata per accompagnare rituali di pace, chiarezza e protezione.');
