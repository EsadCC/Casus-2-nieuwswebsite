<?php
$host     = 'localhost';
$dbname   = 'nieuwswebsite';
$username = 'root';
$password = '';         

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );
    // Gooi een foutmelding bij een databasefout
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // Geef resultaten terug als associatieve array
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("<h2>Databasefout:</h2><p>" . $e->getMessage() . "</p>
         <p>Controleer je databasegegevens in <strong>db.php</strong>.</p>");
}
