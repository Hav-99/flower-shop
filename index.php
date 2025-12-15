<?php 
include "includes/header.php"; 
include "includes/navbar.php"; 
?>

<!-- HERO SECTION -->
<!-- HERO SECTION – SPLIT LAYOUT -->
<section class="hero-split">
    <div class="hero-left">
        <h4>Fresh Flowers, Delivered With Love</h4>
        <h1>Beautiful Flowers for<br><span>Every Occasion</span></h1>
        <p>
            Elegant bouquets, indoor plants, and special gifts — all crafted to brighten 
            someone's day. Order now and discover the beauty of Bloom Store.
        </p>

        <a href="menu.php" class="hero-btn">Shop Flowers</a>
    </div>

    <div class="hero-right">
        <img src="assets/hero-flower.png" alt="Flower bouquet">
    </div>
</section>


<!-- HIGHLIGHTS SECTION -->
<section id="highlights" class="home-section home-highlights container">
    <h2 class="home-heading">Why Choose Bloom Store?</h2>

    <div class="highlight-grid">
        <div class="highlight-card">
            <h3>Fresh & Handpicked</h3>
            <p>Every bouquet is made with fresh, carefully selected flowers.</p>
        </div>

        <div class="highlight-card">
            <h3>Same-Day Delivery</h3>
            <p>Order before 4 PM and get your flowers delivered the same day.</p>
        </div>

        <div class="highlight-card">
            <h3>Perfect for Any Occasion</h3>
            <p>Birthdays, weddings, graduations, or “just because” – we’ve got you covered.</p>
        </div>
    </div>
</section>

<!-- FEATURED CATEGORIES (just info, real shopping is on Flowers page) -->
<section class="home-section container">
    <h2 class="home-heading">Our Flower Collections</h2>

    <div class="category-strip">
        <div class="category-pill">Romantic Roses</div>
        <div class="category-pill">Colorful Bouquets</div>
        <div class="category-pill">Indoor Plants</div>
        <div class="category-pill">White & Elegant</div>
        <div class="category-pill">Gifts & Baskets</div>
    </div>

    <p class="home-note">
        Browse all real products in the <strong>Flowers</strong> page from the navigation bar.
    </p>
</section>

<?php include "includes/footer.php"; ?>
