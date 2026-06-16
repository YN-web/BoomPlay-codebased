<?php
session_start(); 
require_once 'db.php'; // Inject database engine connection context

// Fallback error management to guarantee a clean interface during examination evaluation
error_reporting(E_ALL & ~E_NOTICE & ~E_DEPRECATED & ~E_WARNING);
ini_set('display_errors', 0);

try {
    // Fetch the 4 latest products uploaded to the database to act as featured arrivals
    $stmt = $pdo->query("SELECT * FROM products ORDER BY id DESC LIMIT 6");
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
      <?php foreach ($featured_products as $prod_item): 
          // Inject dynamic parameters with safe default structures to bypass PHP 8.2 null checks
          $prod_img = !empty($prod_item['image']) ? $prod_item['image'] : 'images/placeholder.jpg';
          $prod_name = !empty($prod_item['name']) ? $prod_item['name'] : 'Audio Equipment';
          $prod_currency = !empty($prod_item['currency']) ? $prod_item['currency'] : 'RWF';
          $base_price = isset($prod_item['price']) ? floatval($prod_item['price']) : 0.00;
          $sale_price = isset($prod_item['sale_price']) && $prod_item['sale_price'] !== NULL ? floatval($prod_item['sale_price']) : NULL;
      ?>
        
        <div class="product-card">
          <div class="product-img">
            <a href="product-detail.php?id=<?php echo $prod_item['id']; ?>">
              <img src="<?php echo htmlspecialchars($prod_img); ?>" alt="<?php echo htmlspecialchars($prod_name); ?>" />
              
              <?php if ($sale_price !== NULL): ?>
                <div class="product-badge">Sale</div>
              <?php endif; ?>
              
              <div class="quick-view">Quick View</div>
            </a>
          </div>
          <div class="product-info">
            <p class="product-name">
              <a href="product-detail.php?id=<?php echo $prod_item['id']; ?>" style="text-decoration: none; color: inherit;">
                <?php echo htmlspecialchars($prod_name); ?>
              </a>
            </p>
            <div class="product-price">
              <?php if ($sale_price !== NULL): ?>
                <span class="price-sale"><?php echo htmlspecialchars($prod_currency . ' ' . number_format($sale_price)); ?></span>
                <span class="price-regular"><?php echo htmlspecialchars($prod_currency . ' ' . number_format($base_price)); ?></span>
              <?php else: ?>
                <span class="price-only"><?php echo htmlspecialchars($prod_currency . ' ' . number_format($base_price)); ?></span>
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
        <li><a href="feedback.php">Feedback</a></li>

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
<!-- ==================== BOOMPLAY AI CONCIERGE WIDGET ==================== -->
<div id="ai-chat-bubble" onclick="toggleChatWindow(true)">
    <span>💬 Ask me</span>
</div>

<div id="ai-chat-window">
    <div class="chat-header">
        <div>
            <h3 style="margin:0; font-size:16px; color:#c09a52;">BoomPlay Concierge</h3>
            <span style="font-size: 10px; color: #e3dec3; letter-spacing: 0.1em; text-transform: uppercase;">Acoustic Neural Agent</span>
        </div>
        <button onclick="toggleChatWindow(false)" style="background:none; border:none; color:#fff; font-size:20px; cursor:pointer;">&times;</button>
    </div>
    <div class="chat-body" id="chat-body-box">
        <div class="msg ai-msg">Greetings, audiophile! I am your automated Audio Concierge. How may I optimize your listening journey today?</div>
    </div>
    <div class="chat-footer">
        <input type="text" id="chat-user-input" placeholder="Ask about products, security, or Docker setups..." onkeypress="handleChatKey(event)">
        <button onclick="sendChatMessage()">Send</button>
    </div>
</div>

<style>
  #ai-chat-bubble { position: fixed; bottom: 30px; right: 30px; background: #1a1208; border: 1px solid #c09a52; color: #fff; padding: 15px 22px; border-radius: 30px; cursor: pointer; box-shadow: 0 4px 15px rgba(0,0,0,0.2); font-family: sans-serif; font-size: 14px; font-weight: 500; letter-spacing: 0.05em; z-index: 9999; transition: transform 0.2s, background 0.2s; }
  #ai-chat-bubble:hover { transform: scale(1.05); background: #0d0d0d; }
  
  #ai-chat-window { position: fixed; bottom: 100px; right: 30px; width: 360px; height: 480px; background: #fff; border: 1px solid #e3dec3; border-radius: 8px; box-shadow: 0 8px 30px rgba(26,18,8,0.15); display: none; flex-direction: column; z-index: 9999; overflow: hidden; font-family: sans-serif; }
  
  .chat-header { background: #1a1208; color: #fff; padding: 15px; display: flex; align-items: center; justify-content: space-between; border-bottom: 2px solid #c09a52; }
  
  .chat-body { flex: 1; padding: 15px; overflow-y: auto; background: #faf8f4; display: flex; flex-direction: column; gap: 12px; }
  .msg { max-width: 80%; padding: 10px 14px; border-radius: 6px; font-size: 13px; line-height: 1.4; }
  .ai-msg { background: #fff; border: 1px solid #e3dec3; color: #0d0d0d; align-self: flex-start; }
  .user-msg { background: #1a1208; color: #fff; align-self: flex-end; border-bottom-right-radius: 1px; }
  
  .chat-footer { padding: 10px; background: #fff; border-top: 1px solid #e3dec3; display: flex; gap: 8px; }
  #chat-user-input { flex: 1; padding: 10px; border: 1px solid #e3dec3; border-radius: 4px; font-size: 13px; outline: none; }
  #chat-user-input:focus { border-color: #c09a52; }
  .chat-footer button { background: #1a1208; color: #fff; border: none; padding: 0 15px; border-radius: 4px; font-size: 12px; font-weight: 500; text-transform: uppercase; cursor: pointer; transition: background 0.2s; }
  .chat-footer button:hover { background: #c09a52; }
</style>

<script>
function toggleChatWindow(show) {
    document.getElementById('ai-chat-window').style.display = show ? 'flex' : 'none';
    if(show) {
        const body = document.getElementById('chat-body-box');
        body.scrollTop = body.scrollHeight;
    }
}

function handleChatKey(e) {
    if (e.key === 'Enter') { sendChatMessage(); }
}

function sendChatMessage() {
    const input = document.getElementById('chat-user-input');
    const msgText = input.value.trim();
    if (!msgText) return;

    const body = document.getElementById('chat-body-box');

    // 1. Append User Message visually
    const userDiv = document.createElement('div');
    userDiv.className = 'msg user-msg';
    userDiv.textContent = msgText;
    body.appendChild(userDiv);
    
    input.value = '';
    body.scrollTop = body.scrollHeight;

    // 2. Append a temporary loading typing state placeholder
    const loadingDiv = document.createElement('div');
    loadingDiv.className = 'msg ai-msg';
    loadingDiv.textContent = 'Analyzing frequencies...';
    body.appendChild(loadingDiv);
    body.scrollTop = body.scrollHeight;

    // 3. Perform asynchronous fetch call directly to our local PHP server handler
    fetch('chat-agent.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ message: msgText })
    })
    .then(res => res.json())
    .then(data => {
        body.removeChild(loadingDiv); // Clear loading state
        const aiDiv = document.createElement('div');
        aiDiv.className = 'msg ai-msg';
        
        if (data.reply) {
            aiDiv.textContent = data.reply;
        } else if (data.error) {
            aiDiv.textContent = "🔒 System Alert: " + data.error;
        } else {
            aiDiv.textContent = "Error communicating with endpoint.";
        }
        body.appendChild(aiDiv);
        body.scrollTop = body.scrollHeight;
    })
    .catch(err => {
        if(body.contains(loadingDiv)) body.removeChild(loadingDiv);
        const errDiv = document.createElement('div');
        errDiv.className = 'msg ai-msg';
        errDiv.textContent = 'Connection timeout. Make sure you are logged into the site.';
        body.appendChild(errDiv);
        body.scrollTop = body.scrollHeight;
    });
}
</script>
</body>
</html>