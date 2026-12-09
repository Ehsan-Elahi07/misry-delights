</main>

<section class="newsletter" aria-label="Newsletter">
    <div class="newsletter-text">
        <h4>Sign up for newsletters</h4>
        <p>Get e-mail updates about our latest bakes and <span>special offers</span></p>
    </div>
    <form class="newsletter-form" method="post" action="subscribe.php">
        <input type="hidden" name="redirect" value="<?= e(current_url()) ?>">
        <label class="sr-only" for="newsletter-email">Email address</label>
        <input id="newsletter-email" type="email" name="email" placeholder="Your email address" required>
        <button type="submit" class="btn btn-primary">Sign Up</button>
    </form>
</section>

<footer class="site-footer">
    <div class="footer-grid">
        <div class="footer-col">
            <img class="footer-logo" src="img/logo4.png" alt="Misry-Delights">
            <h4>Contact</h4>
            <p><strong>Address:</strong> Hyderi, North Nazimabad, Karachi</p>
            <p><strong>WhatsApp:</strong> 0331 041 5253</p>
            <p><strong>Hours:</strong> 10:00 AM – 10:00 PM, Mon – Sun</p>
            <div class="follow">
                <h4>Follow us</h4>
                <div class="social">
                    <a href="https://www.instagram.com/misrydelights" target="_blank" rel="noopener" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
                    <a href="https://youtube.com/@misrydelights" target="_blank" rel="noopener" aria-label="YouTube"><i class="fa-brands fa-youtube"></i></a>
                    <a href="https://wa.me/923310415253" target="_blank" rel="noopener" aria-label="WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>
                </div>
            </div>
        </div>

        <div class="footer-col">
            <h4>About</h4>
            <a href="about.php">About us</a>
            <a href="contact.php">Delivery information</a>
            <a href="about.php">Privacy policy</a>
            <a href="about.php">Terms &amp; conditions</a>
            <a href="contact.php">Contact us</a>
        </div>

        <div class="footer-col">
            <h4>My Account</h4>
            <a href="cart.php">View cart</a>
            <a href="shop.php">Browse shop</a>
            <a href="contact.php">Track my order</a>
            <a href="contact.php">Help</a>
        </div>

        <div class="footer-col install">
            <h4>Install App</h4>
            <p>From App Store or Google Play</p>
            <div class="row">
                <img src="img/pay/app.jpg" alt="App Store">
                <img src="img/pay/play.jpg" alt="Google Play">
            </div>
            <p>Secured payment gateway</p>
            <img src="img/pay/pay.png" alt="Payment methods">
        </div>
    </div>

    <div class="footer-bottom">
        <p>&copy; 2026 Misry-Delights · Baked with love in Karachi</p>
    </div>
</footer>

<script src="script.js"></script>
</body>
</html>
