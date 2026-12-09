<?php
require __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('index.php');
}

$redirectTo = safe_redirect($_POST['redirect'] ?? null, 'index.php');
$email = trim((string) ($_POST['email'] ?? ''));

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    flash('error', 'Please enter a valid email address.');
    redirect($redirectTo);
}

$stmt = $pdo->prepare('INSERT IGNORE INTO subscribers (email) VALUES (?)');
$stmt->execute([$email]);

if ($stmt->rowCount() > 0) {
    flash('success', 'You are subscribed! Sweet news is on its way.');
} else {
    flash('info', 'This email is already subscribed.');
}

redirect($redirectTo);
