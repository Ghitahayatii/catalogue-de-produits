<?php
// Configuration de la base de données
$host = 'localhost:3307';
$dbname = 'magasin_electronique';
$username = 'root';
$password = ''; // Laissez vide si pas de mot de passe

// Connexion à la base de données avec gestion d'erreurs
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    // Définir le mode d'erreur PDO à exception
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // Définir l'encodage des caractères
    $pdo->exec("SET NAMES utf8");
} catch(PDOException $e) {
    die("ERREUR DE CONNEXION : " . $e->getMessage());
}
?>