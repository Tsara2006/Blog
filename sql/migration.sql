-- À exécuter si la base existait déjà avant la mise à jour
USE blog_db;

-- Hasher le mot de passe admin (sara123)
UPDATE admin
SET password = '$2y$10$KovbQLIjs51h2fYlxPFs8..5i.pD884MacuYjuYLQdvZHC1OblSpK'
WHERE username = 'sara';

-- Uniformiser les chemins d'images (nom de fichier seul en base)
UPDATE articles
SET image = REPLACE(image, 'uploads/', '')
WHERE image LIKE 'uploads/%';
