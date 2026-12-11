CREATE DATABASE IF NOT EXISTS tp01_crud CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE tp01_crud;
CREATE TABLE IF NOT EXISTS etudiants (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(100) NOT NULL,
  email VARCHAR(190) NOT NULL UNIQUE,
  filiere VARCHAR(100) NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT IGNORE INTO etudiants (id, nom, email, filiere) VALUES
  (1, 'Alice Martin', 'alice@example.com', 'Informatique'),
  (2, 'Youssef Bennani', 'youssef@example.com', 'Réseaux'),
  (3, 'Lina Dupont', 'lina@example.com', 'Développement web');
