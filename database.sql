CREATE DATABASE IF NOT EXISTS tp05_session CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE tp05_session;
CREATE TABLE IF NOT EXISTS utilisateurs (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(100) NOT NULL,
  email VARCHAR(190) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
-- Hash généré avec PHP 8.2 : password_hash('Demo1234!', PASSWORD_DEFAULT)
INSERT IGNORE INTO utilisateurs (id, nom, email, password_hash) VALUES
  (1, 'Camille Démo', 'demo@example.com', '$2y$10$lt.M2GawynBZxcHAoYG6Z.juR3SmD8IQue1cKeB//ihonHGipxGcS');
