<?php
session_start();
if (!isset($_SESSION['last_order_id'])) {
    header("Location: index.php");
    exit();
}
$order_id = $_SESSION['last_order_id'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Order Confirmed | BoomPlay Store 1886</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=DM+Sans:wght@300;400;500;700&display=swap" rel="stylesheet"/>
<style>
  *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
  :root {
    --black: #0d0d0d;
    --cream: #faf8f4;
    --gold: #c09a52;
    --dark-brown: #1a1208;
    --text-muted: #6b6150;
    --wix-light-border: #e3dec3;
  }
  body { font-family: 'DM Sans', sans-serif; background: var(--cream); color: var(--black); text-align: center; padding: 10% 5%; }
  .success-card { max-width: 600px; margin: 0 auto; background: #fff; padding: 40px; border: 1px solid var(--wix-light-border); border-radius: 4px; box-shadow: 0 4px 12px rgba(0,0,0,0.02); }
  .icon { font-size: 50px; color: var(--gold); margin-bottom: 20px; }
  h1 { font-family: 'Playfair Display', serif; font-size: 32px; color: var(--dark-brown); margin-bottom: 10px; }
  p { color: var(--text-muted); font-size: 15px; margin-bottom: 25px; line-height: 1.6; }
  .order-badge { background: var(--cream); padding: 10px 20px; font-weight: bold; border-radius: 4px; display: inline-block; border: 1px solid var(--wix-light-border); font-size: 14px; margin-bottom: 30px; }
  .btn-home { background: var(--dark-brown); color: #fff; text-decoration: none; padding: 12px 30px; font-size: 13px; text-transform: uppercase; letter-spacing: 0.1em; font-weight: 500; display: inline-block; }
  .btn-home:hover { background: #261b0c; }
</style>
</head>
<body>

<div class="success-card">
  <div class="icon">✓</div>
  <h1>Murakoze! Order Confirmed</h1>
  <p>Your audio transaction has been recorded successfully. If you opted for Mobile Money payment, your digital receipt verification is finalized.</p>
  
  <div class="order-badge">
    Reference Order ID: #00<?php echo htmlspecialchars($order_id); ?>
  </div>
  
  <div>
    <a href="index.php" class="btn-home">Return to Homepage</a>
  </div>
</div>

</body>
</html>