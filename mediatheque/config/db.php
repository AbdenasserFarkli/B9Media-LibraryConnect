<?php

$host = "db";
$dbname = "MyfirstP";
$username = "root";
$password = "root";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );


} catch (PDOException $e) {
    echo "Connection failed";
}