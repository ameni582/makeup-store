<?php
// ============================================
// Configuration de la base de données
// ============================================

define('DB_HOST', 'localhost');
define('DB_USER', 'root');        // Modifier selon votre config
define('DB_PASS', '');            // Modifier selon votre config
define('DB_NAME', 'glamourshop');

define('SITE_NAME', 'GlamourShop');
define('SITE_URL', 'http://localhost/makeup_store');

function getDB() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($conn->connect_error) {
        die("Erreur de connexion : " . $conn->connect_error);
    }
    $conn->set_charset("utf8mb4");
    return $conn;
}
?>