<?php
session_start();

include "includes/header.php";
include "includes/navbar.php";

$lastOrder = isset($_COOKIE['last_order']) ? json_decode($_COOKIE['last_order'], true) : null;

$static_flowers = [
    "roses"         => ["name" => "Red Roses Bouquet", "price" => 24.99],
    "pink_bouquet"  => ["name" => "Pink Flowers Bouquet", "price" => 29.99],
    "red_mix"       => ["name" => "Red Flower Mix", "price" => 34.99],
    "sunflowers"    => ["name" => "Bright Sunflowers", "price" => 19.99],
    "indoor"        => ["name" => "Indoor Green Plant", "price" => 14.49],
    "white_bouquet" => ["name" => "White Elegant Bouquet", "price" => 27.99],
];
?>

<div class="container">
    <h2 style="text-align:center; color:#c44569;">Order History</h2>
    <br>

    <?php if (!$lastOrder): ?>
        <div class="card" style="text-align:center;">
            <h3>No previous orders found</h3>
            <p>You haven't ordered any flowers yet.</p>
            <a href="menu.php" class="btn">Browse Flowers</a>
        </div>

    <?php else: ?>

        <div class="card">
            <h3>Your Last Order:</h3>
            <?php 
            $total = 0;
            foreach ($lastOrder as $code => $qty):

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

            <hr style="margin:15px 0;">
            <p class="cart-total">Total: $<?php echo number_format($total, 2); ?></p>
        </div>

        <div style="text-align:center; margin-top:20px;">
            <a href="menu.php" class="btn">Order Again</a>
        </div>

    <?php endif; ?>
</div>

<?php include "includes/footer.php"; ?>
