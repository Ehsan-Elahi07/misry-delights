<?php
require __DIR__ . '/config.php';

$page = 'home';
$title = 'Misry-Delights — Fresh Bakery in Karachi';
$cakes = products('cakes');
$pops = products('pops');

include __DIR__ . '/partials/header.php';
?>

<section class="hero">
    <div class="hero-content">
        <span class="eyebrow">Delight-in-offer</span>
        <h2>Super value deals</h2>
        <h1>on all bakery treats</h1>
        <p>Freshly baked cakes, cake pops and pastries made with love in Karachi — delivered to your door.</p>
        <a class="btn btn-primary" href="shop.php">Shop Now <i class="fa-solid fa-arrow-right"></i></a>
    </div>
</section>

<section class="features">
    <div class="fe-box"><img src="img/feature/f1.png" alt=""><h6>Online Ordering</h6></div>
    <div class="fe-box"><img src="img/feature/f2.png" alt=""><h6>Fast Delivery</h6></div>
    <div class="fe-box"><img src="img/feature/f3.png" alt=""><h6>Rewards &amp; Savings</h6></div>
    <div class="fe-box"><img src="img/feature/f4.png" alt=""><h6>Bakery Products</h6></div>
    <div class="fe-box"><img src="img/feature/f5.png" alt=""><h6>Happy Experience</h6></div>
    <div class="fe-box"><img src="img/feature/f6.png" alt=""><h6>Home Delivery</h6></div>
</section>

<section class="section">
    <div class="section-head">
        <h2>Cake Items</h2>
        <p>Most ordered right now</p>
    </div>
    <div class="pro-container">
        <?php foreach ($cakes as $p): ?>
            <?php include __DIR__ . '/partials/product-card.php'; ?>
        <?php endforeach; ?>
    </div>
    <div class="section-foot">
        <a class="btn btn-outline" href="shop.php?cat=cakes">View all cakes</a>
    </div>
</section>

<section class="banner">
    <h4>Fresh Bakery Delights</h4>
    <h2>Up to <span>70% Off</span> — all bakery &amp; delights</h2>
    <a class="btn btn-white" href="shop.php">Explore More</a>
</section>

<section class="section">
    <div class="section-head">
        <h2>Delicious Cake Pops</h2>
        <p>Little bites of happiness, big taste!</p>
    </div>
    <div class="pro-container">
        <?php foreach ($pops as $p): ?>
            <?php include __DIR__ . '/partials/product-card.php'; ?>
        <?php endforeach; ?>
    </div>
</section>

<section class="promo-grid">
    <div class="banner-box">
        <h4>Crazy Deals</h4>
        <h2>Buy 1 get 1 free</h2>
        <span>Limited time offer</span>
        <a class="btn btn-white" href="shop.php">Learn More</a>
    </div>
    <div class="banner-box banner-box2">
        <h4>New Arrivals</h4>
        <h2>Seasonal specials</h2>
        <span>Fresh from the oven</span>
        <a class="btn btn-white" href="shop.php">Collection</a>
    </div>
</section>

<section class="trio-grid">
    <div class="banner-box banner-box3"><h2>New year sale</h2><h3>Up to 50% off</h3></div>
    <div class="banner-box banner-box4"><h2>Weekend treats</h2><h3>Up to 30% off</h3></div>
    <div class="banner-box banner-box5"><h2>Party orders</h2><h3>Up to 20% off</h3></div>
</section>

<?php include __DIR__ . '/partials/footer.php'; ?>
