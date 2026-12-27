<?php
require_once "config.php";
require_once "includes/functions.php";
if (!empty($_SESSION["user_id"])) { header("Location: dashboard.php"); exit; }
$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $stmt = $pdo->prepare("SELECT id, full_name, password, role FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user["password"])) {
        session_regenerate_id(true);
        $_SESSION["user_id"] = $user["id"];
        $_SESSION["user_name"] = $user["full_name"];
        $_SESSION["role"] = $user["role"];
        header("Location: dashboard.php"); exit;
    }
    $error = "The email or password you entered is incorrect.";
}
$pageTitle = "Sign In | Smart University";
require "includes/header.php";
?>
<main class="auth-shell">
  <section class="auth-visual"><div class="visual-content"><div class="brand-mark">SU</div><p class="eyebrow light">LEARN · GROW · ACHIEVE</p><h2>Your academic journey,<br>all in one place.</h2><p>One connected space for courses, grades and campus life.</p></div><div class="visual-bottom">SMART UNIVERSITY SYSTEM · 2026</div></section>
  <section class="auth-side"><div class="auth-box"><p class="eyebrow">STUDENT PORTAL</p><h1>Welcome back</h1><p class="muted">Sign in to continue to your dashboard.</p>
    <?php show_flash(); ?><?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
    <form method="post">
      <label>Email address</label><input type="email" name="email" placeholder="you@university.edu" required>
      <label>Password</label><input type="password" name="password" placeholder="Enter your password" required>
      <button class="btn primary full">Sign in to portal</button>
    </form>
    <p class="auth-switch">New to Smart University? <a href="register.php">Create an account</a></p>
  </div></section>
</main>
<?php require "includes/footer.php"; ?>
