<?php
session_start();
require_once 'db.php'; // Using your working db.php configuration

// 🔒 SESSION GUARD: Force login so we know exactly who is sending the feedback
if (!isset($_SESSION['user_email'])) {
    header("Location: login.php");
    exit();
}

$message_status = "";
$message_type = ""; // 'success' or 'error'

// Monitor form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_feedback'])) {
    $user_email = $_SESSION['user_email']; // Securely pulled from login memory
    $feedback_text = trim($_POST['feedback_text']);

    if (empty($feedback_text)) {
        $message_status = "❌ Error: Feedback content cannot be completely empty.";
        $message_type = "error";
    } else {
        try {
            // Securely insert using PDO prepared statements
            $sql = "INSERT INTO feedback (user_email, message) VALUES (:email, :message)";
            $stmt = $pdo->prepare($sql);
            $success = $stmt->execute([
                ':email'   => $user_email,
                ':message' => $feedback_text
            ]);

            if ($success) {
                $message_status = "🎉 Thank you! Your feedback has been securely transmitted to the admin team.";
                $message_type = "success";
                $feedback_text = ""; // Reset form field
            } else {
                $message_status = "❌ System Error: Failed to commit feedback statement.";
                $message_type = "error";
            }
        } catch (PDOException $e) {
            $message_status = "❌ Database Mapping Error: " . $e->getMessage();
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
<title>Share Feedback | BoomPlay Store 1886</title>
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
  body { font-family: 'DM Sans', sans-serif; background: var(--cream); color: var(--black); min-height: 100vh; display: flex; flex-direction: column; }
  
  nav { background: var(--dark-brown); display: flex; align-items: center; justify-content: space-between; padding: 0 5%; height: 64px; border-bottom: 1px solid var(--gold); }
  .nav-logo { display: flex; flex-direction: column; line-height: 1; text-decoration: none; }
  .nav-logo span:first-child { font-family: 'Playfair Display', serif; font-size: 18px; font-weight: 700; color: var(--gold); letter-spacing: 0.1em; }
  .nav-logo span:last-child { font-size: 10px; color: var(--gold-light); letter-spacing: 0.3em; text-transform: uppercase; }

  .feedback-wrapper { max-width: 600px; width: 90%; margin: auto; padding: 40px 0; }
  .form-card { background: #fff; border: 1px solid var(--wix-light-border); padding: 35px; border-radius: 4px; box-shadow: 0 4px 15px rgba(26,18,8,0.03); }
  .section-title { font-family: 'Playfair Display', serif; font-size: 26px; color: var(--dark-brown); margin-bottom: 0.5rem; text-align: center; }
  .section-subtitle { font-size: 14px; color: var(--text-muted); margin-bottom: 2rem; text-align: center; line-height: 1.5; }
  
  .input-group { margin-bottom: 1.5rem; }
  .input-group label { display: block; font-size: 12px; font-weight: 500; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 6px; color: var(--dark-brown); }
  .input-control { width: 100%; padding: 12px; border: 1px solid var(--wix-light-border); font-family: inherit; font-size: 14px; outline: none; border-radius: 4px; background: #fff; }
  .input-control:focus { border-color: var(--gold); }
  textarea.input-control { resize: vertical; }

  .btn-submit { width: 100%; background: var(--dark-brown); color: #fff; border: none; padding: 14px; font-family: inherit; font-size: 13px; letter-spacing: 0.1em; text-transform: uppercase; cursor: pointer; font-weight: 500; transition: background 0.2s; border-radius: 4px; }
  .btn-submit:hover { background: var(--gold); }
  
  .alert { padding: 12px; border-radius: 4px; margin-bottom: 1.5rem; font-size: 14px; text-align: center; }
  .alert-success { background: #e2f0d9; color: #385723; border: 1px solid #c5e0b4; }
  .alert-error { background: #fce4d6; color: #c65911; border: 1px solid #f8cbad; }

  footer { background: #0a0702; color: rgba(255,255,255,0.4); padding: 1.5rem 5%; text-align: center; font-size: 12px; border-top: 1px solid var(--gold); margin-top: auto; }
</style>
</head>
<body>

<nav>
  <a href="index.php" class="nav-logo">
    <span>BoomPlay Store</span>
    <span>1886</span>
  </a>
</nav>

<div class="feedback-wrapper">
  <div class="form-card">
    <h2 class="section-title">Client Feedback Portal</h2>
    <p class="section-subtitle">Help us optimize the high-fidelity acoustic platform framework. Share your thoughts regarding device layouts and service quality.</p>
    
    <?php if(!empty($message_status)): ?>
      <div class="alert alert-<?php echo $message_type; ?>"><?php echo htmlspecialchars($message_status); ?></div>
    <?php endif; ?>

    <form action="feedback.php" method="POST">
      <div class="input-group">
        <label>Active User Identity Account</label>
        <input type="text" class="input-control" value="<?php echo htmlspecialchars($_SESSION['user_email']); ?>" readonly style="background: var(--off-white); color: var(--text-muted);">
      </div>

      <div class="input-group">
        <label for="feedback_text">Your Message / Review *</label>
        <textarea name="feedback_text" id="feedback_text" rows="5" class="input-control" placeholder="Type your experience, issues, or layout recommendations here..." required><?php echo isset($feedback_text) ? htmlspecialchars($feedback_text) : ''; ?></textarea>
      </div>

      <button type="submit" name="submit_feedback" class="btn-submit">Submit Review Record</button>
    </form>
  </div>
</div>

<footer>
  <p>© 2026 BoomPlay Store 1886. Engineered for High-Fidelity Listening.</p>
</footer>

</body>
</html>