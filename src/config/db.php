<?php
$host = 'db';
$db   = 'final_db_67700975';
$user = 'root';
$pass = 'root';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
    PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci"
];

try {
     $conn = new PDO($dsn, $user, $pass, $options);
     $conn->exec("SET NAMES utf8mb4");
} catch (\PDOException $e) {
     die("Connection failed: " . $e->getMessage());
}
?>
