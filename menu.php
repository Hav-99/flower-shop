<?php 
include "includes/header.php"; 
include "includes/navbar.php"; 
require "db_connect.php";   // <-- added here

// Fetch flowers from database
$stmt = $conn->prepare("SELECT * FROM products ORDER BY id DESC");
$stmt->execute();
$dbFlowers = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container">

    <h2 style="text-align:center; color:#c44569;">Our Flower Collection</h2>
    <br>

    <!-- SEARCH BAR -->
    <input type="text"
           id="searchInput"
           onkeyup="searchFood()"
           placeholder="Search flowers..."
           style="
               width: 100%;
               padding: 12px;
               margin-bottom: 20px;
               border-radius: 8px;
               border: 1px solid #ccc;
               font-size: 16px;
           ">

    <!-- CATEGORY FILTER BUTTONS -->
    <div style="text-align:center; margin-bottom:20px;">
        <button class="btn filter-btn" onclick="filterCategory('all')">All</button>
        <button class="btn filter-btn" onclick="filterCategory('Roses')">Roses</button>
        <button class="btn filter-btn" onclick="filterCategory('Bouquet')">Bouquets</button>
        <button class="btn filter-btn" onclick="filterCategory('Sunflowers')">Sunflowers</button>
        <button class="btn filter-btn" onclick="filterCategory('Indoor')">Indoor Plants</button>
        <button class="btn filter-btn" onclick="filterCategory('White')">White Flowers</button>
    </div>

    <div class="food-grid">

        <!-- STATIC FLOWER CARDS – ORIGINAL DESIGN (UNCHANGED) -->

        <!-- Roses -->
        <div class="food-card" data-category="Roses">
            <img src="red.jpeg" alt="Roses">
            <h3>Red Roses Bouquet</h3>
            <p> red roses wrapped with love.</p>
            <p class="price">$24.99</p>
            <a href="cart.php?add=roses" class="btn">Add to Cart</a>
        </div>

        <!-- Pink Bouquet -->
        <div class="food-card" data-category="Bouquet">
            <img src="pink roses.jpeg" alt="Pink Bouquet">
            <h3>Pink Flowers Bouquet</h3>
            <p>Soft pink seasonal flowers with greenery.</p>
            <p class="price">$29.99</p>
            <a href="cart.php?add=pink_bouquet" class="btn">Add to Cart</a>
        </div>

        <!-- Red Mix -->
        <div class="food-card" data-category="Bouquet">
            <img src="white.jpeg" alt="Red Bouquet">
            <h3>White Flowers Bouquet</h3>
            <p>Elegant white bouquet for gifting.</p>
            <p class="price">$34.99</p>
            <a href="cart.php?add=red_mix" class="btn">Add to Cart</a>
        </div>

        <!-- Sunflowers -->
        <div class="food-card" data-category="Sunflowers">
            <img src="Lovely Pastel Flower Basket.jpeg" alt="Sunflowers">
            <h3>Bright Flowers</h3>
            <p>Fresh Flowers to bring joy and light.</p>
            <p class="price">$19.99</p>
            <a href="cart.php?add=sunflowers" class="btn">Add to Cart</a>
        </div>

        <!-- Indoor Plant -->
        <div class="food-card" data-category="Indoor">
            <img src="2222.jpeg" alt="Indoor Plant">
            <h3>Red & Green flowers</h3>
            <p>Perfect for home decor .</p>
            <p class="price">$14.49</p>
            <a href="cart.php?add=indoor" class="btn">Add to Cart</a>
        </div>

        <!-- White Elegant Bouquet -->
        <div class="food-card" data-category="White">
            <img src="1111.jpeg" alt="White Bouquet">
            <h3>White  & Red Elegant Bouquet</h3>
            <p>Peaceful white flowers wrapped beautifully.</p>
            <p class="price">$27.99</p>
            <a href="cart.php?add=white_bouquet" class="btn">Add to Cart</a>
        </div>

        <!-- Lavender Bouquet -->
        <div class="food-card" data-category="Bouquet">
            <img src="one1.jpeg" alt="Lavender Bouquet">
            <h3>Lavender Bouquet</h3>
            <p>Fresh lavender with a calming fragrance.</p>
            <p class="price">$22.99</p>
            <a href="cart.php?add=lavender" class="btn">Add to Cart</a>
        </div>

        <!-- Blue Hydrangeas -->
        <div class="food-card" data-category="Bouquet">
            <img src="two2.jpeg" alt="Blue Hydrangeas">
            <h3>petals Flower</h3>
            <p>Elegant Flowers.</p>
            <p class="price">$31.49</p>
            <a href="cart.php?add=hydrangeas" class="btn">Add to Cart</a>
        </div>

        <!-- Spring Mixed Bouquet -->
        <div class="food-card" data-category="Bouquet">
            <img src="three3.jpeg" alt="Spring Bouquet">
            <h3>Spring Mixed Bouquet</h3>
            <p>A cheerful mix of pastel seasonal flowers.</p>
            <p class="price">$26.49</p>
            <a href="cart.php?add=spring_mix" class="btn">Add to Cart</a>
        </div>



        <!-- ============================= -->
        <!-- DATABASE FLOWER CARDS (NEW) -->
        <!-- ============================= -->

        <?php foreach ($dbFlowers as $flower): ?>
            <div class="food-card" data-category="<?= $flower['category_id']; ?>">

                <img src="uploads/<?= $flower['image']; ?>" 
                     alt="<?= htmlspecialchars($flower['name']); ?>" 
                     style="height:180px; width:100%; object-fit:cover;">

                <h3><?= htmlspecialchars($flower['name']); ?></h3>
                <p><?= htmlspecialchars($flower['description']); ?></p>
                <p class="price">$<?= $flower['price']; ?></p>

                <a href="cart.php?add=<?= $flower['id']; ?>" class="btn">Add to Cart</a>
            </div>
        <?php endforeach; ?>


    </div> <!-- end food-grid -->

</div>

<?php include "includes/footer.php"; ?>
