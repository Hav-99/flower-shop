<?php
session_start();

if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header("Location: menu.php");
    exit();
}

$static_flowers = [
    "roses"         => ["name" => "Red Roses Bouquet", "price" => 24.99],
    "pink_bouquet"  => ["name" => "Pink Flowers Bouquet", "price" => 29.99],
    "red_mix"       => ["name" => "Red Flower Mix", "price" => 34.99],
    "sunflowers"    => ["name" => "Bright Sunflowers", "price" => 19.99],
    "indoor"        => ["name" => "Indoor Green Plant", "price" => 14.49],
    "white_bouquet" => ["name" => "White Elegant Bouquet", "price" => 27.99],
];

include "includes/header.php";
include "includes/navbar.php";

$total = 0;
?>

<div class="container">

    <h2 style="text-align:center; color:#c44569;">Checkout</h2>

    <div class="card">
        <h3>Your Flower Order</h3>
        <?php foreach ($_SESSION['cart'] as $code => $qty): 
            if (isset($static_flowers[$code])) {
                $item = $static_flowers[$code];
            } elseif (strpos($code, 'm_') === 0) {
                $id = substr($code, 2);
                $item = $_SESSION['menu'][$id] ?? null;
            } else {
                $item = null;
            }

            if (!$item) continue;

            $itemTotal = $item['price'] * $qty;
            $total += $itemTotal;
        ?>
            <p>
                <strong><?php echo htmlspecialchars($item['name']); ?></strong>
                (x<?php echo $qty; ?>)
                — $<?php echo number_format($itemTotal, 2); ?>
            </p>
        <?php endforeach; ?>

        <h3>Total: $<?php echo number_format($total, 2); ?></h3>
    </div>

    <div class="card">
        <h3>Enter Delivery Details</h3>

        <form method="POST" action="order_success.php">
            <input type="text" name="customer_name" placeholder="Full Name" required>
            <input type="text" name="customer_phone" placeholder="Phone Number" required>
            <textarea name="customer_address" placeholder="Delivery Address" required></textarea>

            <button type="submit" class="btn" style="font-size:18px;">Place Order</button>
        </form>
    </div>

</div>

<?php include "includes/footer.php"; ?>
