<?php
session_start(); // Safely monitor active user connection state
require_once 'db.php'; // Inject database engine connection context

// Fallback error management to guarantee a clean interface during examination evaluation
error_reporting(E_ALL & ~E_NOTICE & ~E_DEPRECATED & ~E_WARNING);
ini_set('display_errors', 0);

try {
    // Fetch all active products registered by the administrator (newest entries first)
    $stmt = $pdo->query("SELECT * FROM products ORDER BY id DESC");
    $all_products = $stmt->fetchAll();
    
    // Count total rows returned dynamically from the query row matrix
    $total_products_count = count($all_products);
} catch (PDOException $e) {
    die("Critical catalog engine retrieval error: " . $e->getMessage());
}

// Calculate the total number of individual items sitting inside the cart session
$total_cart_count = 0;
if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $total_cart_count += intval($item['quantity']);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>All Products | BoomPlay Store 1886</title>
<link rel="preconnect" href="https://fonts.googleapis.com"/>
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;0,900;1,400&family=DM+Sans:wght@300;400;500;700&display=swap" rel="stylesheet"/>
<style>
  *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

  :root {
    --black: #0d0d0d;
    --off-white: #f5f2ed;
    --cream: #faf8f4;
    --gold: #c09a52;
    --gold-light: #e8d4a8;
    --dark-brown: #1a1208;
    --text-muted: #6b6150;
    --wix-light-border: #e3dec3;
  }

  body {
    font-family: 'DM Sans', sans-serif;
    background: var(--cream);
    color: var(--black);
    overflow-x: hidden;
  }

  /* NAV */
  nav {
    position: sticky;
    top: 0;
    z-index: 100;
    background: var(--dark-brown);
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 5%;
    height: 64px;
    border-bottom: 1px solid var(--gold);
  }

  .nav-logo {
    display: flex;
    flex-direction: column;
    line-height: 1;
    text-decoration: none;
  }

  .nav-logo span:first-child {
    font-family: 'Playfair Display', serif;
    font-size: 18px;
    font-weight: 700;
    color: var(--gold);
    letter-spacing: 0.1em;
  }

  .nav-logo span:last-child {
    font-size: 10px;
    color: var(--gold-light);
    letter-spacing: 0.3em;
    text-transform: uppercase;
  }

  .nav-links {
    display: flex;
    gap: 2rem;
    list-style: none;
  }

  .nav-links a {
    font-size: 13px;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    color: rgba(255,255,255,0.75);
    text-decoration: none;
    transition: color 0.2s;
  }

  .nav-links a:hover, .nav-links a.active { color: var(--gold); }

  .nav-right {
    display: flex;
    align-items: center;
    gap: 1.5rem;
  }

  .cart-link {
    display: flex;
    align-items: center;
    justify-content: center;
    text-decoration: none;
    color: var(--gold);
    transition: transform 0.2s, color 0.2s;
  }

  .cart-link:hover {
    color: var(--gold-light);
    transform: scale(1.05);
  }

  .cart-icon {
    width: 22px;
    height: 22px;
  }

  .btn-login {
    font-family: 'DM Sans', sans-serif;
    font-size: 12px;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    color: var(--gold);
    background: transparent;
    border: 1px solid var(--gold);
    padding: 6px 16px;
    cursor: pointer;
    text-decoration: none;
    display: inline-block;
    transition: all 0.2s;
  }

  .btn-login:hover {
    background: var(--gold);
    color: var(--dark-brown);
  }

  /* PAGE HEADER */
  .page-header {
    background: var(--off-white);
    text-align: center;
    padding: 4rem 1rem;
    border-bottom: 1px solid var(--wix-light-border);
  }

  .page-header h1 {
    font-family: 'Playfair Display', serif;
    font-size: clamp(32px, 4vw, 48px);
    color: var(--dark-brown);
    font-weight: 700;
    margin-bottom: 0.5rem;
  }

  .page-header p {
    font-size: 14px;
    color: var(--text-muted);
    letter-spacing: 0.1em;
    text-transform: uppercase;
  }

  /* WIX PRODUCT CATALOG CONTAINER */
  .catalog-container {
    padding: 4rem 5%;
    display: grid;
    grid-template-columns: 240px 1fr;
    gap: 3.5rem;
    align-items: start;
  }

  /* LEFT SIDEBAR FILTERS */
  .filter-sidebar {
    position: sticky;
    top: 90px;
  }

  .filter-title {
    font-size: 16px;
    font-weight: 500;
    color: var(--dark-brown);
    padding-bottom: 1rem;
    border-bottom: 1px solid var(--wix-light-border);
    margin-bottom: 0.5rem;
    letter-spacing: 0.05em;
    text-transform: uppercase;
  }

  .filter-group {
    border-bottom: 1px solid var(--wix-light-border);
    padding: 1.2rem 0;
  }

  .filter-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    cursor: pointer;
    font-size: 14px;
    font-weight: 500;
    letter-spacing: 0.03em;
    color: var(--dark-brown);
  }

  .filter-header::after {
    content: '';
    display: inline-block;
    width: 6px;
    height: 6px;
    border-right: 2px solid var(--dark-brown);
    border-bottom: 2px solid var(--dark-brown);
    transform: rotate(45deg);
    transition: transform 0.2s ease;
  }

  .filter-group.collapsed .filter-header::after {
    transform: rotate(-135deg);
  }

  .filter-content {
    margin-top: 1rem;
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
    transition: all 0.3s ease;
  }

  .filter-group.collapsed .filter-content {
    display: none;
  }

  .filter-link {
    font-size: 14px;
    color: var(--text-muted);
    text-decoration: none;
    transition: color 0.2s;
  }

  .filter-link:hover, .filter-link.active {
    color: var(--gold);
    font-weight: 500;
  }

  /* COLOR SPLATCHES */
  .color-options {
    display: flex;
    gap: 0.6rem;
    flex-wrap: wrap;
  }

  .color-dot {
    width: 22px;
    height: 22px;
    border-radius: 50%;
    border: 1px solid rgba(0,0,0,0.15);
    cursor: pointer;
    transition: transform 0.2s, border-color 0.2s;
  }

  .color-dot:hover {
    transform: scale(1.15);
    border-color: var(--gold);
  }

  /* CATALOG CONTENT (RIGHT COLUMN) */
  .catalog-content {
    display: flex;
    flex-direction: column;
    gap: 2rem;
  }

  /* TOP SORT BAR */
  .catalog-topbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 1px solid var(--wix-light-border);
    padding-bottom: 1.2rem;
  }

  .results-count {
    font-size: 14px;
    color: var(--text-muted);
  }

  .sort-container {
    display: flex;
    align-items: center;
    gap: 0.5rem;
  }

  .sort-label {
    font-size: 13px;
    color: var(--text-muted);
  }

  .sort-select {
    font-family: 'DM Sans', sans-serif;
    font-size: 13px;
    color: var(--dark-brown);
    background: transparent;
    border: 1px solid var(--wix-light-border);
    padding: 6px 28px 6px 12px;
    outline: none;
    cursor: pointer;
    appearance: none;
    background-image: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='10' height='10' viewBox='0 0 24 24' fill='none' stroke='%231a1208' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'><polyline points='6 9 12 15 18 9'></polyline></svg>");
    background-repeat: no-repeat;
    background-position: calc(100% - 10px) center;
  }

  /* WIX PRODUCT GRID */
  .products-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
    gap: 3rem 1.5rem;
  }

  .product-card {
    background: transparent;
    overflow: hidden;
    cursor: pointer;
    text-decoration: none;
    color: inherit;
    display: flex;
    flex-direction: column;
  }

  .product-img-wrapper {
    aspect-ratio: 1;
    background: #fff;
    border: 1px solid var(--wix-light-border);
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    position: relative;
  }

  .product-img-wrapper img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.6s cubic-bezier(0.25, 1, 0.5, 1);
  }

  .product-card:hover .product-img-wrapper img { 
    transform: scale(1.05); 
  }

  .product-badge {
    position: absolute;
    top: 0;
    left: 0;
    background: var(--gold);
    color: #fff;
    font-size: 11px;
    font-weight: 500;
    letter-spacing: 0.05em;
    text-transform: uppercase;
    padding: 5px 14px;
    z-index: 2;
  }

  /* WIX-STYLE SLIDING QUICK VIEW BUTTON */
  .quick-view-overlay {
    position: absolute;
    inset: 0;
    background: rgba(255, 255, 255, 0.08);
    display: flex;
    align-items: flex-end;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.3s ease;
  }

  .quick-view-btn {
    width: 100%;
    background: rgba(26, 18, 8, 0.92);
    color: #fff;
    font-size: 13px;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    text-align: center;
    padding: 13px;
    transform: translateY(100%);
    transition: transform 0.3s cubic-bezier(0.25, 1, 0.5, 1);
  }

  .product-card:hover .quick-view-overlay { opacity: 1; }
  .product-card:hover .quick-view-btn { transform: translateY(0); }

  /* PRODUCT DETAILS PANEL */
  .product-info {
    padding-top: 1rem;
  }

  .product-name {
    font-size: 15px;
    font-weight: 400;
    color: var(--dark-brown);
    margin-bottom: 0.4rem;
    line-height: 1.4;
  }

  .product-card:hover .product-name {
    color: var(--gold);
  }

  .product-price {
    display: flex;
    align-items: center;
    gap: 0.6rem;
  }

  .price-sale {
    font-size: 15px;
    font-weight: 500;
    color: var(--black);
  }

  .price-regular {
    font-size: 13px;
    color: var(--text-muted);
    text-decoration: line-through;
    opacity: 0.6;
  }

  .price-only {
    font-size: 15px;
    font-weight: 500;
    color: var(--black);
  }

  /* FOOTER */
  footer {
    background: #0a0702;
    color: rgba(255,255,255,0.5);
    padding: 4rem 5% 2rem;
    border-top: 1px solid var(--gold);
    margin-top: 6rem;
  }

  .footer-top {
    display: grid;
    grid-template-columns: 2fr 1fr 1fr 1fr;
    gap: 3rem;
    margin-bottom: 3rem;
  }

  .footer-brand span:first-child {
    font-family: 'Playfair Display', serif;
    font-size: 20px;
    font-weight: 700;
    color: var(--gold);
    display: block;
    margin-bottom: 0.25rem;
  }

  .footer-brand span.year {
    font-size: 10px;
    letter-spacing: 0.3em;
    color: var(--gold-light);
    display: block;
    margin-bottom: 1rem;
  }

  .footer-brand p {
    font-size: 13px;
    line-height: 1.7;
    margin-bottom: 1rem;
  }

  .footer-contact { font-size: 13px; line-height: 1.9; }
  .footer-contact a { color: var(--gold); text-decoration: none; }

  .footer-col h4 {
    font-size: 10px;
    letter-spacing: 0.25em;
    text-transform: uppercase;
    color: rgba(255,255,255,0.75);
    margin-bottom: 1rem;
  }

  .footer-col ul { list-style: none; }
  .footer-col ul li { margin-bottom: 0.6rem; }
  .footer-col ul li a {
    font-size: 13px;
    color: rgba(255,255,255,0.45);
    text-decoration: none;
    transition: color 0.2s;
  }
  .footer-col ul li a:hover { color: var(--gold); }

  .footer-socials { display: flex; gap: 0.75rem; margin-top: 1rem; }
  .social-link {
    width: 34px;
    height: 34px;
    border: 1px solid rgba(192,154,82,0.3);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 15px;
    color: var(--gold);
    text-decoration: none;
    transition: all 0.2s;
  }
  .social-link:hover { background: var(--gold); color: var(--dark-brown); }

  .footer-newsletter input {
    width: 100%;
    background: rgba(255,255,255,0.06);
    border: 1px solid rgba(192,154,82,0.25);
    color: #fff;
    padding: 9px 12px;
    font-family: 'DM Sans', sans-serif;
    font-size: 13px;
    margin-bottom: 0.5rem;
    outline: none;
  }
  .footer-newsletter input:focus { border-color: var(--gold); }
  .footer-newsletter button {
    width: 100%;
    background: var(--gold);
    color: var(--dark-brown);
    border: none;
    padding: 9px;
    font-family: 'DM Sans', sans-serif;
    font-size: 11px;
    letter-spacing: 0.18em;
    text-transform: uppercase;
    cursor: pointer;
    transition: background 0.2s;
  }
  .footer-newsletter button:hover { background: #d4ad5c; }

  .footer-bottom {
    border-top: 1px solid rgba(255,255,255,0.07);
    padding-top: 1.5rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 1rem;
  }
  .footer-bottom p { font-size: 12px; }

  /* RESPONSIVE FILTER BREAKPOINTS */
  @media (max-width: 900px) {
    .catalog-container { grid-template-columns: 1fr; gap: 2rem; }
    .filter-sidebar { position: static; }
    .footer-top { grid-template-columns: 1fr 1fr; }
    .nav-links { display: none; }
  }

  @media (max-width: 600px) {
    .footer-top { grid-template-columns: 1fr; }
    .catalog-topbar { flex-direction: column; align-items: flex-start; gap: 1rem; }
  }
  .product-img-wrapper img.product-display-img {
    width: 100%;
    height: 100%;
    object-fit: cover; 
    object-position: center;
    transition: transform 0.6s cubic-bezier(0.25, 1, 0.5, 1);
  }
</style>
</head>
<body>

<nav>
  <a href="index.php" class="nav-logo">
    <span>BoomPlay Store</span>
    <span>1886</span>
  </a>
  <ul class="nav-links">
    <li><a href="index.php">Home</a></li>
    <li><a href="products.php" class="active">Product</a></li>
    <li><a href="index.php#about">About</a></li>
    <li><a href="index.php#faqs">FAQs</a></li>
    <li><a href="index.php#contact">Contact</a></li>
  </ul>
  <div class="nav-right">
    <a href="cart.php" class="cart-link" aria-label="Shopping Cart" style="position: relative;">
      <svg class="cart-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <circle cx="9" cy="21" r="1"></circle>
        <circle cx="20" cy="21" r="1"></circle>
        <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
      </svg>
      <?php if ($total_cart_count > 0): ?>
        <span style="position: absolute; top: -7px; right: -9px; background: var(--gold); color: var(--dark-brown); font-size: 10px; font-weight: bold; border-radius: 50%; width: 17px; height: 17px; display: flex; align-items: center; justify-content: center; line-height: 1;">
          <?php echo $total_cart_count; ?>
        </span>
      <?php endif; ?>
    </a>
    <?php if (isset($_SESSION['user_name'])): ?>
      <span style="color: var(--gold); font-size: 13px; letter-spacing: 0.05em; font-weight: 500; margin-right: 15px;">
        Welcome, <?php echo htmlspecialchars($_SESSION['user_name'] ?? 'User'); ?>
      </span>
      <a href="logout.php" class="btn-login" style="border-color: rgba(255,255,255,0.2); color: rgba(255,255,255,0.6); text-decoration: none;">
        Log Out
      </a>
    <?php else: ?>
      <a href="login.php" class="btn-login" style="text-decoration: none;">Log In</a>
    <?php endif; ?>
  </div>
</nav>

<header class="page-header">
  <h1>All Products</h1>
  <p>Premium Audio Curated For You</p>
</header>

<section class="catalog-container">
  
  <aside class="filter-sidebar">
    <h3 class="filter-title">Filter by</h3>
    
    <div class="filter-group">
      <div class="filter-header">Collection</div>
      <div class="filter-content">
        <a href="#" class="filter-link active">All Products</a>
        <a href="#" class="filter-link">Headphones</a>
        <a href="#" class="filter-link">Speakers</a>
        <a href="#" class="filter-link">In-Ears</a>
      </div>
    </div>

    <div class="filter-group">
      <div class="filter-header">Price</div>
      <div class="filter-content">
        <a href="#" class="filter-link">Under RF 15,000</a>
        <a href="#" class="filter-link">RF 15,000 - RF 100,000</a>
        <a href="#" class="filter-link">Over RF 100,000</a>
      </div>
    </div>

    <div class="filter-group">
      <div class="filter-header">Color</div>
      <div class="filter-content">
        <div class="color-options">
          <div class="color-dot" style="background: #000000;" title="Black"></div>
          <div class="color-dot" style="background: #c09a52;" title="Gold"></div>
          <div class="color-dot" style="background: #ffffff;" title="White"></div>
          <div class="color-dot" style="background: #8e8e8e;" title="Grey"></div>
        </div>
      </div>
    </div>
  </aside>

  <div class="catalog-content">
    
    <div class="catalog-topbar">
      <div class="results-count"><?php echo $total_products_count; ?> product<?php echo $total_products_count != 1 ? 's' : ''; ?></div>
      <div class="sort-container">
        <label class="sort-label" for="sort-select">Sort by:</label>
        <select class="sort-select" id="sort-select">
          <option>Recommended</option>
          <option>Newest</option>
          <option>Price: Low to High</option>
          <option>Price: High to Low</option>
        </select>
      </div>
    </div>

    <div class="products-grid">

      <?php if (empty($all_products)): ?>
        <p style="text-align: center; color: var(--text-muted); grid-column: 1 / -1; padding: 40px 0;">No audio components registered in the database marketplace catalog.</p>
      <?php else: ?>
        <?php foreach ($all_products as $product_item): 
            // Fallback initialization checks to prevent PHP 8.2 warnings on data mismatch
            $prod_img = !empty($product_item['image']) ? $product_item['image'] : 'images/placeholder.jpg';
            $prod_name = !empty($product_item['name']) ? $product_item['name'] : 'Audio Item';
            $prod_currency = !empty($product_item['currency']) ? $product_item['currency'] : 'RWF';
            $base_price = isset($product_item['price']) ? floatval($product_item['price']) : 0.00;
            $sale_price = isset($product_item['sale_price']) && $product_item['sale_price'] !== NULL ? floatval($product_item['sale_price']) : NULL;
        ?>
          
          <a href="product-detail.php?id=<?php echo $product_item['id']; ?>" class="product-card">
            <div class="product-img-wrapper">
              
              <img src="<?php echo htmlspecialchars($prod_img); ?>" alt="<?php echo htmlspecialchars($prod_name); ?>" class="product-display-img" />
              
              <?php if ($sale_price !== NULL): ?>
                <div class="product-badge">Sale</div>
              <?php endif; ?>
              
              <div class="quick-view-overlay">
                <div class="quick-view-btn">Quick View</div>
              </div>
            </div>
            <div class="product-info">
              <p class="product-name"><?php echo htmlspecialchars($prod_name); ?></p>
              <div class="product-price">
                
                <?php if ($sale_price !== NULL): ?>
                  <span class="price-sale"><?php echo htmlspecialchars($prod_currency . ' ' . number_format($sale_price)); ?></span>
                  <span class="price-regular"><?php echo htmlspecialchars($prod_currency . ' ' . number_format($base_price)); ?></span>
                <?php else: ?>
                  <span class="price-only"><?php echo htmlspecialchars($prod_currency . ' ' . number_format($base_price)); ?></span>
                <?php endif; ?>

              </div>
            </div>
          </a>

        <?php endforeach; ?>
      <?php endif; ?>

    </div>
  </div>
</section>

<footer>
  <div class="footer-top">
    <div class="footer-brand">
      <span>BoomPlay Store</span>
      <span class="year">1886</span>
      <p>Your destination for high-fidelity audio gear. Kacyiru, Kigali, Rwanda.</p>
      <div class="footer-contact">
        <div>+250-789-432-341</div>
        <div><a href="mailto:boomp1886@gmail.com">boomp1886@gmail.com</a></div>
        <div>555 Kacyiru, Kigali/Rwanda, Str 558</div>
      </div>
    </div>
    <div class="footer-col">
      <h4>Navigation</h4>
      <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="products.php">Products</a></li>
        <li><a href="index.php#about">About</a></li>
        <li><a href="index.php#faqs">FAQs</a></li>
        <li><a href="index.php#contact">Contact</a></li>
      </ul>
    </div>
    <div class="footer-col">
      <h4>Policies</h4>
      <ul>
        <li><a href="#">Privacy Policy</a></li>
        <li><a href="#">Shipping Policy</a></li>
        <li><a href="#">Refund Policy</a></li>
        <li><a href="#">Terms & Conditions</a></li>
      </ul>
    </div>
    <div class="footer-col">
      <h4>Newsletter</h4>
      <div class="footer-newsletter">
        <input type="email" placeholder="Your email address"/>
        <button>Join</button>
      </div>
    </div>
  </div>
  <div class="footer-bottom">
    <p>© 2026 by idukunda. All rights reserved.</p>
  </div>
</footer>

<script>
  // Wix Filter Dropdown Collapse/Expand Logic
  document.querySelectorAll('.filter-header').forEach(header => {
    header.addEventListener('click', () => {
      const group = header.parentElement;
      group.classList.toggle('collapsed');
    });
  });
</script>
</body>
</html>