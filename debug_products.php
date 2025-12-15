<?php
require "db_connect.php";

echo "<h2>DEBUG TEST</h2>";

$stmt = $conn->query("SELECT * FROM products");
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "<pre>";
print_r($data);
echo "</pre>";
