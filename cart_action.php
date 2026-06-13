<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'db.php'; // Inject database connectivity configuration context

// Redirect back to the cart page helper
function redirectToCart() {
    header("Location: cart.php");
    exit();
}

// Ensure an action and product reference are provided
if (!isset($_POST['action']) || !isset($_POST['product_id'])) {
    redirectToCart();
}

$action = $_POST['action'];
$product_id = $_POST['product_id'];

// Initial safe setup of the session array if it doesn't exist
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

switch ($action) {
    
    // ACTION: ADD ITEM TO CART WITH DATABASE CONTEXT FETCHING
    case 'add':
        $qty = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;
        if ($qty < 1) $qty = 1;
        
        // If the item already exists in the cart, increment its quantity safely
        if (isset($_SESSION['cart'][$product_id])) {
            $_SESSION['cart'][$product_id]['quantity'] += $qty;
        } else {
            try {
                // Fetch product row parameters dynamically from catalog database table context
                $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
                $stmt->execute([$product_id]);
                $product = $stmt->fetch();
                
                if ($product) {
                    // Populate session array fields with live database attributes 
                    $_SESSION['cart'][$product_id] = [
                        'name'       => $product['name'],
                        'price'      => $product['sale_price'],
                        'currency'   => !empty($product['currency']) ? $product['currency'] : 'RF',
                        'image_path' => $product['image_path'], // <-- FIXED: Passes the picture seamlessly!
                        'sku'        => isset($product['sku']) ? $product['sku'] : 'N/A',
                        'quantity'   => $qty
                    ];
                } else {
                    // Fallback baseline layout safeguard in case item ID wasn't in DB match arrays
                    $_SESSION['cart'][$product_id] = [
                        'name'       => 'Premium Audio Gear',
                        'price'      => 0,
                        'currency'   => 'RF',
                        'image_path' => 'images/fallback-audio.jpg',
                        'sku'        => 'N/A',
                        'quantity'   => $qty
                    ];
                }
            } catch (PDOException $e) {
                // Silent safe operation fallback logging boundary
                $_SESSION['cart'][$product_id] = [
                    'name'       => 'Premium Audio Gear',
                    'price'      => 0,
                    'currency'   => 'RF',
                    'image_path' => 'images/fallback-audio.jpg',
                    'sku'        => 'N/A',
                    'quantity'   => $qty
                ];
            }
        }
        break;

    // ACTION: UPDATE / EDIT QUANTITY
    case 'update':
        $new_qty = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;
        
        if ($new_qty <= 0) {
            // Automatically clear out the item completely if set to 0 or less
            unset($_SESSION['cart'][$product_id]);
        } else {
            // Safely overwrite with the new edit count value
            $_SESSION['cart'][$product_id]['quantity'] = $new_qty;
        }
        break;

    // ACTION: REMOVE ITEM FROM CART
    case 'remove':
        if (isset($_SESSION['cart'][$product_id])) {
            unset($_SESSION['cart'][$product_id]);
        }
        break;
}

// Return to the presentation interface screen to show modified totals
redirectToCart();
?>