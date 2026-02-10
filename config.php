<?php
$host = 'localhost';
$dbname = 'cms_db';
$username = 'Er. Utsav Shrestha';
$password = 'Utsav@12';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>
