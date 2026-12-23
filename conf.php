<?php
$host = "localhost";
$dbname = "vapvap";
$username = "root";
$password = "";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
} catch (PDOException $e) {
    error_log("Erreur de connexion MariaDB : " . $e->getMessage());
    http_response_code(500);
    exit("Connexion à la base de données impossible.");
}
?>
