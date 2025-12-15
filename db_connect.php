<?php
$host = "localhost:3306"; // important!
$username = "root";
$password = "";
$database = "flower_shop";

try {
    $conn = new PDO("mysql:host=$host;dbname=$database;charset=utf8mb4",
                    $username,
                    $password);

    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>
