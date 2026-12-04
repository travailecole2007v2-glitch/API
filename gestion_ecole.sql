-- ============================================
-- FICHIER SQL COMPLET : gestion_ecole.sql
-- MySQL / MariaDB
-- ============================================

-- Création de la base de données
CREATE DATABASE IF NOT EXISTS gestion_ecole
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE gestion_ecole;

-- ============================================
-- Table : classes
-- ============================================
CREATE TABLE IF NOT EXISTS classes (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(50) NOT NULL UNIQUE,
  created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP
    ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================
-- Table : eleves
-- ============================================
CREATE TABLE IF NOT EXISTS eleves (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  classe_id INT UNSIGNED NOT NULL,
  nom VARCHAR(100) NOT NULL,
  prenom VARCHAR(100) NOT NULL,
  date_naissance DATE NOT NULL,
  created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP
    ON UPDATE CURRENT_TIMESTAMP,

  CONSTRAINT fk_eleves_classes
    FOREIGN KEY (classe_id)
    REFERENCES classes(id)
    ON UPDATE CASCADE
    ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ============================================
-- Insertion des classes
-- ============================================
INSERT INTO classes (nom)
VALUES ('Ciel1'), ('Ciel2')
ON DUPLICATE KEY UPDATE nom = VALUES(nom);

-- ============================================
-- Insertion des élèves - Ciel1
-- ============================================
INSERT INTO eleves (classe_id, nom, prenom, date_naissance) VALUES
((SELECT id FROM classes WHERE nom = 'Ciel1'), 'Martin', 'Lucas', '2007-03-12'),
((SELECT id FROM classes WHERE nom = 'Ciel1'), 'Durand', 'Emma', '2007-06-25'),
((SELECT id FROM classes WHERE nom = 'Ciel1'), 'Bernard', 'Hugo', '2006-11-02'),
((SELECT id FROM classes WHERE nom = 'Ciel1'), 'Petit', 'Chloé', '2007-01-19'),
((SELECT id FROM classes WHERE nom = 'Ciel1'), 'Robert', 'Nathan', '2006-09-08'),
((SELECT id FROM classes WHERE nom = 'Ciel1'), 'Richard', 'Manon', '2007-04-30'),
((SELECT id FROM classes WHERE nom = 'Ciel1'), 'Moreau', 'Enzo', '2006-12-15'),
((SELECT id FROM classes WHERE nom = 'Ciel1'), 'Simon', 'Léa', '2007-07-21'),
((SELECT id FROM classes WHERE nom = 'Ciel1'), 'Laurent', 'Tom', '2006-10-05'),
((SELECT id FROM classes WHERE nom = 'Ciel1'), 'Lefevre', 'Camille', '2007-02-14');

-- ============================================
-- Insertion des élèves - Ciel2
-- ============================================
INSERT INTO eleves (classe_id, nom, prenom, date_naissance) VALUES
((SELECT id FROM classes WHERE nom = 'Ciel2'), 'Garcia', 'Louis', '2007-05-10'),
((SELECT id FROM classes WHERE nom = 'Ciel2'), 'Roux', 'Sarah', '2006-08-27'),
((SELECT id FROM classes WHERE nom = 'Ciel2'), 'Fournier', 'Jules', '2007-03-03'),
((SELECT id FROM classes WHERE nom = 'Ciel2'), 'Girard', 'Inès', '2006-12-22'),
((SELECT id FROM classes WHERE nom = 'Ciel2'), 'Andre', 'Noah', '2007-01-09'),
((SELECT id FROM classes WHERE nom = 'Ciel2'), 'Mercier', 'Zoé', '2007-06-18'),
((SELECT id FROM classes WHERE nom = 'Ciel2'), 'Dupont', 'Mathis', '2006-09-14'),
((SELECT id FROM classes WHERE nom = 'Ciel2'), 'Blanc', 'Clara', '2007-04-01'),
((SELECT id FROM classes WHERE nom = 'Ciel2'), 'Gauthier', 'Liam', '2006-11-29'),
((SELECT id FROM classes WHERE nom = 'Ciel2'), 'Perrin', 'Eva', '2007-02-07');

-- ============================================
-- FIN DU FICHIER
-- ============================================