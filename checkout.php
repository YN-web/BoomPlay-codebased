<?php
session_start();
require_once 'db.php';

// 🔒 PROFESSIONAL SESSION GUARD: If they are not logged in, send them to the login page
if (!isset($_SESSION['user_email'])) {
    // Optional: You can store a message in the session to tell them why they were redirected
    header("Location: login.php");
    exit();
}

// If the cart is empty, kick them back to products page
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header("Location: products.php");
    exit();
}

$cart_currency = 'RF';
$cart_subtotal = 0;

foreach ($_SESSION['cart'] as $item) {
    $item_qty = isset($item['quantity']) ? intval($item['quantity']) : 1;
    $item_price = isset($item['price']) ? floatval($item['price']) : (isset($item['sale_price']) ? floatval($item['sale_price']) : 0);
    $cart_subtotal += $item_price * $item_qty;
    if (!empty($item['currency'])) {
        $cart_currency = $item['currency'];
    }
}

$error_message = '';

// Process the form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['place_order'])) {
    $customer_name = trim($_POST['fullname']);
    $customer_email = trim($_POST['email']);
    $customer_phone = trim($_POST['phone']);
    $shipping_address = trim($_POST['address']);
    $payment_method = $_POST['payment_method']; // 'momo' or 'cash'

    if (empty($customer_name) || empty($customer_email) || empty($customer_phone) || empty($shipping_address)) {
        $error_message = 'Please fill in all required delivery fields.';
    } else {
        try {
            $pdo->beginTransaction();

            // 1. PROFESSIONAL FIX: Map metadata fields directly to our active orders table schema
            $payment_status = ($payment_method === 'momo') ? 'Paid (MoMo Simulated)' : 'Pending (Cash on Delivery)';
            
            $sql_order = "INSERT INTO orders (user_email, total_price, currency, status) VALUES (?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql_order);
            $stmt->execute([$customer_email, $cart_subtotal, $cart_currency, $payment_status]);
            $order_id = $pdo->lastInsertId();

            // 2. PROFESSIONAL FIX: Map item attributes cleanly to order_items table structure
            $sql_item = "INSERT INTO order_items (order_id, product_sku, quantity, price) VALUES (?, ?, ?, ?)";
            $stmt_item = $pdo->prepare($sql_item);
            
            foreach ($_SESSION['cart'] as $sku_key => $item) {
                $item_qty = isset($item['quantity']) ? intval($item['quantity']) : 1;
                $item_price = isset($item['price']) ? floatval($item['price']) : (isset($item['sale_price']) ? floatval($item['sale_price']) : 0);
                
                // Fallback to array tracking index if SKU parameter isn't set inside the item context
                $product_sku = !empty($item['sku']) ? $item['sku'] : $sku_key;
                
                $stmt_item->execute([$order_id, $product_sku, $item_qty, $item_price]);
            }

            $pdo->commit();

            // Clear the shopping bag session state upon success tracking
            $_SESSION['last_order_id'] = $order_id;
            $_SESSION['cart'] = [];

            header("Location: confirmation.php");
            exit();

        } catch (Exception $e) {
            $pdo->rollBack();
            $error_message = 'Transaction execution error: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Secure Checkout | BoomPlay Store 1886</title>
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
    --momo-yellow: #ffcc00;
  }
  body { font-family: 'DM Sans', sans-serif; background: var(--cream); color: var(--black); }
  
  nav { background: var(--dark-brown); display: flex; align-items: center; justify-content: space-between; padding: 0 5%; height: 64px; border-bottom: 1px solid var(--gold); }
  .nav-logo { display: flex; flex-direction: column; line-height: 1; text-decoration: none; }
  .nav-logo span:first-child { font-family: 'Playfair Display', serif; font-size: 18px; font-weight: 700; color: var(--gold); letter-spacing: 0.1em; }
  .nav-logo span:last-child { font-size: 10px; color: var(--gold-light); letter-spacing: 0.3em; text-transform: uppercase; }

  .checkout-container { max-width: 1100px; margin: 3rem auto; padding: 0 5%; display: grid; grid-template-columns: 1.6fr 1fr; gap: 2.5rem; }
  @media (max-width: 850px) { .checkout-container { grid-template-columns: 1fr; } }

  .form-card { background: #fff; border: 1px solid var(--wix-light-border); padding: 30px; border-radius: 4px; }
  .section-title { font-family: 'Playfair Display', serif; font-size: 24px; color: var(--dark-brown); margin-bottom: 1.5rem; }
  
  .input-group { margin-bottom: 1.25rem; }
  .input-group label { display: block; font-size: 13px; font-weight: 500; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 6px; color: var(--dark-brown); }
  .input-control { width: 100%; padding: 12px; border: 1px solid var(--wix-light-border); font-family: inherit; font-size: 14px; outline: none; border-radius: 4px; }
  .input-control:focus { border-color: var(--gold); }

  /* PAYMENT SELECTOR CARDS */
  .payment-methods { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-top: 1rem; }
  .payment-box { border: 1px solid var(--wix-light-border); padding: 15px; border-radius: 4px; display: flex; align-items: center; gap: 10px; cursor: pointer; position: relative; }
  .payment-box input { cursor: pointer; }
  .payment-box.active { border-color: var(--gold); background: var(--off-white); }
  
  /* SUMMARY CONTAINER PANEL */
  .summary-panel { background: var(--off-white); border: 1px solid var(--wix-light-border); padding: 25px; border-radius: 4px; height: fit-content; }
  .summary-item-row { display: flex; justify-content: space-between; font-size: 14px; margin-bottom: 10px; color: var(--text-muted); }
  .total-row { display: flex; justify-content: space-between; font-size: 18px; font-weight: 700; color: var(--dark-brown); border-top: 1px solid var(--wix-light-border); padding-top: 15px; margin-top: 15px; }

  .btn-submit { width: 100%; background: var(--dark-brown); color: #fff; border: none; padding: 14px; font-family: inherit; font-size: 13px; letter-spacing: 0.1em; text-transform: uppercase; cursor: pointer; font-weight: 500; margin-top: 1.5rem; transition: background 0.2s; }
  .btn-submit:hover { background: #261b0c; }
  .alert-danger { background: #f8d7da; color: #721c24; padding: 12px; border-radius: 4px; margin-bottom: 1.5rem; font-size: 14px; border: 1px solid #f5c6cb; }

  .momo-prompt { background: #fffde6; border: 1px dashed #e6b800; padding: 15px; margin-top: 15px; border-radius: 4px; font-size: 13px; display: none; }
</style>
</head>
<body>

<nav>
  <a href="index.php" class="nav-logo">
    <span>BoomPlay Store</span>
    <span>1886</span>
  </a>
</nav>

<div class="checkout-container">
  
  <form action="checkout.php" method="POST" class="form-card">
    <h2 class="section-title">Shipping & Settlement Details</h2>
    
    <?php if(!empty($error_message)): ?>
      <div class="alert-danger"><?php echo htmlspecialchars($error_message); ?></div>
    <?php endif; ?>

    <div class="input-group">
      <label for="fullname">Full Name</label>
      <input type="text" name="fullname" id="fullname" class="input-control" placeholder="e.g. Jean Paul Nkurunziza" required>
    </div>

    <div class="input-group">
      <label for="email">Email Address</label>
      <input type="email" name="email" id="email" class="input-control" placeholder="jp@domain.rw" required>
    </div>

    <div class="input-group">
      <label for="phone">Phone Number (MTN MoMo matching if selecting online payment)</label>
      <input type="text" name="phone" id="phone" class="input-control" placeholder="e.g. 078XXXXXXX" required>
    </div>

    <div class="input-group">
      <label for="address">Delivery Street Address (Kigali, Rwanda)</label>
      <textarea name="address" id="address" rows="3" class="input-control" placeholder="e.g. KN 48 St, Gasabo, Kigali" required></textarea>
    </div>

    <h3 class="section-title" style="font-size: 18px; margin-top: 2rem; margin-bottom: 0.5rem;">Select Payment Mode</h3>
    <div class="payment-methods">
      <label class="payment-box active" id="momoLabel">
        <input type="radio" name="payment_method" value="momo" checked onclick="togglePaymentView('momo')">
        <div>
          <strong>MTN Mobile Money</strong>
          <div style="font-size: 11px; color: var(--text-muted);">Instant verification response</div>
        </div>
      </label>

      <label class="payment-box" id="cashLabel">
        <input type="radio" name="payment_method" value="cash" onclick="togglePaymentView('cash')">
        <div>
          <strong>Pay on Delivery</strong>
          <div style="font-size: 11px; color: var(--text-muted);">Settle with cash upon package receipt</div>
        </div>
      </label>
    </div>

    <div class="momo-prompt" id="momoPrompt" style="display: block;">
      <span style="color: #b38600; font-weight: bold;">⚡ Integration Gateway:</span> A simulated MoMo payment push authorization request will be broadcasted to your phone number once you trigger processing.
    </div>

    <button type="submit" name="place_order" class="btn-submit">Authorize & Secure Order</button>
  </form>

  <div class="summary-panel">
    <h3 class="section-title" style="font-size: 20px;">Review Basket</h3>
    
    <?php foreach ($_SESSION['cart'] as $item): ?>
      <div class="summary-item-row">
        <span><?php echo htmlspecialchars(!empty($item['name']) ? $item['name'] : 'Audio Element'); ?> <strong>(x<?php echo intval($item['quantity']); ?>)</strong></span>
        <span>
          <?php 
            $price = isset($item['price']) ? $item['price'] : (isset($item['sale_price']) ? $item['sale_price'] : 0);
            echo htmlspecialchars($cart_currency . ' ' . number_format($price * $item['quantity'])); 
          ?>
        </span>
      </div>
    <?php endforeach; ?>

    <div class="summary-item-row" style="margin-top: 20px; border-top: 1px dashed var(--wix-light-border); padding-top: 10px;">
      <span>Shipping Fee</span>
      <span style="color: var(--gold); font-weight: 500;">Complimentary</span>
    </div>

    <div class="total-row">
      <span>Grand Total</span>
      <span><?php echo htmlspecialchars($cart_currency . ' ' . number_format($cart_subtotal)); ?></span>
    </div>
  </div>

</div>

<script>
function togglePaymentView(mode) {
  const momoLabel = document.getElementById('momoLabel');
  const cashLabel = document.getElementById('cashLabel');
  const momoPrompt = document.getElementById('momoPrompt');
  
  if (mode === 'momo') {
    momoLabel.classList.add('active');
    cashLabel.classList.remove('active');
    momoPrompt.style.display = 'block';
  } else {
    cashLabel.classList.add('active');
    momoLabel.classList.remove('active');
    momoPrompt.style.display = 'none';
  }
}
</script>
</body>
</html>