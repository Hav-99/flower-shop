<?php
session_start();
require "db_connect.php";

if (!isset($_SESSION['admin'])) {
    header("Location: admin.php");
    exit();
}

// GET ALL PRODUCTS FROM DATABASE
$stmt = $conn->prepare("SELECT * FROM products ORDER BY id DESC");
$stmt->execute();
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

include "includes/header.php";
include "includes/navbar.php";
?>

<div class="container">
    <h2 style="color:#c44569;">Admin Dashboard</h2>

    <a href="admin_add_food.php" class="btn" style="margin-bottom:20px;">
        + Add New Flower Item
    </a>

    <div class="card" style="padding:20px;">

        <h3>Current Menu Items</h3>

        <?php if (empty($products)): ?>
            <p>No flowers added yet.</p>
        <?php else: ?>

        <table border="1" cellpadding="10" cellspacing="0" 
               style="width:100%; background:#fff; border-radius:8px;">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Price</th>
                <th>Category ID</th>
                <th>Image</th>
                <th>Actions</th>
            </tr>

            <?php foreach ($products as $p): ?>
                <tr>
                    <td><?= $p['id'] ?></td>
                    <td><?= htmlspecialchars($p['name']) ?></td>
                    <td>$<?= $p['price'] ?></td>
                    <td><?= $p['category_id'] ?></td>
                    <td>
                        <?php if (!empty($p['image'])): ?>
                            <img src="uploads/<?= $p['image'] ?>" width="60">
                        <?php else: ?>
                            No image
                        <?php endif; ?>
                    </td>
                    <td>
                        <a class="btn" href="admin_edit_food.php?id=<?= $p['id'] ?>">
                            Edit
                        </a>
                        <a class="btn" style="background:#d63031; color:white;"
                           href="admin_delete_food.php?id=<?= $p['id'] ?>">
                            Delete
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>

        </table>

        <?php endif; ?>

    </div>
</div>

<?php include "includes/footer.php"; ?>
