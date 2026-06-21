<?php


$host = 'localhost';
$port = '3307';
$db   = 'YOUR_DATABASE_NAME';
$user = 'YOUR_USERNAME';
$pass = 'YOUR_PASSWORD';

try{
$dsn = "mysql:host=$host;port=$port;dbname=$db;charset=utf8mb4";
$pdo = new PDO ($dsn, $user, $pass);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Помилка підключення до бази даних: " . $e->getMessage());
}