CREATE DATABASE IF NOT EXISTS blog_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE blog_db;

CREATE TABLE admin (
  id INT PRIMARY KEY AUTO_INCREMENT,
  username VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL
);

-- Mot de passe par défaut : sara123 (à changer après la première connexion)
INSERT INTO admin (username, password) VALUES
('sara', '$2y$10$KovbQLIjs51h2fYlxPFs8..5i.pD884MacuYjuYLQdvZHC1OblSpK');

CREATE TABLE articles (
  id INT PRIMARY KEY AUTO_INCREMENT,
  titre VARCHAR(255) NOT NULL,
  contenu LONGTEXT NOT NULL,
  auteur VARCHAR(100),
  image VARCHAR(255) DEFAULT NULL,
  date_creation DATETIME DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO articles (titre, contenu, auteur) VALUES
('Mon premier article', 'Contenu du premier article...', 'Sara'),
('Deuxième article', 'Un autre article super...', 'Sara');
