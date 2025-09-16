<?php
// config.php - Povezivanje sa LOKALNOM bazom podataka
$host = "localhost";
$dbname = "test"; // Koristimo privremenu test bazu
$username = "root"; // Standardni XAMPP username
$password = ""; // Standardno XAMPP password (prazno)

try {
    $db = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Greška pri konekciji: " . $e->getMessage());
}
session_start();
?>
