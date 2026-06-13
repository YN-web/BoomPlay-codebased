<?php
session_start();
require_once 'db.php'; // Included to ensure database tracking consistency if needed later

// Handle item removal from cart
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $remove_id = $_GET['id'];
    if (isset($_SESSION['cart'][$remove_id])) {
        unset($_SESSION['cart'][$remove_id]);
    }
    header("Location: cart.php");
    exit();
}

// Handle quantity update adjustments
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_cart'])) {
    if (isset($_POST['quantities']) && is_array($_POST['quantities'])) {
        foreach ($_POST['quantities'] as $prod_id => $qty) {
            $qty = intval($qty);
            if ($qty <= 0) {
                unset($_SESSION['cart'][$prod_id]); // Remove item if quantity is set to 0 or less
            } elseif (isset($_SESSION['cart'][$prod_id])) {
                $_SESSION['cart'][$prod_id]['quantity'] = $qty;
            }
        }
    }
    header("Location: cart.php");
    exit();
}

// Calculate total cart items for nav badge tracking indicator
$total_cart_count = 0;
$cart_subtotal = 0;
$cart_currency = 'RF'; // Default fallback matching your Rwandan marketplace

if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        // Safe check for quantity field attribute
        $item_qty = isset($item['quantity']) ? intval($item['quantity']) : 1;
        $total_cart_count += $item_qty;
        
        // Safety Fallback Check: Look for 'price', then 'sale_price', default to 0 if neither exists
        $item_price = 0;
        if (isset($item['price'])) {
            $item_price = floatval($item['price']);
        } elseif (isset($item['sale_price'])) {
            $item_price = floatval($item['sale_price']);
        }
        
        $cart_subtotal += $item_price * $item_qty;
        
        if (!empty($item['currency'])) {
            $cart_currency = $item['currency']; 
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Your Shopping Cart | BoomPlay Store 1886</title>
<link rel="preconnect" href="https://fonts.googleapis.com"/>
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=DM+Sans:wght@300;400;500;700&display=swap" rel="stylesheet"/>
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
  body { font-family: 'DM Sans', sans-serif; background: var(--cream); color: var(--black); }
  
  /* NAV NAVIGATION LAYOUT WRAPPER */
  nav { position: sticky; top: 0; z-index: 100; background: var(--dark-brown); display: flex; align-items: center; justify-content: space-between; padding: 0 5%; height: 64px; border-bottom: 1px solid var(--gold); }
  .nav-logo { display: flex; flex-direction: column; line-height: 1; text-decoration: none; }
  .nav-logo span:first-child { font-family: 'Playfair Display', serif; font-size: 18px; font-weight: 700; color: var(--gold); letter-spacing: 0.1em; }
  .nav-logo span:last-child { font-size: 10px; color: var(--gold-light); letter-spacing: 0.3em; text-transform: uppercase; }
  .nav-links { display: flex; gap: 2rem; list-style: none; }
  .nav-links a { font-size: 13px; letter-spacing: 0.12em; text-transform: uppercase; color: rgba(255,255,255,0.75); text-decoration: none; }
  .nav-links a:hover { color: var(--gold); }
  .nav-right { display: flex; align-items: center; gap: 1.5rem; }
  .cart-link { display: flex; align-items: center; justify-content: center; text-decoration: none; color: var(--gold); }
  .cart-icon { width: 22px; height: 22px; }
  .btn-login { font-size: 12px; letter-spacing: 0.12em; text-transform: uppercase; color: var(--gold); background: transparent; border: 1px solid var(--gold); padding: 6px 16px; cursor: pointer; text-decoration: none; }
  .btn-login:hover { background: var(--gold); color: var(--dark-brown); }

  /* CART PAGE CONTAINER SPECIFICS */
  .cart-container { max-width: 1200px; margin: 4rem auto; padding: 0 5%; display: grid; grid-template-columns: 2fr 1fr; gap: 3rem; }
  @media (max-width: 900px) { .cart-container { grid-template-columns: 1fr; } }
  
  .cart-title { font-family: 'Playfair Display', serif; font-size: 32px; color: var(--dark-brown); margin-bottom: 2rem; }
  
  /* CART TABLE MATRIX ELEMENTS */
  .cart-table-wrapper { background: #fff; border: 1px solid var(--wix-light-border); border-radius: 4px; padding: 20px; }
  .cart-item-row { display: flex; align-items: center; padding: 20px 0; border-bottom: 1px solid var(--off-white); }
  .cart-item-row:last-child { border-bottom: none; }
  
  /* FIXED PICTURE LOGIC PANEL CONTAINER */
  .cart-item-img-box { width: 90px; height: 90px; border: 1px solid var(--wix-light-border); overflow: hidden; display: flex; align-items: center; justify-content: center; background: #fff; margin-right: 20px; flex-shrink: 0; }
  .cart-item-img-box img { width: 100%; height: 100%; object-fit: cover; }
  
  .cart-item-details { flex-grow: 1; }
  .cart-item-name { font-size: 16px; font-weight: 500; color: var(--dark-brown); margin-bottom: 5px; }
  .cart-item-meta { font-size: 13px; color: var(--text-muted); }
  
  .cart-item-pricing { text-align: right; display: flex; flex-direction: column; align-items: flex-end; gap: 10px; }
  .cart-item-price { font-weight: 600; color: var(--black); font-size: 15px; }
  
  .qty-input { width: 60px; padding: 6px; border: 1px solid var(--wix-light-border); text-align: center; font-family: inherit; font-size: 14px; outline: none; }
  .btn-delete { color: #cc3333; font-size: 13px; text-decoration: none; text-transform: uppercase; letter-spacing: 0.05em; transition: color 0.2s; }
  .btn-delete:hover { color: #ff0000; }

  /* CART SUMMARY CARD BLOCKS */
  .summary-sidebar { background: var(--off-white); border: 1px solid var(--wix-light-border); padding: 30px; border-radius: 4px; position: sticky; top: 100px; height: fit-content; }
  .summary-title { font-family: 'Playfair Display', serif; font-size: 22px; color: var(--dark-brown); margin-bottom: 1.5rem; border-bottom: 1px solid var(--wix-light-border); padding-bottom: 10px; }
  .summary-row { display: flex; justify-content: space-between; margin-bottom: 1rem; font-size: 15px; }
  .summary-total-row { display: flex; justify-content: space-between; margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid var(--wix-light-border); font-size: 18px; font-weight: 700; color: var(--dark-brown); }
  
  .btn-action-group { display: flex; flex-direction: column; gap: 10px; margin-top: 2rem; }
  .btn-update { width: 100%; background: transparent; border: 1px solid var(--dark-brown); color: var(--dark-brown); padding: 12px; font-family: inherit; font-size: 13px; letter-spacing: 0.1em; text-transform: uppercase; cursor: pointer; font-weight: 500; transition: all 0.2s; }
  .btn-update:hover { background: var(--off-white); }
  .btn-checkout { width: 100%; background: var(--dark-brown); color: #fff; border: none; padding: 14px; font-family: inherit; font-size: 13px; letter-spacing: 0.1em; text-transform: uppercase; cursor: pointer; font-weight: 500; text-align: center; text-decoration: none; display: block; transition: background 0.2s; }
  .btn-checkout:hover { background: #261b0c; }
  
  .empty-msg-box { text-align: center; padding: 60px 20px; background: #fff; border: 1px solid var(--wix-light-border); border-radius: 4px; grid-column: 1 / -1; }
  .btn-continue-shop { display: inline-block; margin-top: 1.5rem; background: var(--gold); color: var(--dark-brown); text-decoration: none; padding: 10px 24px; font-size: 13px; text-transform: uppercase; letter-spacing: 0.05em; font-weight: 500; }
  .btn-continue-shop:hover { background: #d4ad5c; }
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
        <span style="position: absolute; top: -7px; right: -9px; background: var(--gold); color: var(--dark-brown); font-size: 10px; font-weight: bold; border-radius: 50%; width: 17px; height: 17px; display: flex; align-items: center; justify-content: center; line-height: 1;">
          <?php echo $total_cart_count; ?>
        </span>
      <?php endif; ?>
    </a>
    <?php if (isset($_SESSION['user_name'])): ?>
      <span style="color: var(--gold); font-size: 13px; letter-spacing: 0.05em; font-weight: 500; margin-right: 15px;">Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
      <a href="logout.php" class="btn-login" style="border-color: rgba(255,255,255,0.2); color: rgba(255,255,255,0.6); text-decoration: none;">Log Out</a>
    <?php else: ?>
      <a href="login.php" class="btn-login" style="text-decoration: none;">Log In</a>
    <?php endif; ?>
  </div>
</nav>

<div class="cart-container">
  <?php if (empty($_SESSION['cart'])): ?>
    <div class="empty-msg-box">
      <h2 style="font-family: 'Playfair Display', serif; margin-bottom: 10px; color: var(--dark-brown);">Your Shopping Cart is Empty</h2>
      <p style="color: var(--text-muted);">It looks like you haven't added any premium audio equipment to your cart selection yet.</p>
      <a href="products.php" class="btn-continue-shop">Explore Catalog</a>
    </div>
  <?php else: ?>
    
    <form action="cart.php" method="POST" class="cart-table-wrapper">
      <h2 class="cart-title">Shopping Bag</h2>
      
      <?php foreach ($_SESSION['cart'] as $id => $product): ?>
        <div class="cart-item-row">
          
          <div class="cart-item-img-box">
            <?php 
              // Safety fallback validation logic for product images
              $image_src = (!empty($product['image_path'])) ? $product['image_path'] : 'images/fallback-audio.jpg'; 
              $p_name = (!empty($product['name'])) ? $product['name'] : 'Premium Audio Gear';
            ?>
            <img src="<?php echo htmlspecialchars($image_src); ?>" alt="<?php echo htmlspecialchars($p_name); ?>">
          </div>
          
          <div class="cart-item-details">
            <h3 class="cart-item-name"><?php echo htmlspecialchars($p_name); ?></h3>
            <div class="cart-item-meta">SKU: <?php echo htmlspecialchars(!empty($product['sku']) ? $product['sku'] : 'N/A'); ?></div>
          </div>
          
          <div class="cart-item-pricing">
            <span class="cart-item-price">
              <?php 
                // Safety Fallback for display layout row
                $display_price = isset($product['price']) ? $product['price'] : (isset($product['sale_price']) ? $product['sale_price'] : 0);
                echo htmlspecialchars((!empty($product['currency']) ? $product['currency'] : 'RF') . ' ' . number_format($display_price)); 
              ?>
            </span>
            
            <div style="display: flex; align-items: center; gap: 10px;">
              <input type="number" name="quantities[<?php echo $id; ?>]" value="<?php echo intval(isset($product['quantity']) ? $product['quantity'] : 1); ?>" min="0" class="qty-input">
              <a href="cart.php?action=delete&id=<?php echo $id; ?>" class="btn-delete" title="Remove element item">Remove</a>
            </div>
          </div>
          
        </div>
      <?php endforeach; ?>
      
      <input type="hidden" name="update_cart" value="1">
      <button type="submit" class="btn-update">Recalculate Totals</button>
    </form>
    
    <div class="summary-sidebar">
      <h3 class="summary-title">Order Summary</h3>
      
      <div class="summary-row">
        <span>Subtotal</span>
        <span><?php echo htmlspecialchars($cart_currency . ' ' . number_format($cart_subtotal)); ?></span>
      </div>
      <div class="summary-row">
        <span>Estimated Delivery</span>
        <span style="color: var(--gold); font-weight: 500;">Complimentary</span>
      </div>
      
      <div class="summary-total-row">
        <span>Total Estimated</span>
        <span><?php echo htmlspecialchars($cart_currency . ' ' . number_format($cart_subtotal)); ?></span>
      </div>
      
      <div class="btn-action-group">
        <a href="checkout.php" class="btn-checkout">Proceed to Checkout</a>
        <a href="products.php" style="text-align: center; color: var(--text-muted); font-size: 13px; text-decoration: none; margin-top: 10px;">Continue Browsing</a>
      </div>
    </div>

  <?php endif; ?>
</div>

</body>
</html>