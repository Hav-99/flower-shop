<?php
session_start();

// create cart if not exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// STATIC FLOWER ITEMS
$static_flowers = [
    "roses"         => ["name" => "Red Roses Bouquet", "price" => 24.99],
    "pink_bouquet"  => ["name" => "Pink Flowers Bouquet", "price" => 29.99],
    "red_mix"       => ["name" => "Red Flower Mix", "price" => 34.99],
    "sunflowers"    => ["name" => "Bright Sunflowers", "price" => 19.99],
    "indoor"        => ["name" => "Indoor Green Plant", "price" => 14.49],
    "white_bouquet" => ["name" => "White Elegant Bouquet", "price" => 27.99],
    "lavender"     => ["name" => "Lavender Bouquet", "price" => 22.99],
"hydrangeas"   => ["name" => "Blue Hydrangeas", "price" => 31.49],
"spring_mix"   => ["name" => "Spring Mixed Bouquet", "price" => 26.49],

];

// ADD TO CART
if (isset($_GET['add'])) {
    $code = $_GET['add'];

    if (isset($static_flowers[$code])) {
        // static item
        if (!isset($_SESSION['cart'][$code])) {
            $_SESSION['cart'][$code] = 1;
        } else {
            $_SESSION['cart'][$code]++;
        }
    } elseif (strpos($code, 'm_') === 0) {
        // dynamic admin item
        $id = substr($code, 2);
        if (isset($_SESSION['menu'][$id])) {
            if (!isset($_SESSION['cart'][$code])) {
                $_SESSION['cart'][$code] = 1;
            } else {
                $_SESSION['cart'][$code]++;
            }
        }
    }

    header("Location: cart.php");
    exit();
}

// REMOVE ITEM
if (isset($_GET['remove'])) {
    $code = $_GET['remove'];
    unset($_SESSION['cart'][$code]);
    header("Location: cart.php");
    exit();
}

include "includes/header.php";
include "includes/navbar.php";
?>

<div class="container">
    <h2 style="text-align:center; color:#c44569;">My Cart</h2>
    <br>

    <?php if (empty($_SESSION['cart'])): ?>
        <p style="text-align:center; font-size:18px;">Your cart is empty.</p>
        <div style="text-align:center;">
            <a href="menu.php" class="btn">Browse Flowers</a>
        </div>
    <?php else: ?>

        <?php
        $total = 0;
        foreach ($_SESSION['cart'] as $code => $qty):

            if (isset($static_flowers[$code])) {
                $item = $static_flowers[$code];
            } elseif (strpos($code, 'm_') === 0) {
                $id = substr($code, 2);
                $item = $_SESSION['menu'][$id] ?? null;
            } else {
                continue;
            }

            if (!$item) continue;

            $item_total = $item['price'] * $qty;
            $total += $item_total;
        ?>

        <div class="cart-item">
            <div>
                <strong><?php echo htmlspecialchars($item['name']); ?></strong><br>
                Qty: <?php echo $qty; ?><br>
                Price: $<?php echo number_format($item_total, 2); ?>
            </div>

            <div>
                <a href="cart.php?remove=<?php echo $code; ?>" class="btn" style="background:#333;">Remove</a>
            </div>
        </div>

        <?php endforeach; ?>

        <p class="cart-total">Total: $<?php echo number_format($total, 2); ?></p>

        <br>
        <a href="checkout.php" class="btn" style="font-size:18px; background:#c44569;">Proceed to Checkout</a>

    <?php endif; ?>
</div>

<?php include "includes/footer.php"; ?>
