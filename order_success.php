<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: menu.php");
    exit();
}

$name    = $_POST['customer_name'];
$phone   = $_POST['customer_phone'];
$address = $_POST['customer_address'];

$order = $_SESSION['cart'] ?? [];

// save last order in cookie (7 days)
setcookie("last_order", json_encode($order), time() + (86400 * 7), "/");

include "includes/header.php";
include "includes/navbar.php";

// Clear cart
unset($_SESSION['cart']);
?>

<div class="container" style="text-align:center;">

    <h2 style="color:#c44569;">Order Placed Successfully! 🎉</h2>
    <p style="font-size:18px;">Thank you, <strong><?php echo htmlspecialchars($name); ?></strong>!</p>

    <div class="card" style="max-width:450px; margin:auto; margin-top:25px;">
        <h3>Order Receipt</h3>
        <p><b>Phone:</b> <?php echo htmlspecialchars($phone); ?></p>
        <p><b>Address:</b><br><?php echo nl2br(htmlspecialchars($address)); ?></p>

        <hr>
        <p>Your flowers are being prepared 🌷</p>
        <p>They will arrive soon to brighten your day 💐</p>
    </div>

    <br>
    <a href="menu.php" class="btn">Back to Flowers</a>

</div>

<?php include "includes/footer.php"; ?>
