<?php
session_start(); 
require_once 'db.php'; // Inject database engine connection context

try {
    // Fetch the 4 latest products uploaded to the database to act as featured arrivals
    $stmt = $pdo->query("SELECT * FROM products ORDER BY id DESC LIMIT 4");
    $featured_products = $stmt->fetchAll();
} catch (PDOException $e) {
    die("Critical catalog engine homepage retrieval error: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>BoomPlay Store | 1886</title>
<link rel="preconnect" href="https://fonts.googleapis.com"/>
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet"/>
<link rel="stylesheet" href="style.css">
</head>
<body>

<nav id="home">
  <a href="index.php" class="nav-logo" style="text-decoration: none;">
    <span>BoomPlay Store</span>
    <span>1886</span>
  </a>
  <ul class="nav-links">
    <li><a href="index.php">Home</a></li>
    <li><a href="products.php">Product</a></li>
    <li><a href="index.php#about">About</a></li>
    <li><a href="index.php#faqs">FAQs</a></li>
    <li><a href="index.php#contact">Contact</a></li>
  </ul>
  
  <div class="nav-right">
   <?php
// Calculate the total number of individual items sitting inside the cart session
$total_cart_count = 0;
if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $total_cart_count += intval($item['quantity']);
    }
}
?>

<a href="cart.php" class="cart-link" aria-label="Shopping Cart" style="position: relative; display: flex; align-items: center;">
  <svg class="cart-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
    <circle cx="9" cy="21" r="1"></circle>
    <circle cx="20" cy="21" r="1"></circle>
    <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
  </svg>
  
  <?php if ($total_cart_count > 0): ?>
    <span class="cart-badge" style="
      position: absolute;
      top: -8px;
      right: -10px;
      background: var(--gold);
      color: var(--dark-brown);
      font-size: 10px;
      font-weight: bold;
      border-radius: 50%;
      width: 18px;
      height: 18px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: 'DM Sans', sans-serif;
      line-height: 1;
    ">
      <?php echo $total_cart_count; ?>
    </span>
  <?php endif; ?>
</a>
    <?php if (isset($_SESSION['user_name'])): ?>
      <span style="color: var(--gold); font-size: 13px; letter-spacing: 0.05em; font-weight: 500; margin-right: 10px;">
        Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>
      </span>
      <a href="logout.php" class="btn-login" style="border-color: rgba(255,255,255,0.2); color: rgba(255,255,255,0.6); text-decoration: none;">
        Log Out
      </a>
    <?php else: ?>
      <a href="login.php" class="btn-login" style="text-decoration: none;">Log In</a>
    <?php endif; ?>
  </div>
</nav>

<section class="hero">
  <div class="hero-bg"></div>
  <div class="hero-gradient"></div>
  <div class="hero-content">
    <p class="hero-eyebrow">Welcome to BoomPlay 1886 Store</p>
    <h1>Discover<br/><em>True Sound</em></h1>
    <p class="hero-sub">The leading audio gear tailored for every music lover — from audiophiles to casual listeners.</p>
    <a href="products.php" class="btn-primary">Shop Now</a>
  </div>
</section>

<section class="about" id="about">
  <div class="about-image">
    <img src="https://static.wixstatic.com/media/88aac0_65f991c35a364625b2e3a1873757b476~mv2.png" alt="BoomPlay audio gear" loading="lazy"/>
  </div>
  <div class="about-text">
    <p class="section-label">Our Story</p>
    <h2>About Us</h2>
    <div class="about-card">
      <h3>Our Mission</h3>
      <p>At BoomPlay 1886 Store, we are passionate about delivering the best audio experience. Our collection of high-fidelity headphones and audio gear caters to both audiophiles and casual listeners, ensuring everyone finds their perfect match.</p>
    </div>
    <div class="about-card">
      <h3>Our Vision</h3>
      <p>We aim to revolutionize the way people perceive sound by providing top-quality audio products that elevate listening experiences to new heights.</p>
    </div>
  </div>
</section>

<section class="products" id="products">
  <div class="section-header">
    <p>New Arrivals</p>
    <h2>Fresh Sounds</h2>
  </div>
  
  <div class="products-grid">

    <?php if (empty($featured_products)): ?>
      <p style="text-align: center; color: var(--text-muted); grid-column: 1 / -1; padding: 40px 0;">No new audio arrivals found in the catalog database grid.</p>
    <?php else: ?>
      <?php foreach ($featured_products as $prod_item): ?>
        
        <div class="product-card">
          <div class="product-img">
            <a href="product-detail.php?id=<?php echo $prod_item['id']; ?>">
              <img src="<?php echo htmlspecialchars($prod_item['image_path']); ?>" alt="<?php echo htmlspecialchars($prod_item['name']); ?>" />
              
              <?php if (!empty($prod_item['regular_price'])): ?>
                <div class="product-badge">Sale</div>
              <?php endif; ?>
              
              <div class="quick-view">Quick View</div>
            </a>
          </div>
          <div class="product-info">
            <p class="product-name">
              <a href="product-detail.php?id=<?php echo $prod_item['id']; ?>" style="text-decoration: none; color: inherit;">
                <?php echo htmlspecialchars($prod_item['name']); ?>
              </a>
            </p>
            <div class="product-price">
              <?php if (!empty($prod_item['regular_price'])): ?>
                <span class="price-sale"><?php echo htmlspecialchars($prod_item['currency'] . ' ' . number_format($prod_item['sale_price'])); ?></span>
                <span class="price-regular"><?php echo htmlspecialchars($prod_item['currency'] . ' ' . number_format($prod_item['regular_price'])); ?></span>
              <?php else: ?>
                <span class="price-only"><?php echo htmlspecialchars($prod_item['currency'] . ' ' . number_format($prod_item['sale_price'])); ?></span>
              <?php endif; ?>
            </div>
          </div>
        </div>

      <?php endforeach; ?>
    <?php endif; ?>

  </div>
</section>

<section class="why-us">
  <div class="section-header">
    <p>Why Us?</p>
    <h2>Our Offerings</h2>
  </div>
  <p class="why-sub">We stand out for our commitment to quality and innovation in every product we carry.</p>
  <div class="why-grid">
    <div class="why-card">
      <div class="why-icon">◈</div>
      <h3>Wide Product Range</h3>
      <p>Explore a diverse selection of noise-cancelling headphones, premium in-ear monitors, and Bluetooth speakers.</p>
    </div>
    <div class="why-card">
      <div class="why-icon">◎</div>
      <h3>Hands-On Experience</h3>
      <p>Engage in sound demos and hands-on testing to find the perfect audio gear for your preferences.</p>
    </div>
    <div class="why-card">
      <div class="why-icon">◇</div>
      <h3>Expert Guidance</h3>
      <p>Our knowledgeable staff provides detailed insights into audio technology, ensuring you make an informed choice.</p>
    </div>
    <div class="why-card">
      <div class="why-icon">✦</div>
      <h3>Unique Projects</h3>
      <p>Experience our curated sound setups designed for special events like music festivals.</p>
    </div>
  </div>
  <div class="why-cta">
    <a href="products.php" class="btn-outline">Learn More</a>
  </div>
</section>

<section class="faqs" id="faqs">
  <div class="faqs-left">
    <p class="section-label">Common Questions Answered</p>
    <h2>FAQs</h2>
    <p>Get answers to some frequently asked questions about our products and services.</p>
  </div>
  <div>
    <div class="faq-item">
      <div class="faq-question">Sound Quality</div>
      <p class="faq-answer">Our products are engineered to deliver superior sound quality, providing an unmatched listening experience.</p>
    </div>
    <div class="faq-item">
      <div class="faq-question">Returns and Exchanges</div>
      <p class="faq-answer">Learn about our policies and procedures for returns and exchanges to ensure a smooth customer experience.</p>
    </div>
    <div class="faq-item">
      <div class="faq-question">Product Warranty</div>
      <p class="faq-answer">Discover the details of our product warranty and how we support our customers post-purchase.</p>
    </div>
  </div>
</section>

<section class="promo">
  <div class="promo-bg"></div>
  <div class="promo-content">
    <p class="promo-eyebrow">Limited Time Offers</p>
    <h2>Special Promotions</h2>
    <p>Exclusive deals on our top audio gear — for a limited time only.</p>
    <a href="#products" class="btn-primary">Shop Now</a>
  </div>
</section>

<footer id="contact">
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
      <div class="footer-socials">
        <a href="https://instagram.com/wix" class="social-link" aria-label="Instagram">&#9674;</a>
        <a href="https://facebook.com/wix" class="social-link" aria-label="Facebook">f</a>
        <a href="https://twitter.com/wix" class="social-link" aria-label="Twitter">𝕏</a>
      </div>
    </div>
    <div class="footer-col">
      <h4>Navigation</h4>
      <ul>
        <li><a href="#home">Home</a></li>
        <li><a href="#products">Products</a></li>
        <li><a href="#about">About</a></li>
        <li><a href="#faqs">FAQs</a></li>
        <li><a href="#contact">Contact</a></li>
      </ul>
    </div>
    <div class="footer-col">
      <h4>Policies</h4>
      <ul>
        <li><a href="#">Privacy Policy</a></li>
        <li><a href="#">Shipping Policy</a></li>
        <li><a href="#">Refund Policy</a></li>
        <li><a href="#">Terms & Conditions</a></li>
        <li><a href="#">Accessibility</a></li>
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
    <div class="footer-links">
      <a href="#">Privacy Policy</a>
      <a href="#">Terms</a>
      <a href="#">Accessibility</a>
    </div>
  </div>
</footer>

<script>
  document.querySelectorAll('.faq-question').forEach(q => {
    q.addEventListener('click', () => {
      const ans = q.nextElementSibling;
      ans.style.display = ans.style.display === 'none' ? '' : 'none';
      q.style.setProperty('--after-content', ans.style.display === 'none' ? "'+'" : "'-'");
    });
  });
</script>
</body>
</html>