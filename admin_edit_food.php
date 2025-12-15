<?php
session_start();
if (!isset($_SESSION['admin']) || !isset($_GET['id']) || !isset($_SESSION['menu'][$_GET['id']])) {
    header("Location: admin.php");
    exit();
}

$id   = $_GET['id'];
$flower = $_SESSION['menu'][$id];
$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $_SESSION['menu'][$id]['name']     = $_POST['name'];
    $_SESSION['menu'][$id]['price']    = $_POST['price'];
    $_SESSION['menu'][$id]['category'] = $_POST['category'];
    $message = "Flower item updated!";
}

include "includes/header.php";
include "includes/navbar.php";
?>

<div class="container">
    <h2 style="color:#c44569;">Edit Flower Item</h2>

    <div class="card" style="max-width:500px; margin:auto;">

        <?php if ($message): ?>
            <p class="success"><?php echo $message; ?></p>
        <?php endif; ?>

        <form method="POST">
            <input type="text" name="name" value="<?php echo htmlspecialchars($flower['name']); ?>" required>
            <input type="number" step="0.01" name="price" value="<?php echo htmlspecialchars($flower['price']); ?>" required>

            <select name="category">
                <option value="Roses"     <?php if($flower['category']=="Roses") echo "selected"; ?>>Roses</option>
                <option value="Bouquet"   <?php if($flower['category']=="Bouquet") echo "selected"; ?>>Bouquet</option>
                <option value="Sunflowers"<?php if($flower['category']=="Sunflowers") echo "selected"; ?>>Sunflowers</option>
                <option value="Indoor"    <?php if($flower['category']=="Indoor") echo "selected"; ?>>Indoor Plants</option>
                <option value="White"     <?php if($flower['category']=="White") echo "selected"; ?>>White Flowers</option>
            </select>

            <button class="btn" style="width:100%;">Update</button>
        </form>
    </div>
</div>

<?php include "includes/footer.php"; ?>
