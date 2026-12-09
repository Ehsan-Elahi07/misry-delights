<?php
require __DIR__ . '/config.php';

$page = 'cart';
$title = 'Your Cart — Misry-Delights';

$items = cart_items();
$subtotal = cart_subtotal();
$discount = cart_discount();
$total = $subtotal - $discount;
$coupon = $_SESSION['coupon'] ?? null;

include __DIR__ . '/partials/header.php';
?>

<section class="page-header page-header--cart">
    <h2>Your Cart</h2>
    <p>Review your treats before checkout</p>
</section>

<section class="section">
    <?php if (!$items): ?>
        <div class="empty-state">
            <i class="fa-solid fa-bag-shopping"></i>
            <h3>Your cart is empty</h3>
            <p>Add a few sweet things from our menu.</p>
            <a class="btn btn-primary" href="shop.php">Start shopping</a>
        </div>
    <?php else: ?>
        <div class="cart-table-wrap">
            <table class="cart-table">
                <thead>
                    <tr>
                        <th>Remove</th>
                        <th>Image</th>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $item): ?>
                        <tr>
                            <td>
                                <form method="post" action="cart-action.php">
                                    <input type="hidden" name="action" value="remove">
                                    <input type="hidden" name="key" value="<?= e($item['key']) ?>">
                                    <input type="hidden" name="redirect" value="cart.php">
                                    <button class="icon-btn icon-btn--danger" type="submit" aria-label="Remove <?= e($item['product']['name']) ?>">
                                        <i class="fa-solid fa-circle-xmark"></i>
                                    </button>
                                </form>
                            </td>
                            <td><img src="<?= e($item['product']['image']) ?>" alt="<?= e($item['product']['name']) ?>"></td>
                            <td>
                                <a class="cart-name" href="sproduct.php?id=<?= (int) $item['product']['id'] ?>"><?= e($item['product']['name']) ?></a>
                                <?php if ($item['size']): ?><small><?= e($item['size']) ?></small><?php endif; ?>
                            </td>
                            <td><?= money((int) $item['unit_price']) ?></td>
                            <td>
                                <form method="post" action="cart-action.php" class="qty-form">
                                    <input type="hidden" name="action" value="update">
                                    <input type="hidden" name="redirect" value="cart.php">
                                    <input type="number" name="qty[<?= e($item['key']) ?>]" value="<?= $item['qty'] ?>" min="1" max="20" aria-label="Quantity">
                                    <button class="icon-btn" type="submit" aria-label="Update quantity"><i class="fa-solid fa-rotate"></i></button>
                                </form>
                            </td>
                            <td><strong><?= money((int) $item['line_total']) ?></strong></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="cart-bottom">
            <div class="cart-actions">
                <form method="post" action="cart-action.php" class="coupon-form">
                    <input type="hidden" name="action" value="coupon">
                    <input type="hidden" name="redirect" value="cart.php">
                    <label for="coupon-code">Coupon</label>
                    <div class="coupon-row">
                        <input id="coupon-code" type="text" name="code" placeholder="Enter your coupon" value="<?= e($coupon ?? '') ?>">
                        <button class="btn btn-outline" type="submit">Apply</button>
                    </div>
                </form>
                <?php if ($coupon): ?>
                    <div class="coupon-note">
                        <i class="fa-solid fa-tag"></i> <?= e($coupon) ?> applied — <?= coupon_percent() ?>% off
                        <form method="post" action="cart-action.php" class="inline-form">
                            <input type="hidden" name="action" value="coupon">
                            <input type="hidden" name="code" value="">
                            <input type="hidden" name="redirect" value="cart.php">
                            <button type="submit" class="link-btn">Remove</button>
                        </form>
                    </div>
                <?php else: ?>
                    <p class="coupon-hint">Try <strong>SWEET10</strong> for 10% off your order.</p>
                <?php endif; ?>
                <a class="link-arrow" href="shop.php"><i class="fa-solid fa-arrow-left"></i> Continue shopping</a>
            </div>

            <div class="cart-summary">
                <h3>Cart Totals</h3>
                <table>
                    <tr>
                        <td>Cart subtotal</td>
                        <td><?= money($subtotal) ?></td>
                    </tr>
                    <tr>
                        <td>Discount<?= $coupon ? ' (' . e($coupon) . ')' : '' ?></td>
                        <td><?= $discount ? '− ' . money($discount) : 'Rs. 0' ?></td>
                    </tr>
                    <tr>
                        <td>Delivery</td>
                        <td>Free</td>
                    </tr>
                    <tr class="total-row">
                        <td><strong>Total</strong></td>
                        <td><strong><?= money($total) ?></strong></td>
                    </tr>
                </table>
                <a class="btn btn-primary btn-block" href="checkout.php">Proceed to Checkout</a>
            </div>
        </div>
    <?php endif; ?>
</section>

<?php include __DIR__ . '/partials/footer.php'; ?>
