<?php
declare(strict_types=1);

session_start();
date_default_timezone_set('Asia/Karachi');

const DB_HOST = '127.0.0.1';
const DB_NAME = 'misry_delights';
const DB_USER = 'root';
const DB_PASS = '';

const SIZE_MULTIPLIERS = ['Half Kg' => 0.6, '1 Kg' => 1.0, '2 Kg' => 1.9];
const COUPONS = ['SWEET10' => 10, 'MISRY5' => 5]; // code => percent off

try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    exit('Database connection failed. Make sure MySQL is running in XAMPP.');
}

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function money(int $amount): string
{
    return 'Rs. ' . number_format($amount);
}

function redirect(string $to): never
{
    header('Location: ' . $to);
    exit;
}

function safe_redirect(?string $to, string $fallback = 'index.php'): string
{
    if (!$to || str_starts_with($to, '//') || str_contains($to, '://') || !str_starts_with($to, '/')) {
        return $fallback;
    }
    return $to;
}

function flash(string $type, string $message): void
{
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

function take_flashes(): array
{
    $flashes = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $flashes;
}

function products(?string $category = null): array
{
    global $pdo;
    if ($category !== null) {
        $stmt = $pdo->prepare('SELECT * FROM products WHERE active = 1 AND category = ? ORDER BY id');
        $stmt->execute([$category]);
        return $stmt->fetchAll();
    }
    return $pdo->query('SELECT * FROM products WHERE active = 1 ORDER BY id')->fetchAll();
}

function product_by_id(int $id): ?array
{
    global $pdo;
    $stmt = $pdo->prepare('SELECT * FROM products WHERE id = ? AND active = 1');
    $stmt->execute([$id]);
    return $stmt->fetch() ?: null;
}

function size_price(int $basePrice, ?string $size): int
{
    if ($size === null || !isset(SIZE_MULTIPLIERS[$size])) {
        return $basePrice;
    }
    return (int) (round($basePrice * SIZE_MULTIPLIERS[$size] / 10) * 10);
}

function cart_key(int $id, ?string $size): string
{
    return $id . '|' . ($size ?? '');
}

function cart_add(int $id, ?string $size, int $qty = 1): bool
{
    $product = product_by_id($id);
    if (!$product) {
        return false;
    }
    $size = $product['has_sizes'] ? $size : null;
    if ($size !== null && !isset(SIZE_MULTIPLIERS[$size])) {
        return false;
    }
    $qty = max(1, min(20, $qty));
    $key = cart_key($id, $size);
    $_SESSION['cart'][$key] = [
        'id' => $id,
        'size' => $size,
        'qty' => min(20, ($_SESSION['cart'][$key]['qty'] ?? 0) + $qty),
    ];
    return true;
}

function cart_update(string $key, int $qty): void
{
    if (!isset($_SESSION['cart'][$key])) {
        return;
    }
    if ($qty <= 0) {
        unset($_SESSION['cart'][$key]);
        return;
    }
    $_SESSION['cart'][$key]['qty'] = min(20, $qty);
}

function cart_remove(string $key): void
{
    unset($_SESSION['cart'][$key]);
}

function cart_items(): array
{
    $items = [];
    foreach ($_SESSION['cart'] ?? [] as $key => $line) {
        $product = product_by_id((int) $line['id']);
        if (!$product) {
            unset($_SESSION['cart'][$key]);
            continue;
        }
        $size = $product['has_sizes'] ? $line['size'] : null;
        $unit = size_price((int) $product['price'], $size);
        $items[] = [
            'key' => $key,
            'product' => $product,
            'size' => $size,
            'qty' => (int) $line['qty'],
            'unit_price' => $unit,
            'line_total' => $unit * (int) $line['qty'],
        ];
    }
    return $items;
}

function cart_count(): int
{
    return array_sum(array_map(fn ($line) => (int) $line['qty'], $_SESSION['cart'] ?? []));
}

function cart_subtotal(): int
{
    return array_sum(array_column(cart_items(), 'line_total'));
}

function coupon_percent(): int
{
    $code = $_SESSION['coupon'] ?? null;
    return $code !== null ? (COUPONS[$code] ?? 0) : 0;
}

function cart_discount(): int
{
    return (int) round(cart_subtotal() * coupon_percent() / 100);
}

function current_url(): string
{
    return $_SERVER['REQUEST_URI'] ?? '/index.php';
}
