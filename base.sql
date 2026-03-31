CREATE DATABASE IF NOT EXISTS iran
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE iran;

-- Table catégories
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    slug VARCHAR(100) NOT NULL UNIQUE,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Table articles
CREATE TABLE IF NOT EXISTS articles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL UNIQUE,
    resume TEXT,
    contenu LONGTEXT NOT NULL,
    image VARCHAR(255),
    image_alt VARCHAR(255),
    meta_title VARCHAR(160),
    meta_description VARCHAR(255),
    meta_keywords VARCHAR(255),
    categorie_id INT,
    statut ENUM('publié','brouillon') DEFAULT 'brouillon',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_articles_categorie
      FOREIGN KEY (categorie_id) REFERENCES categories(id)
      ON DELETE SET NULL
) ENGINE=InnoDB;

-- Table admins
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
