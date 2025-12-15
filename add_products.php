<?php
require "db_connect.php";

$name = "Sample Flower";
$description = "This is a test flower.";
$price = 15.50;
$category_id = 1;

$stmt = $conn->prepare("INSERT INTO products (name, description, price, category_id)
                        VALUES (?, ?, ?, ?)");
$stmt->execute([$name, $description, $price, $category_id]);

echo "Product added!";
?>
