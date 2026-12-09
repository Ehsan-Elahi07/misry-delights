<?php
require __DIR__ . '/config.php';

$page = 'shop';
$title = 'Shop — Misry-Delights';

$cat = $_GET['cat'] ?? 'all';
if (!in_array($cat, ['all', 'cakes', 'pops'], true)) {
    $cat = 'all';
}

$allProducts = products();
$list = $cat === 'all' ? $allProducts : array_values(array_filter(
    $allProducts,
    fn ($p) => $p['category'] === $cat
));
$cakeCount = count(array_filter($allProducts, fn ($p) => $p['category'] === 'cakes'));
$popCount = count($allProducts) - $cakeCount;

include __DIR__ . '/partials/header.php';
?>

<section class="page-header">
    <h2>#stayhome</h2>
    <p>Save more with coupons &amp; up to 30% off!</p>
</section>

<section class="section">
    <div class="section-head left">
        <h2>Our Menu</h2>
        <p><?= count($list) ?> delicious item<?= count($list) === 1 ? '' : 's' ?> ready to order</p>
    </div>

    <div class="filters">
        <a class="chip <?= $cat === 'all' ? 'active' : '' ?>" href="shop.php">All <small><?= count($allProducts) ?></small></a>
        <a class="chip <?= $cat === 'cakes' ? 'active' : '' ?>" href="shop.php?cat=cakes">Cakes <small><?= $cakeCount ?></small></a>
        <a class="chip <?= $cat === 'pops' ? 'active' : '' ?>" href="shop.php?cat=pops">Cake Pops <small><?= $popCount ?></small></a>
    </div>

    <?php if ($list): ?>
        <div class="pro-container">
            <?php foreach ($list as $p): ?>
                <?php include __DIR__ . '/partials/product-card.php'; ?>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="empty-state">
            <i class="fa-solid fa-cake-candles"></i>
            <h3>Nothing here yet</h3>
            <p>Try another category or check back soon.</p>
        </div>
    <?php endif; ?>
</section>

<?php include __DIR__ . '/partials/footer.php'; ?>
