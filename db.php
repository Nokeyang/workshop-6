<?php
$host = 'localhost';
$db   = 'school_db';
$user = 'root';
$pass = ''; // Change this if your MySQL password is different

try {
    $dsn = "mysql:host=$host;dbname=$db;charset=utf8mb4";
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
    echo " Connected to the database successfully!";
} catch (PDOException $e) {
    echo " Connection failed: " . $e->getMessage();
}
?>