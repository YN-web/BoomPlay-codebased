<?php
session_start();
require_once 'db.php'; // Bring in our persistent PDO connection engine

// Optional: Add session checking here later to make sure only logged-in admins see this!

$message = '';
$message_type = ''; // 'success' or 'error'

// Monitor if the administrator submitted the form context
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $sku = trim($_POST['sku']);
    $currency = trim($_POST['currency']);
    $sale_price = intval($_POST['sale_price']);
    $regular_price = !empty($_POST['regular_price']) ? intval($_POST['regular_price']) : null;
    $product_info = trim($_POST['product_info']);
    $return_policy = trim($_POST['return_policy']);

    // Basic Validation
    if (empty($name) || empty($sku) || empty($sale_price) || empty($product_info)) {
        $message = "Please complete all mandatory product entry parameters.";
        $message_type = "error";
    } else {
        // Handle the Image File Upload safely
        if (isset($_FILES['product_image']) && $_FILES['product_image']['error'] === UPLOAD_ERR_OK) {
            $file_tmp = $_FILES['product_image']['tmp_name'];
            $file_name = basename($_FILES['product_image']['name']);
            
            // Clean up the filename to avoid spaces and odd characters breaking path strings
            $safe_file_name = time() . '_' . preg_replace("/[^a-zA-Z0-9\._-]/", "_", $file_name);
            $target_directory = 'images/';
            $target_file_path = $target_directory . $safe_file_name;

            // Verify the destination images directory exists, if not construct it
            if (!is_dir($target_directory)) {
                mkdir($target_directory, 0755, true);
            }

            // Transfer the file safely from temporary server cache to your imagery path
            if (move_uploaded_file($file_tmp, $target_file_path)) {
                
                try {
                    // PROFESSIONAL FIX: Map parameters securely to both new and old columns simultaneously
                    $sql = "INSERT INTO products (
                                name, 
                                sku, 
                                currency, 
                                sale_price, 
                                regular_price, 
                                price,          -- Populates the original catalog price column
                                product_info, 
                                description,    -- Populates the original catalog text column
                                return_policy, 
                                image_path, 
                                image           -- Populates the original catalog imagery path column
                            ) 
                            VALUES (
                                :name, 
                                :sku, 
                                :currency, 
                                :sale_price, 
                                :regular_price, 
                                :price, 
                                :product_info, 
                                :description, 
                                :return_policy, 
                                :image_path, 
                                :image
                            )";
                    
                    $stmt = $pdo->prepare($sql);
                    $stmt->execute([
                        ':name'          => $name,
                        ':sku'           => $sku,
                        ':currency'      => $currency,
                        ':sale_price'    => $sale_price,
                        ':regular_price' => $regular_price,
                        ':price'         => $sale_price,       
                        ':product_info'  => $product_info,
                        ':description'   => $product_info,     
                        ':return_policy' => $return_policy,
                        ':image_path'    => $target_file_path,
                        ':image'         => $target_file_path  
                    ]);

                    $message = "Product successfully created and added to store database!";
                    $message_type = "success";
                    
                    // Clear fields if success
                    $name = $sku = $product_info = $return_policy = '';
                    $sale_price = $regular_price = '';
                    
                } catch (PDOException $e) {
                    $message = "Database mapping error encountered: " . $e->getMessage();
                    $message_type = "error";
                }

            } else {
                $message = "System failed moving the file upload to the destination storage directory.";
                $message_type = "error";
            }
        } else {
            $message = "Please select a valid cover image illustration asset for this hardware item.";
            $message_type = "error";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Admin Portal - Add New Audio Gear</title>
<link rel="preconnect" href="https://fonts.googleapis.com"/>
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;700&display=swap" rel="stylesheet"/>
<style>
  :root {
    --gold: #c09a52;
    --black: #1a1208;
    --cream: #fbf9f6;
    --border: #e6dec1;
  }
  body {
    font-family: 'DM Sans', sans-serif;
    background-color: var(--cream);
    color: var(--black);
    margin: 0;
    padding: 40px 20px;
  }
  .form-container {
    max-width: 650px;
    background: #ffffff;
    margin: 0 auto;
    padding: 35px;
    border-radius: 8px;
    box-shadow: 0 4px 15px rgba(26,18,8,0.05);
    border: 1px solid var(--border);
  }
  h2 {
    margin-top: 0;
    font-weight: 500;
    letter-spacing: -0.02em;
    border-bottom: 2px solid var(--gold);
    padding-bottom: 10px;
  }
  .alert {
    padding: 12px;
    border-radius: 4px;
    margin-bottom: 20px;
    font-size: 14px;
  }
  .alert-success { background: #e2f0d9; color: #385723; border: 1px solid #c5e0b4; }
  .alert-error { background: #fce4d6; color: #c65911; border: 1px solid #f8cbad; }
  
  .form-group {
    margin-bottom: 18px;
  }
  label {
    display: block;
    font-weight: 500;
    font-size: 14px;
    margin-bottom: 6px;
  }
  input[type="text"], input[type="number"], textarea, select {
    width: 100%;
    padding: 10px;
    box-sizing: border-box;
    border: 1px solid #d1c7a3;
    border-radius: 4px;
    font-family: inherit;
    background: #fff;
    color: var(--black);
  }
  input:focus, textarea:focus {
    outline: none;
    border-color: var(--gold);
  }
  .price-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 15px;
  }
  .btn-submit {
    background: var(--black);
    color: #fff;
    border: none;
    padding: 14px 20px;
    font-weight: 500;
    letter-spacing: 0.05em;
    cursor: pointer;
    text-transform: uppercase;
    font-size: 13px;
    width: 100%;
    margin-top: 10px;
    transition: background 0.2s;
  }
  .btn-submit:hover {
    background: var(--gold);
  }
</style>
</head>
<body>

<div class="form-container">
  <h2>Add New Product Entry</h2>
  
  <?php if (!empty($message)): ?>
    <div class="alert alert-<?php echo $message_type; ?>">
      <?php echo htmlspecialchars($message); ?>
    </div>
  <?php endif; ?>

  <form action="admin_add_product.php" method="POST" enctype="multipart/form-data">
    
    <div class="form-group">
      <label>Product Name *</label>
      <input type="text" name="name" value="<?php echo isset($name) ? htmlspecialchars($name) : ''; ?>" required placeholder="e.g. Premium Studio Monitors"/>
    </div>

    <div class="form-group">
      <label>SKU Identification Code *</label>
      <input type="text" name="sku" value="<?php echo isset($sku) ? htmlspecialchars($sku) : ''; ?>" required placeholder="e.g. BP-1886-MONITOR"/>
    </div>

    <div class="price-row">
      <div class="form-group">
        <label>Currency Casing</label>
        <select name="currency">
          <option value="RW">RW</option>
          <option value="RF">RF</option>
        </select>
      </div>
      <div class="form-group">
        <label>Sale Price (Numeric) *</label>
        <input type="number" name="sale_price" value="<?php echo isset($sale_price) ? htmlspecialchars($sale_price) : ''; ?>" required placeholder="e.g. 120000"/>
      </div>
    </div>

    <div class="form-group">
      <label>Original Regular Price (Optional Strike-through)</label>
      <input type="number" name="regular_price" value="<?php echo isset($regular_price) ? htmlspecialchars($regular_price) : ''; ?>" placeholder="e.g. 140000"/>
    </div>

    <div class="form-group">
      <label>Product Information Accordion Content *</label>
      <textarea name="product_info" rows="4" required placeholder="Describe details regarding acoustic quality, configuration architecture..."><?php echo isset($product_info) ? htmlspecialchars($product_info) : ''; ?></textarea>
    </div>

    <div class="form-group">
      <label>Return & Refund Policy Text Context</label>
      <textarea name="return_policy" rows="3" placeholder="Leave blank to default to standard 14-day premium return window text."><?php echo isset($return_policy) ? htmlspecialchars($return_policy) : ''; ?></textarea>
    </div>

    <div class="form-group">
      <label>Product Cover Picture File Asset *</label>
      <input type="file" name="product_image" accept="image/*" required/>
    </div>

    <button type="submit" class="btn-submit">Publish Product Entry</button>
  </form>
</div>

</body>
</html>