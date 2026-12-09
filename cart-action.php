<?php
require __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('cart.php');
}

$action = $_POST['action'] ?? '';
$redirectTo = safe_redirect($_POST['redirect'] ?? null, 'cart.php');

switch ($action) {
    case 'add':
        $id = (int) ($_POST['id'] ?? 0);
        $qty = (int) ($_POST['qty'] ?? 1);
        $size = isset($_POST['size']) && $_POST['size'] !== '' ? (string) $_POST['size'] : null;
        $product = product_by_id($id);

        if (!$product) {
            flash('error', 'That product is no longer available.');
        } elseif (cart_add($id, $size, $qty)) {
            flash('success', e($product['name']) . ' was added to your cart.');
        } else {
            flash('error', 'Could not add this product to your cart.');
        }
        break;

    case 'update':
        foreach (($_POST['qty'] ?? []) as $key => $qty) {
            cart_update((string) $key, (int) $qty);
        }
        flash('success', 'Cart updated.');
        break;

    case 'remove':
        $key = (string) ($_POST['key'] ?? '');
        if ($key !== '') {
            cart_remove($key);
            flash('success', 'Item removed from your cart.');
        }
        break;

    case 'clear':
        unset($_SESSION['cart'], $_SESSION['coupon']);
        flash('success', 'Your cart is now empty.');
        break;

    case 'coupon':
        $code = strtoupper(trim((string) ($_POST['code'] ?? '')));
        if ($code === '') {
            unset($_SESSION['coupon']);
            flash('info', 'Coupon removed.');
        } elseif (isset(COUPONS[$code])) {
            $_SESSION['coupon'] = $code;
            flash('success', 'Coupon ' . e($code) . ' applied — ' . COUPONS[$code] . '% off.');
        } else {
            flash('error', 'That coupon code is not valid.');
        }
        break;

    default:
        flash('error', 'Unknown cart action.');
}

redirect($redirectTo);
