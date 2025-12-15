<?php 
require_once 'logger.php';

$logger = new Logger();

// Informations de connexion
$host = "127.0.0.1"; 
$username = "root"; 
$password = ""; 
$database = "phrospector"; 

try {
    // Activer les exceptions MySQLi
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    // Connexion à la base de données
    $conn = new mysqli($host, $username, $password, $database);

    // Définir le jeu de caractères (utile pour éviter des problèmes d'encodage)
    $conn->set_charset("utf8mb4");

    // Message de succès
    $logger->info('Connexion réussie à la base de données!');
} catch (mysqli_sql_exception $e) {
    // Gestion des erreurs
    $logger->error('Erreur de connexion à la base de données : ' . $e->getMessage());
    die('<h1 style="color:#333;">Oops, désolé! Revenez plus tard!</h1>');
}
?>
