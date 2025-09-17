<?php
session_start(); // Samo jednom na vrhu

// config.php - Povezivanje sa LOKALNOM bazom podataka
$host = "localhost";
$dbname = "sup25_sa";
$username = "root";
$password = "";

try {
    $db = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Greška pri konekciji: " . $e->getMessage());
}
?>