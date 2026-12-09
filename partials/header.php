<?php
/** @var string $page */
/** @var string $title */
$flashes = take_flashes();
$cartCount = cart_count();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? 'Misry-Delights') ?></title>
    <link rel="icon" type="image/png" href="img/logo4.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=League+Spartan:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header id="header">
    <a href="index.php" class="logo-link">
        <img src="img/logo4.png" class="logo" alt="Misry-Delights">
    </a>

    <nav id="navbar" aria-label="Main navigation">
        <ul>
            <li><a class="<?= $page === 'home' ? 'active' : '' ?>" href="index.php">Home</a></li>
            <li><a class="<?= $page === 'shop' ? 'active' : '' ?>" href="shop.php">Shop</a></li>
            <li><a class="<?= $page === 'blog' ? 'active' : '' ?>" href="blog.php">Blog</a></li>
            <li><a class="<?= $page === 'about' ? 'active' : '' ?>" href="about.php">About</a></li>
            <li><a class="<?= $page === 'contact' ? 'active' : '' ?>" href="contact.php">Contact</a></li>
            <li class="nav-close">
                <button id="close" type="button" aria-label="Close menu"><i class="fa-solid fa-xmark"></i></button>
            </li>
        </ul>
    </nav>

    <div class="header-actions">
        <a href="cart.php" class="bag" aria-label="View cart">
            <i class="fa-solid fa-bag-shopping"></i>
            <?php if ($cartCount > 0): ?>
                <span class="cart-count"><?= $cartCount ?></span>
            <?php endif; ?>
        </a>
        <button id="bar" type="button" aria-label="Open menu"><i class="fa-solid fa-bars"></i></button>
    </div>
</header>
<div id="nav-overlay"></div>

<?php if ($flashes): ?>
    <div class="toasts" role="status" aria-live="polite">
        <?php foreach ($flashes as $flash): ?>
            <div class="toast toast--<?= e($flash['type']) ?>">
                <i class="fa-solid <?= $flash['type'] === 'error' ? 'fa-circle-exclamation' : ($flash['type'] === 'success' ? 'fa-circle-check' : 'fa-circle-info') ?>"></i>
                <span><?= e($flash['message']) ?></span>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<main>
