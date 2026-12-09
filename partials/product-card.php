<?php
/** @var array $p */
$link = 'sproduct.php?id=' . (int) $p['id'];
?>
<article class="pro">
    <a class="pro-media" href="<?= $link ?>">
        <img src="<?= e($p['image']) ?>" alt="<?= e($p['name']) ?>" loading="lazy">
    </a>
    <div class="des">
        <span><?= $p['category'] === 'cakes' ? 'Cakes' : 'Cake Pops' ?></span>
        <h5><a href="<?= $link ?>"><?= e($p['name']) ?></a></h5>
        <div class="stars" aria-label="Rated 5 out of 5">
            <i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star"></i>
        </div>
        <h4><?= money((int) $p['price']) ?></h4>
    </div>
    <form method="post" action="cart-action.php" class="quick-add">
        <input type="hidden" name="action" value="add">
        <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
        <input type="hidden" name="qty" value="1">
        <?php if ($p['has_sizes']): ?>
            <input type="hidden" name="size" value="1 Kg">
        <?php endif; ?>
        <input type="hidden" name="redirect" value="<?= e(current_url()) ?>">
        <button type="submit" class="cart-btn" aria-label="Add <?= e($p['name']) ?> to cart">
            <i class="fa-solid fa-cart-shopping"></i>
        </button>
    </form>
</article>
