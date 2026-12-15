CREATE DATABASE IF NOT EXISTS campus
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE campus;

CREATE TABLE IF NOT EXISTS membre (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(190) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,
    cree_le TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS signalement (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    membre_id BIGINT UNSIGNED NOT NULL,
    titre VARCHAR(150) NOT NULL,
    lieu VARCHAR(80) NOT NULL,
    categorie VARCHAR(40) NOT NULL,
    description TEXT NOT NULL,
    photo VARCHAR(255) NOT NULL,
    statut ENUM('Nouveau', 'En cours', 'Résolu') NOT NULL DEFAULT 'Nouveau',
    cree_le TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_signalement_membre
      FOREIGN KEY (membre_id) REFERENCES membre(id)
      ON DELETE CASCADE,
    INDEX idx_signalement_membre_date (membre_id, cree_le)
) ENGINE=InnoDB;
