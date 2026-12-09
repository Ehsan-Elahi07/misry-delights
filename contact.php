<?php
require __DIR__ . '/config.php';

$page = 'contact';
$title = 'Contact — Misry-Delights';

$errors = [];
$old = ['name' => '', 'email' => '', 'subject' => '', 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($old as $field => $_) {
        $old[$field] = trim((string) ($_POST[$field] ?? ''));
    }

    if (mb_strlen($old['name']) < 2) {
        $errors['name'] = 'Please tell us your name.';
    }
    if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid email address.';
    }
    if (mb_strlen($old['message']) < 10) {
        $errors['message'] = 'Please write a slightly longer message.';
    }

    if (!$errors) {
        $stmt = $pdo->prepare('INSERT INTO messages (name, email, subject, message) VALUES (?, ?, ?, ?)');
        $stmt->execute([
            $old['name'],
            $old['email'],
            $old['subject'] !== '' ? $old['subject'] : null,
            $old['message'],
        ]);
        flash('success', 'Thanks for reaching out! We will reply soon.');
        redirect('contact.php');
    }
}

include __DIR__ . '/partials/header.php';
?>

<section class="page-header page-header--contact">
    <h2>#ContactUs</h2>
    <p>We are here to make your celebrations sweeter!</p>
</section>

<section class="section contact-details">
    <div class="details">
        <span class="eyebrow">Get in touch</span>
        <h2>Visit our bakery in Karachi</h2>
        <h3>Misry-Delights Bakery</h3>
        <ul>
            <li><i class="fa-solid fa-location-dot"></i><p>Hyderi, North Nazimabad, Karachi, Pakistan</p></li>
            <li><i class="fa-solid fa-envelope"></i><p>Misrydelight@gmail.com</p></li>
            <li><i class="fa-solid fa-phone"></i><p>0331 041 5253</p></li>
            <li><i class="fa-solid fa-clock"></i><p>Monday – Sunday: 10:00 AM – 10:00 PM</p></li>
        </ul>
        <a class="btn btn-outline" href="https://wa.me/923310415253" target="_blank" rel="noopener">
            <i class="fa-brands fa-whatsapp"></i> Chat on WhatsApp
        </a>
    </div>
    <div class="map">
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d28947.953527839178!2d67.03261104999997!3d24.91522924999999!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3eb33fbd469d9bcd%3A0x749325c6e39952f3!2sNazimabad%2C%20Karachi%2C%20Pakistan!5e0!3m2!1sen!2s!4v1796566713166!5m2!1sen!2s"
                width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"
                title="Misry-Delights location map"></iframe>
    </div>
</section>

<section class="section">
    <form class="contact-form" method="post" action="contact.php" novalidate>
        <span class="eyebrow">Leave a message</span>
        <h2>We'd love to hear from you!</h2>

        <div class="form-row">
            <label for="name">Your name *</label>
            <input id="name" type="text" name="name" value="<?= e($old['name']) ?>" placeholder="Your name" required>
            <?php if (isset($errors['name'])): ?><small class="field-error"><?= e($errors['name']) ?></small><?php endif; ?>
        </div>

        <div class="form-row two-col">
            <div>
                <label for="contact-email">Email *</label>
                <input id="contact-email" type="email" name="email" value="<?= e($old['email']) ?>" placeholder="you@example.com" required>
                <?php if (isset($errors['email'])): ?><small class="field-error"><?= e($errors['email']) ?></small><?php endif; ?>
            </div>
            <div>
                <label for="subject">Subject</label>
                <input id="subject" type="text" name="subject" value="<?= e($old['subject']) ?>" placeholder="How can we help?">
            </div>
        </div>

        <div class="form-row">
            <label for="message">Message *</label>
            <textarea id="message" name="message" rows="6" placeholder="Tell us about your order or occasion" required><?= e($old['message']) ?></textarea>
            <?php if (isset($errors['message'])): ?><small class="field-error"><?= e($errors['message']) ?></small><?php endif; ?>
        </div>

        <button class="btn btn-primary" type="submit"><i class="fa-solid fa-paper-plane"></i> Send Message</button>
    </form>
</section>

<?php include __DIR__ . '/partials/footer.php'; ?>
