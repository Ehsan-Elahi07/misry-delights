<?php
require __DIR__ . '/config.php';

$page = 'about';
$title = 'About — Misry-Delights';

include __DIR__ . '/partials/header.php';
?>

<section class="page-header page-header--about">
    <h2>#KnowUs</h2>
    <p>A little bakery with a big heart</p>
</section>

<section class="section about-head">
    <img src="img/banner/bannar2.jpg" alt="Inside the Misry-Delights bakery">
    <div class="about-text">
        <h2>Who we are</h2>
        <p>
            Welcome to Misry-Delights, your trusted bakery in Karachi! We are passionate
            about creating delicious cakes, fresh pastries, cupcakes and bakery treats for
            every occasion. Our goal is to bring happiness to your celebrations with fresh
            ingredients, delightful flavours and beautiful designs.
        </p>
        <p>
            Whether you are celebrating a birthday, wedding or a special moment,
            Misry-Delights is here to make it sweeter. We proudly serve our customers in
            Karachi with love and care.
        </p>
        <span class="tagline">Fresh taste, beautiful moments, sweet memories.</span>
    </div>
</section>

<section class="section about-app">
    <h2>Check us out on Instagram</h2>
    <p>Follow <a href="https://www.instagram.com/misrydelights" target="_blank" rel="noopener">@misrydelights</a> for fresh bakes every day.</p>
    <div class="video">
        <video autoplay muted loop playsinline src="img/feature/video.mp4"></video>
    </div>
</section>

<section class="features section">
    <div class="fe-box"><img src="img/feature/f1.png" alt=""><h6>Online Ordering</h6></div>
    <div class="fe-box"><img src="img/feature/f2.png" alt=""><h6>Fast Delivery</h6></div>
    <div class="fe-box"><img src="img/feature/f3.png" alt=""><h6>Rewards &amp; Savings</h6></div>
    <div class="fe-box"><img src="img/feature/f4.png" alt=""><h6>Bakery Products</h6></div>
    <div class="fe-box"><img src="img/feature/f5.png" alt=""><h6>Happy Experience</h6></div>
    <div class="fe-box"><img src="img/feature/f6.png" alt=""><h6>Home Delivery</h6></div>
</section>

<?php include __DIR__ . '/partials/footer.php'; ?>
