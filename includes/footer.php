<footer class="site-footer">
    <section class="newsletter-band">
        <div class="container newsletter-grid">
            <div>
                <p class="kicker">Sign up now</p>
                <h2>Notifications you will actually want.</h2>
            </div>
            <form class="newsletter-form" action="contact.php" method="post">
                <label class="sr-only" for="newsletter-email">Email address</label>
                <input id="newsletter-email" name="email" type="email" placeholder="Email address">
                <button class="btn" type="submit">Sign up</button>
            </form>
        </div>
    </section>

    <div class="container footer-grid">
        <div>
            <a class="footer-logo" href="index.php">VELVET VOGUE</a>
            <p>Active and lifestyle wear for everyday movement.</p>
        </div>
        <div>
            <h3>Shop</h3>
            <a href="category.php?category=men">Men</a>
            <a href="category.php?category=women">Women</a>
            <a href="category.php?category=accessories">Accessories</a>
            <a href="shop.php">New Arrivals</a>
        </div>
        <div>
            <h3>Information</h3>
            <a href="contact.php">Contact Us</a>
            <a href="orders.php">Orders</a>
            <a href="account.php">Account</a>
            <a href="checkout.php">Checkout</a>
        </div>
        <div>
            <h3>Be better everyday</h3>
            <p>Fresh drops, performance layers, and essentials built for movement.</p>
        </div>
    </div>
    <div class="footer-bottom">
        <p>&copy; <?php echo date('Y'); ?> Velvet Vogue. All rights reserved.</p>
    </div>
</footer>

<script src="assets/js/main.js"></script>
</body>
</html>
