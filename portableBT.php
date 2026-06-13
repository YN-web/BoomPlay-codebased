<?php
session_start(); // Safely monitor user login state context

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
<title>Portable Bluetooth Speaker | BoomPlay Store 1886</title>
<link rel="preconnect" href="https://fonts.googleapis.com"/>
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;0,900;1,400&family=DM+Sans:wght@300;400;500;700&display=swap" rel="stylesheet"/>
<link rel="stylesheet" href="item-css.css">
<style>
  /* Ensuring consistency for the dynamic header counter badge */
  .cart-link {
    display: flex;
    align-items: center;
    justify-content: center;
    text-decoration: none;
    color: var(--gold, #c09a52);
    transition: transform 0.2s, color 0.2s;
  }
  .cart-icon {
    width: 22px;
    height: 22px;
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
    <li><a href="products.php">Product</a></li>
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
        <span style="position: absolute; top: -7px; right: -9px; background: var(--gold, #c09a52); color: var(--dark-brown, #1a1208); font-size: 10px; font-weight: bold; border-radius: 50%; width: 17px; height: 17px; display: flex; align-items: center; justify-content: center; line-height: 1;">
          <?php echo $total_cart_count; ?>
        </span>
      <?php endif; ?>
    </a>
    <?php if (isset($_SESSION['user_name'])): ?>
      <span style="color: var(--gold); font-size: 13px; letter-spacing: 0.05em; font-weight: 500; margin-right: 15px;">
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

<div class="breadcrumbs">
  <a href="index.php">Home</a><span>/</span>
  <a href="products.php">All Products</a><span>/</span>
  <span>Portable Bluetooth Speaker</span>
</div>

<section class="product-container">
  
  <div class="product-gallery">
    <div class="main-image-box">
      <span class="product-badge">Sale</span>
      <img src="images/Portable Bluetooth Speaker.jpg" alt="Portable Bluetooth Speaker" />
    </div>
  </div>

  <div class="product-details-panel">
    <h1 class="detail-title">Portable Bluetooth Speaker</h1>
    <div class="detail-sku">SKU: BP-1886-PBT</div>
    
    <div class="detail-price">
      <span class="price-only" style="font-size: 22px; font-weight: 500; color: var(--black);">RF 110,000</span>
    </div>

    <form id="cart-form" action="cart_action.php" method="POST">
      <input type="hidden" name="action" value="add">
      <input type="hidden" name="product_id" value="4"> <input type="hidden" name="quantity" id="hidden-qty" value="1">

      <div class="product-options-wrapper">
        <div class="option-label">Quantity</div>
        <div class="quantity-selector">
          <button type="button" class="qty-btn" id="qty-minus">−</button>
          <input type="number" class="qty-input" id="qty-val" value="1" min="1" readonly/>
          <button type="button" class="qty-btn" id="qty-plus">+</button>
        </div>

        <button type="submit" class="btn-add-to-cart">Add to Cart</button>
        <button type="button" class="btn-buy-now" onclick="buyNowShortcut()">Buy Now</button>
      </div>
    </form>

    <div class="info-accordion">
      <div class="accordion-item">
        <div class="accordion-trigger">Product Info</div>
        <div class="accordion-panel">
          <p>Engineered for premium mobile acoustics featuring rugged environmental structural defense and extensive wireless runtime limits. Delivers deep, impactful low frequencies alongside pristine vocal register responses, meticulously tuned for open-air performance contexts.</p>
        </div>
      </div>
      <div class="accordion-item">
        <div class="accordion-trigger">Return & Refund Policy</div>
        <div class="accordion-panel">
          <p>We provide a reliable 14-day hassle-free return window for all premium audio components. Hardware elements must be dispatched securely in their original untouched structural packaging context.</p>
        </div>
      </div>
    </div>

  </div>
</section>

<footer>
  <div class="footer-top">
    <div class="footer-brand">
      <span>BoomPlay Store</span>
      <p>Your destination for high-fidelity audio gear. Kacyiru, Kigali, Rwanda.</p>
    </div>
    <div class="footer-col">
      <h4>Navigation</h4>
      <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="products.php">Products</a></li>
      </ul>
    </div>
    <div class="footer-col">
      <h4>Policies</h4>
      <ul>
        <li><a href="#">Privacy Policy</a></li>
        <li><a href="#">Refund Policy</a></li>
      </ul>
    </div>
  </div>
</footer>

<script>
  // Quantity Logic and Synced Hidden Form Values
  const qtyInput = document.getElementById('qty-val');
  const hiddenQty = document.getElementById('hidden-qty');

  document.getElementById('qty-plus').addEventListener('click', () => {
    qtyInput.value = parseInt(qtyInput.value) + 1;
    hiddenQty.value = qtyInput.value;
  });

  document.getElementById('qty-minus').addEventListener('click', () => {
    if (qtyInput.value > 1) {
      qtyInput.value = parseInt(qtyInput.value) - 1;
      hiddenQty.value = qtyInput.value;
    }
  });

  // Buy Now Express Shortcut Function
  function buyNowShortcut() {
    // Sync quantities first
    hiddenQty.value = qtyInput.value;
    const form = document.getElementById('cart-form');
    
    // Set action destination parameters to record inclusion and directly transition to cart overview
    form.action = 'cart_action.php?redirect=cart';
    form.submit();
  }

  // Wix Accordion Logic
  document.querySelectorAll('.accordion-trigger').forEach(trigger => {
    trigger.addEventListener('click', () => {
      const item = trigger.parentElement;
      const panel = trigger.nextElementSibling;
      item.classList.toggle('open');
      if (item.classList.contains('open')) {
        panel.style.maxHeight = panel.scrollHeight + "px";
      } else {
        panel.style.maxHeight = "0px";
      }
    });
  });
</script>
</body>
</html>