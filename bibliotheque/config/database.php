<?php
// Configuration des accès MySQL
$host     = '127.0.0.1';
$dbname   = 'bibliotheque';
$username = 'root';
$password = '';

try {
    // Connexion PDO avec gestion d'erreurs en mode Exception
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
} catch (PDOException $e) {
    die("Erreur de connexion à la base de données : " . $e->getMessage());
}
?>