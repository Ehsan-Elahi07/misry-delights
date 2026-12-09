<?php
require __DIR__ . '/config.php';

$page = 'blog';
$title = 'Blog — Misry-Delights';

$posts = [
    [
        'title' => 'Delicious Chocolate Cake',
        'image' => 'img/product/f11.webp',
        'date' => '13 Jan',
        'text' => 'Enjoy the rich taste of our freshly baked chocolate cake, made with delicious chocolate and quality ingredients. Perfect for every celebration!',
    ],
    [
        'title' => 'Our Special Red Velvet Cake',
        'image' => 'img/product/f2.jpeg',
        'date' => '13 Jan',
        'text' => 'Experience the softness of red velvet cake with creamy frosting. A perfect sweet treat for birthdays and special occasions.',
    ],
    [
        'title' => 'Fresh Strawberry Delights',
        'image' => 'img/product/f3.jpg',
        'date' => '13 Jan',
        'text' => 'Fresh flavours and delicious cream come together in our strawberry cakes. Made to bring sweetness to your special moments.',
    ],
    [
        'title' => 'Sweet Moments with Black Forest',
        'image' => 'img/product/f4.jpg',
        'date' => '13 Jan',
        'text' => 'Discover the classic combination of chocolate, cream and cherries. Visit Misry-Delights in Karachi for your favourite bakery treats.',
    ],
];

include __DIR__ . '/partials/header.php';
?>

<section class="page-header page-header--blog">
    <h2>#StayConnected</h2>
    <p>Subscribe for updates about our latest cakes and special offers</p>
</section>

<section class="section blog-list">
    <?php foreach ($posts as $post): ?>
        <article class="blog-box">
            <a class="blog-img" href="shop.php">
                <img src="<?= e($post['image']) ?>" alt="<?= e($post['title']) ?>" loading="lazy">
            </a>
            <div class="blog-details">
                <span class="blog-date"><?= e($post['date']) ?></span>
                <h4><?= e($post['title']) ?></h4>
                <p><?= e($post['text']) ?></p>
                <a class="link-arrow" href="shop.php">Continue reading <i class="fa-solid fa-arrow-right"></i></a>
            </div>
        </article>
    <?php endforeach; ?>
</section>

<?php include __DIR__ . '/partials/footer.php'; ?>
