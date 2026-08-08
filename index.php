<?php
$pageTitle = 'Home';
include 'includes/header.php';
include 'includes/navbar.php';
?>

<main>
    <section class="hero commerce-hero">
        <div class="hero-media"></div>
        <div class="hero-overlay container">
            <p class="kicker">New collection online</p>
            <h1>Active fits. Street-ready energy.</h1>
            <div class="hero-actions">
                <a class="btn btn-light" href="category.php?category=men">Shop Men</a>
                <a class="btn btn-light" href="category.php?category=women">Shop Women</a>
            </div>
        </div>
    </section>

    <section class="section product-drop">
        <div class="container section-heading split-heading">
            <div>
                <p class="kicker">Shop the latest styles</p>
                <h2>New arrivals</h2>
            </div>
            <a class="text-link" href="shop.php">Shop all</a>
        </div>
        <div class="container product-grid product-grid-wide">
            <article class="product-card">
                <a href="product.php" class="product-image product-jacket"><span>New</span></a>
                <div class="product-content">
                    <p>Halo Track Jacket Jet Black</p>
                    <strong>LKR 9,450.00</strong>
                </div>
            </article>
            <article class="product-card">
                <a href="product.php" class="product-image product-tee-red"><span>New</span></a>
                <div class="product-content">
                    <p>Stride-X Active Tee Blaze Red</p>
                    <strong>LKR 5,450.00</strong>
                </div>
            </article>
            <article class="product-card">
                <a href="product.php" class="product-image product-legging"></a>
                <div class="product-content">
                    <p>D'Falt Seamless Legging Jet Black</p>
                    <strong>LKR 6,450.00</strong>
                </div>
            </article>
            <article class="product-card">
                <a href="product.php" class="product-image product-tank"></a>
                <div class="product-content">
                    <p>MatchDay Crew Tank Charcoal Grey</p>
                    <strong>LKR 4,650.00</strong>
                </div>
            </article>
        </div>
    </section>

    <section class="section category-section">
    <div class="container section-heading">
        <p class="kicker">Build your style</p>
        <h2>Shop by category</h2>
    </div>

    <div class="container tile-grid">

        <a class="image-tile" href="category.php?category=women">
            <img 
                src="assets/images/categories/women.jpg" 
                alt="Women's activewear collection"
            >
            <span>Women</span>
        </a>

        <a class="image-tile" href="category.php?category=men">
            <img 
                src="assets/images/categories/men.jpg" 
                alt="Men's activewear collection"
            >
            <span>Men</span>
        </a>

        <a class="image-tile" href="category.php?category=accessories">
            <img 
                src="assets/images/categories/accessories.jpg" 
                alt="Accessories collection"
            >
            <span>Accessories</span>
        </a>

    </div>
</section>

    <section class="section activity-section">
        <div class="container section-heading split-heading">
            <div>
                <p class="kicker">Shop by activity</p>
                <h2>Choose your movement</h2>
            </div>
            <div class="segment-control" aria-label="Audience">
                <a class="active" href="category.php?category=men">Mens</a>
                <a href="category.php?category=women">Womens</a>
            </div>
        </div>
        <div class="container activity-grid">
            <a href="category.php?activity=lifting">Lifting</a>
            <a href="category.php?activity=running">Running</a>
            <a href="category.php?activity=rest-day">Rest Day</a>
            <a href="category.php?activity=casual">Casual</a>
        </div>
    </section>

    <section class="section accessories-section">
        <div class="container section-heading split-heading">
            <div>
                <p class="kicker">Complete the fit</p>
                <h2>Accessories</h2>
            </div>
            <a class="text-link" href="category.php?category=accessories">Shop all</a>
        </div>
        <div class="container product-grid">
            <article class="product-card">
                <a href="product.php" class="product-image product-shoe"></a>
                <div class="product-content">
                    <p>Phantom X Sheer White</p>
                    <strong>LKR 15,500.00</strong>
                </div>
            </article>
            <article class="product-card">
                <a href="product.php" class="product-image product-cap"></a>
                <div class="product-content">
                    <p>Aero Cap Navy</p>
                    <strong>LKR 3,650.00</strong>
                </div>
            </article>
            <article class="product-card">
                <a href="product.php" class="product-image product-bag"></a>
                <div class="product-content">
                    <p>Core Gym Bag Black</p>
                    <strong>LKR 7,250.00</strong>
                </div>
            </article>
            <article class="product-card">
                <a href="product.php" class="product-image product-bottle"></a>
                <div class="product-content">
                    <p>Steel Training Bottle</p>
                    <strong>LKR 2,950.00</strong>
                </div>
            </article>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
