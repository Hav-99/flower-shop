<?php
require "db_connect.php";

if (!isset($_GET['id'])) {
    die("Missing ID");
}

$id = $_GET['id'];

// DELETE FROM DATABASE
$stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
$stmt->execute([$id]);

// REDIRECT BACK TO DASHBOARD
header("Location: admin_dashboard.php");
exit();
