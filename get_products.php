<?php
require "db_connect.php";

$stmt = $conn->query("SELECT * FROM products");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($products as $p) {
    echo "<h3>{$p['name']}</h3>";
    echo "<p>{$p['description']}</p>";
    echo "<p>Price: $ {$p['price']}</p>";
    echo "<hr>";
}
