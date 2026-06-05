<?php

//configuration de la base de données
$host = 'localhost';
$user = 'root';
$password = '';
$database = 'blog_db';

//connexion
$conn = new mysqli($host, $user, $password, $database);

// Vérifie si la connexion a échoué
if ($conn->connect_error) {
    // Si erreur, affiche et arrête
    die("Erreur de connexion: " . $conn->connect_error);
}

// Configure pour les caractères français
$conn->set_charset("utf8");
?>     
