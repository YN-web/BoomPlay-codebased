<?php
// Include our database configuration connection link
require_once 'db_connect.php';

$message = ""; // This will hold our success/error popups

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Check if the user is attempting a SIGN UP
    if (isset($_POST['action']) && $_POST['action'] == 'signup') {
        $name = trim($_POST['signup-name']);
        $email = strtolower(trim($_POST['signup-email']));
        $password = $_POST['signup-password']; // Plain text password entered

        // 🔒 BACK-END SECURITY GATE: Ensure the email format strictly contains @ and a valid domain
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $message = "❌ Registration Error: Please enter a structurally valid email address (e.g., example@domain.com).";
        } else {
            try {
                // PROFESSIONAL PDO FIX: Check if email exists using prepared statements
                $check_email = "SELECT id FROM users WHERE email = :email LIMIT 1";
                $stmt = $conn->prepare($check_email);
                $stmt->execute([':email' => $email]);
                
                if ($stmt->fetch()) {
                    $message = "❌ Error: An account with this email address already exists!";
                } else {
                    // Hash the password for security so nobody can read it in the database rows
                    $hashed_password = password_hash($password, PASSWORD_BCRYPT);
                    
                    // PROFESSIONAL PDO FIX: Insert using bound parameters
                    $insert_query = "INSERT INTO users (name, email, password) VALUES (:name, :email, :password)";
                    $insert_stmt = $conn->prepare($insert_query);
                    
                    $success = $insert_stmt->execute([
                        ':name'     => $name,
                        ':email'    => $email,
                        ':password' => $hashed_password
                    ]);
                    
                    if ($success) {
                        $message = "🎉 Success! Account created for " . htmlspecialchars($name) . ". You can now log in.";
                    } else {
                        $message = "❌ System Error: Could not save credentials.";
                    }
                }
            } catch (PDOException $e) {
                $message = "❌ Database Error: " . $e->getMessage();
            }
        }
    }
    
    // Check if the user is attempting a LOG IN
    if (isset($_POST['action']) && $_POST['action'] == 'login') {
        $email = strtolower(trim($_POST['login-email']));
        $password = $_POST['login-password'];

        try {
            // PROFESSIONAL PDO FIX: Pull the user record securely using prepared statements
            $login_query = "SELECT * FROM users WHERE email = :email LIMIT 1";
            $stmt = $conn->prepare($login_query);
            $stmt->execute([':email' => $email]);
            $user = $stmt->fetch();

            if ($user) {
                // Compare the login input password with the hashed password stored in the database
                if (password_verify($password, $user['password'])) {
                    // If clean, load user into secure dashboard session memory
                    if (session_status() === PHP_SESSION_NONE) {
                        session_start();
                    }
                    $_SESSION['user_name'] = $user['name'];
                    $_SESSION['user_email'] = $user['email'];
                    
                    echo "<script>
                        alert('🔓 Welcome back, " . addslashes($user['name']) . "! Loading BoomPlay Store...');
                        window.location.href = 'index.php';
                    </script>";
                    exit();
                } else {
                    $message = "❌ Invalid Credentials: The password you entered is incorrect.";
                }
            } else {
                $message = "❌ Invalid Credentials: No account found with that email address.";
            }
        } catch (PDOException $e) {
            $message = "❌ Database Error: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Account | BoomPlay Store 1886</title>
<link rel="preconnect" href="https://fonts.googleapis.com"/>
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=DM+Sans:wght@300;400;500;700&display=swap" rel="stylesheet"/>
<link rel="stylesheet" href="login&signup.css">
<style>
  *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
  :root {
    --black: #0d0d0d; --off-white: #f5f2ed; --cream: #faf8f4;
    --gold: #c09a52; --gold-light: #e8d4a8; --dark-brown: #1a1208;
    --text-muted: #6b6150; --wix-light-border: #e3dec3;
  }
  body { font-family: 'DM Sans', sans-serif; background: var(--cream); color: var(--black); min-height: 100vh; display: flex; flex-direction: column; }
  nav { position: sticky; top: 0; z-index: 100; background: var(--dark-brown); display: flex; align-items: center; justify-content: space-between; padding: 0 5%; height: 64px; border-bottom: 1px solid var(--gold); }
  .nav-logo { display: flex; flex-direction: column; line-height: 1; text-decoration: none; }
  .nav-logo span:first-child { font-family: 'Playfair Display', serif; font-size: 18px; font-weight: 700; color: var(--gold); letter-spacing: 0.1em; }
  .nav-logo span:last-child { font-size: 10px; color: var(--gold-light); letter-spacing: 0.3em; text-transform: uppercase; }
  footer { background: #0a0702; color: rgba(255,255,255,0.4); padding: 2rem 5%; text-align: center; font-size: 12px; border-top: 1px solid var(--gold); }
</style>
</head>
<body>

<nav>
  <a href="index.php" class="nav-logo">
    <span>BoomPlay Store</span>
    <span>1886</span>
  </a>
</nav>

<div class="auth-wrapper">
  <div class="auth-card">
    
    <div class="auth-tabs">
      <button class="auth-tab-btn active" id="tab-login" onclick="switchTab('login')">Log In</button>
      <button class="auth-tab-btn" id="tab-signup" onclick="switchTab('signup')">Sign Up</button>
    </div>

    <form id="form-login" class="auth-form active" method="POST" action="login.php">
      <input type="hidden" name="action" value="login">
      <div class="input-group">
        <label>Email Address</label>
        <input type="email" name="login-email" required placeholder="Enter your email"/>
      </div>
      <div class="input-group">
        <label>Password</label>
        <input type="password" name="login-password" required placeholder="Enter your password"/>
      </div>
      <div class="form-options">
        <label class="remember-me"><input type="checkbox"/> Remember me</label>
        <a href="#" class="forgot-link" onclick="toggleForgotPanel(true)">Forgot Password?</a>
      </div>
      <button type="submit" class="btn-auth-submit">Enter Store</button>
    </form>

    <form id="form-signup" class="auth-form" method="POST" action="login.php">
      <input type="hidden" name="action" value="signup">
      <div class="input-group">
        <label>Full Name</label>
        <input type="text" name="signup-name" required placeholder="Enter your name"/>
      </div>
      <div class="input-group">
        <label>Email Address</label>
        <input type="email" name="signup-email" required placeholder="Enter your email address"/>
      </div>
      <div class="input-group">
        <label>Password</label>
        <input type="password" name="signup-password" required placeholder="Create a password"/>
      </div>
      <ul class="password-requirements">
        <li>Must be at least 3 characters long</li>
      </ul>
      <button type="submit" class="btn-auth-submit">Create Account</button>
    </form>

    <div class="divider">Or connect with</div>
    <div class="social-auth-grid">
      <button class="btn-social" type="button" onclick="alert('Google Auth connection initialized...')">
        <svg viewBox="0 0 24 24"><path fill="#EA4335" d="M12.24 10.285V14.4h6.887c-.315 1.886-2.135 5.542-6.887 5.542-4.09 0-7.43-3.39-7.43-7.57s3.34-7.57 7.43-7.57c2.33 0 3.89.97 4.78 1.83l3.255-3.14C18.165 1.57 15.42 1 12.24 1 6.033 1 1 6.033 1 12.24s5.033 11.24 11.24 11.24c6.478 0 10.793-4.537 10.793-10.986 0-.746-.08-1.32-.176-1.754H12.24z"/></svg>
        Continue with Google
      </button>
    </div>

    <div class="forgot-panel" id="panel-forgot">
      <h2>Reset Password</h2>
      <p>Enter your account email address below, and our store system will automatically dispatch a secure recovery link.</p>
      <form id="form-forgot" onsubmit="alert('Simulated backend reset request initialized...')">
        <div class="input-group" style="margin-bottom: 1.5rem;">
          <label>Account Email</label>
          <input type="email" required placeholder="yourname@domain.com"/>
        </div>
        <button type="submit" class="btn-auth-submit" style="width: 100%;">Send Recovery Link</button>
      </form>
      <button class="btn-back-to-login" onclick="toggleForgotPanel(false)">Back to Log In</button>
    </div>

  </div>
</div>

<footer>
  <p>© 2026 BoomPlay Store 1886. Engineered for High-Fidelity Listening.</p>
</footer>

<script>
  // Display backend validation alerts if $message is set by PHP
  <?php if (!empty($message)): ?>
    alert("<?php echo addslashes($message); ?>");
  <?php endif; ?>

  function switchTab(mode) {
    const tabLogin = document.getElementById('tab-login');
    const tabSignup = document.getElementById('tab-signup');
    const formLogin = document.getElementById('form-login');
    const formSignup = document.getElementById('form-signup');
    if (mode === 'login') {
      tabLogin.classList.add('active'); tabSignup.classList.remove('active');
      formLogin.classList.add('active'); formSignup.classList.remove('active');
    } else {
      tabSignup.classList.add('active'); tabLogin.classList.remove('active');
      formSignup.classList.add('active'); formLogin.classList.remove('active');
    }
  }

  function toggleForgotPanel(shouldShow) {
    const forgotPanel = document.getElementById('panel-forgot');
    forgotPanel.classList.toggle('open', shouldShow);
  }
</script>
</body>
</html>