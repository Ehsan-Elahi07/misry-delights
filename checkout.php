<?php
require __DIR__ . '/config.php';

$page = 'cart';
$title = 'Checkout — Misry-Delights';

$items = cart_items();
$subtotal = cart_subtotal();
$discount = cart_discount();
$total = $subtotal - $discount;

$errors = [];
$old = [
    'customer_name' => '',
    'phone' => '',
    'email' => '',
    'address' => '',
    'area' => '',
    'delivery_date' => '',
    'notes' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($old as $field => $_) {
        $old[$field] = trim((string) ($_POST[$field] ?? ''));
    }

    if ($old['customer_name'] === '' || mb_strlen($old['customer_name']) < 3) {
        $errors['customer_name'] = 'Please enter your full name.';
    }
    $digits = preg_replace('/\D+/', '', $old['phone']);
    if (strlen($digits) < 10 || strlen($digits) > 13) {
        $errors['phone'] = 'Enter a valid phone number (e.g. 0331 041 5253).';
    }
    if ($old['email'] !== '' && !filter_var($old['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'That email address does not look right.';
    }
    if (mb_strlen($old['address']) < 10) {
        $errors['address'] = 'Please enter your complete delivery address.';
    }
    if ($old['delivery_date'] !== '') {
        $date = DateTime::createFromFormat('Y-m-d', $old['delivery_date']);
        if (!$date || $date < new DateTime('today')) {
            $errors['delivery_date'] = 'Choose today or a future date.';
        }
    }
    if (!$items) {
        $errors['cart'] = 'Your cart is empty.';
    }

    if (!$errors) {
        try {
            $pdo->beginTransaction();

            $orderNo = 'MD-' . date('ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
            $stmt = $pdo->prepare(
                'INSERT INTO orders
                 (order_no, customer_name, phone, email, address, area, delivery_date, notes, subtotal, delivery_fee, total, payment_method, status)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 0, ?, "COD", "new")'
            );
            $stmt->execute([
                $orderNo,
                $old['customer_name'],
                $old['phone'],
                $old['email'] !== '' ? $old['email'] : null,
                $old['address'],
                $old['area'] !== '' ? $old['area'] : null,
                $old['delivery_date'] !== '' ? $old['delivery_date'] : null,
                $old['notes'] !== '' ? $old['notes'] : null,
                $subtotal,
                $total,
            ]);

            $orderId = (int) $pdo->lastInsertId();
            $itemStmt = $pdo->prepare(
                'INSERT INTO order_items (order_id, product_id, product_name, size, qty, unit_price, line_total)
                 VALUES (?, ?, ?, ?, ?, ?, ?)'
            );
            foreach ($items as $item) {
                $itemStmt->execute([
                    $orderId,
                    (int) $item['product']['id'],
                    $item['product']['name'],
                    $item['size'],
                    $item['qty'],
                    $item['unit_price'],
                    $item['line_total'],
                ]);
            }

            $pdo->commit();

            unset($_SESSION['cart'], $_SESSION['coupon']);
            $_SESSION['last_order'] = [
                'number' => $orderNo,
                'name' => $old['customer_name'],
                'total' => $total,
                'items' => array_map(fn ($i) => [
                    'name' => $i['product']['name'],
                    'size' => $i['size'],
                    'qty' => $i['qty'],
                    'line_total' => $i['line_total'],
                ], $items),
            ];

            redirect('checkout.php?success=1');
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $errors['general'] = 'We could not place your order. Please try again.';
        }
    }
}

$lastOrder = $_SESSION['last_order'] ?? null;
$showSuccess = isset($_GET['success']) && $lastOrder !== null;

include __DIR__ . '/partials/header.php';
?>

<?php if ($showSuccess): ?>
    <section class="section">
        <div class="confirm-card">
            <i class="fa-solid fa-circle-check"></i>
            <h2>Order confirmed, <?= e($lastOrder['name']) ?>!</h2>
            <p>Thank you for ordering from Misry-Delights. We have started preparing your treats.</p>
            <p class="order-number">Order number: <strong><?= e($lastOrder['number']) ?></strong></p>
            <div class="confirm-items">
                <?php foreach ($lastOrder['items'] as $line): ?>
                    <div class="confirm-line">
                        <span><?= e($line['name']) ?><?= $line['size'] ? ' · ' . e($line['size']) : '' ?> × <?= (int) $line['qty'] ?></span>
                        <span><?= money((int) $line['line_total']) ?></span>
                    </div>
                <?php endforeach; ?>
                <div class="confirm-line confirm-total">
                    <span>Total (cash on delivery)</span>
                    <strong><?= money((int) $lastOrder['total']) ?></strong>
                </div>
            </div>
            <div class="confirm-actions">
                <a class="btn btn-primary" href="shop.php">Continue shopping</a>
                <a class="btn btn-outline" href="cart.php">View cart</a>
            </div>
        </div>
    </section>
<?php elseif (!$items): ?>
    <section class="section">
        <div class="empty-state">
            <i class="fa-solid fa-bag-shopping"></i>
            <h3>Your cart is empty</h3>
            <p>Add something sweet before checking out.</p>
            <a class="btn btn-primary" href="shop.php">Start shopping</a>
        </div>
    </section>
<?php else: ?>
    <section class="page-header page-header--cart">
        <h2>Checkout</h2>
        <p>Almost there — a few details and your treats are on the way</p>
    </section>

    <section class="section checkout-grid">
        <form class="checkout-form" method="post" action="checkout.php" novalidate>
            <h3>Delivery Details</h3>

            <?php if (isset($errors['general'])): ?>
                <p class="form-error"><?= e($errors['general']) ?></p>
            <?php endif; ?>
            <?php if (isset($errors['cart'])): ?>
                <p class="form-error"><?= e($errors['cart']) ?></p>
            <?php endif; ?>

            <div class="form-row">
                <label for="customer_name">Full name *</label>
                <input id="customer_name" type="text" name="customer_name" value="<?= e($old['customer_name']) ?>" placeholder="Your name" required>
                <?php if (isset($errors['customer_name'])): ?><small class="field-error"><?= e($errors['customer_name']) ?></small><?php endif; ?>
            </div>

            <div class="form-row two-col">
                <div>
                    <label for="phone">Phone / WhatsApp *</label>
                    <input id="phone" type="tel" name="phone" value="<?= e($old['phone']) ?>" placeholder="0331 041 5253" required>
                    <?php if (isset($errors['phone'])): ?><small class="field-error"><?= e($errors['phone']) ?></small><?php endif; ?>
                </div>
                <div>
                    <label for="email">Email (optional)</label>
                    <input id="email" type="email" name="email" value="<?= e($old['email']) ?>" placeholder="you@example.com">
                    <?php if (isset($errors['email'])): ?><small class="field-error"><?= e($errors['email']) ?></small><?php endif; ?>
                </div>
            </div>

            <div class="form-row">
                <label for="address">Delivery address *</label>
                <textarea id="address" name="address" rows="2" placeholder="House, street, block" required><?= e($old['address']) ?></textarea>
                <?php if (isset($errors['address'])): ?><small class="field-error"><?= e($errors['address']) ?></small><?php endif; ?>
            </div>

            <div class="form-row two-col">
                <div>
                    <label for="area">Area</label>
                    <input id="area" type="text" name="area" value="<?= e($old['area']) ?>" placeholder="e.g. North Nazimabad">
                </div>
                <div>
                    <label for="delivery_date">Delivery date</label>
                    <input id="delivery_date" type="date" name="delivery_date" value="<?= e($old['delivery_date']) ?>" min="<?= date('Y-m-d') ?>">
                    <?php if (isset($errors['delivery_date'])): ?><small class="field-error"><?= e($errors['delivery_date']) ?></small><?php endif; ?>
                </div>
            </div>

            <div class="form-row">
                <label for="notes">Notes for the baker (optional)</label>
                <textarea id="notes" name="notes" rows="2" placeholder="Message on cake, allergies, etc."><?= e($old['notes']) ?></textarea>
            </div>

            <fieldset class="payment-box">
                <legend>Payment method</legend>
                <label class="payment-option">
                    <input type="radio" name="payment_method" value="COD" checked>
                    <span><i class="fa-solid fa-money-bill-wave"></i> Cash on delivery</span>
                </label>
                <p class="muted small">Pay in cash when your order arrives.</p>
            </fieldset>

            <button class="btn btn-primary btn-block" type="submit">Place Order — <?= money($total) ?></button>
        </form>

        <aside class="order-summary">
            <h3>Your Order</h3>
            <ul>
                <?php foreach ($items as $item): ?>
                    <li>
                        <span><?= e($item['product']['name']) ?><?= $item['size'] ? ' · ' . e($item['size']) : '' ?> × <?= $item['qty'] ?></span>
                        <span><?= money((int) $item['line_total']) ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
            <div class="summary-line"><span>Subtotal</span><span><?= money($subtotal) ?></span></div>
            <?php if ($discount): ?>
                <div class="summary-line"><span>Discount</span><span>− <?= money($discount) ?></span></div>
            <?php endif; ?>
            <div class="summary-line"><span>Delivery</span><span>Free</span></div>
            <div class="summary-line summary-total"><span>Total</span><strong><?= money($total) ?></strong></div>
            <a class="link-arrow" href="cart.php"><i class="fa-solid fa-arrow-left"></i> Edit cart</a>
        </aside>
    </section>
<?php endif; ?>

<?php include __DIR__ . '/partials/footer.php'; ?>
