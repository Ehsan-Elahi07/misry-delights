<?php
require __DIR__ . '/config.php';

$page = 'shop';

$id = (int) ($_GET['id'] ?? 0);
$product = product_by_id($id);

if (!$product) {
    http_response_code(404);
    $title = 'Product not found — Misry-Delights';
    include __DIR__ . '/partials/header.php';
    ?>
    <section class="section">
        <div class="empty-state">
            <i class="fa-solid fa-cake-candles"></i>
            <h3>Product not found</h3>
            <p>This item may have been removed from the menu.</p>
            <a class="btn btn-primary" href="shop.php">Back to shop</a>
        </div>
    </section>
    <?php
    include __DIR__ . '/partials/footer.php';
    exit;
}

$title = $product['name'] . ' — Misry-Delights';
$related = array_values(array_filter(
    products($product['category']),
    fn ($p) => (int) $p['id'] !== $id
));
$related = array_slice($related, 0, 4);

$basePrice = (int) $product['price'];
$initialSize = $product['has_sizes'] ? '1 Kg' : null;

include __DIR__ . '/partials/header.php';
?>

<section class="breadcrumbs">
    <a href="index.php">Home</a>
    <span>/</span>
    <a href="shop.php">Shop</a>
    <span>/</span>
    <a href="shop.php?cat=<?= e($product['category']) ?>"><?= $product['category'] === 'cakes' ? 'Cakes' : 'Cake Pops' ?></a>
    <span>/</span>
    <strong><?= e($product['name']) ?></strong>
</section>

<section class="product-detail">
    <div class="product-gallery">
        <img src="<?= e($product['image']) ?>" alt="<?= e($product['name']) ?>">
    </div>

    <div class="product-info">
        <span class="eyebrow"><?= $product['category'] === 'cakes' ? 'Fresh Cakes' : 'Cake Pops' ?></span>
        <h1><?= e($product['name']) ?></h1>
        <div class="stars">
            <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
            <span class="muted">(freshly baked)</span>
        </div>

        <p class="price" id="productPrice"><?= money(size_price($basePrice, $initialSize)) ?></p>

        <p class="product-desc">
            <?= e($product['description'] ?: 'Freshly prepared with quality ingredients. Its rich flavour, soft texture and delightful taste make it perfect for birthdays, celebrations and special occasions.') ?>
        </p>

        <form method="post" action="cart-action.php" class="add-form">
            <input type="hidden" name="action" value="add">
            <input type="hidden" name="id" value="<?= (int) $product['id'] ?>">
            <input type="hidden" name="redirect" value="<?= e('sproduct.php?id=' . (int) $product['id']) ?>">

            <?php if ($product['has_sizes']): ?>
                <label for="size">Cake size</label>
                <select id="size" name="size">
                    <?php foreach (array_keys(SIZE_MULTIPLIERS) as $size): ?>
                        <option value="<?= e($size) ?>" data-price="<?= money(size_price($basePrice, $size)) ?>" <?= $size === $initialSize ? 'selected' : '' ?>>
                            <?= e($size) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            <?php endif; ?>

            <label for="qty">Quantity</label>
            <div class="qty-stepper">
                <button type="button" data-step="-1" aria-label="Decrease quantity"><i class="fa-solid fa-minus"></i></button>
                <input id="qty" type="number" name="qty" value="1" min="1" max="20">
                <button type="button" data-step="1" aria-label="Increase quantity"><i class="fa-solid fa-plus"></i></button>
            </div>

            <button class="btn btn-primary btn-block" type="submit">
                <i class="fa-solid fa-cart-shopping"></i> Add To Cart
            </button>
        </form>

        <ul class="trust-list">
            <li><i class="fa-solid fa-truck-fast"></i> Same-day delivery in Karachi</li>
            <li><i class="fa-solid fa-money-bill-wave"></i> Cash on delivery available</li>
            <li><i class="fa-solid fa-gift"></i> Free message on every cake</li>
        </ul>

        <div class="product-meta">
            <h4>Product Details</h4>
            <p>
                Enjoy our delicious <?= e($product['name']) ?>, freshly prepared
                with quality ingredients. Order now and make your moments
                sweeter with Misry-Delights!
            </p>
        </div>
    </div>
</section>

<?php if ($related): ?>
    <section class="section">
        <div class="section-head">
            <h2>You may also like</h2>
            <p>More favourites from our kitchen</p>
        </div>
        <div class="pro-container">
            <?php foreach ($related as $p): ?>
                <?php include __DIR__ . '/partials/product-card.php'; ?>
            <?php endforeach; ?>
        </div>
    </section>
<?php endif; ?>

<?php include __DIR__ . '/partials/footer.php'; ?>
