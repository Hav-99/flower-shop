<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: admin.php");
    exit();
}

$message = "";

require "db_connect.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name     = $_POST['name'];
    $price    = $_POST['price'];
    $category = $_POST['category'];

    // Handle image upload
    $imageFile = null;

    if (!empty($_FILES['image']['name'])) {
        $targetDir  = "uploads/";
        $fileName   = time() . "_" . basename($_FILES['image']['name']);
        $targetFile = $targetDir . $fileName;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
            $imageFile = $fileName;
        }
    }

    // Convert Category Name → Category ID
    $categoryMap = [
        "Bouquets" => 1,
        "Roses" => 2,
        "Gift Boxes" => 3,
        "Plants" => 4
    ];

    $categoryID = $categoryMap[$category] ?? 1;

    // Insert into Database
    $stmt = $conn->prepare("
        INSERT INTO products (name, description, price, category_id, image)
        VALUES (?, ?, ?, ?, ?)
    ");

    $stmt->execute([
        $name,
        $name . " flower description here",
        $price,
        $categoryID,
        $imageFile
    ]);

    $message = "Flower item added successfully!";
}


include "includes/header.php";
include "includes/navbar.php";
?>

<div class="container">
    <h2 style="color:#c44569;">Add New Flower Item</h2>

    <div class="card" style="max-width:500px; margin:auto;">

        <?php if ($message): ?>
            <p class="success"><?php echo $message; ?></p>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
            <input type="text" name="name" placeholder="Flower Name" required>
            <input type="number" step="0.01" name="price" placeholder="Price" required>

            <select name="category" required>
                <option value="">Choose Category</option>
                <option value="Roses">Roses</option>
                <option value="Bouquet">Bouquet</option>
                <option value="Sunflowers">Sunflowers</option>
                <option value="Indoor">Indoor Plants</option>
                <option value="White">White Flowers</option>
            </select>

            <label>Upload Image:</label>
            <input type="file" name="image" accept="image/*">

            <button class="btn" style="width:100%;">Save Flower</button>
        </form>
    </div>

</div>

<?php include "includes/footer.php"; ?>
