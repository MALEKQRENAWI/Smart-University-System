<?php
require_once "config.php";
require_once "includes/functions.php";
$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["full_name"] ?? "");
    $sid = trim($_POST["student_number"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm = $_POST["confirm_password"] ?? "";
    if ($password !== $confirm) $error = "Passwords do not match.";
    elseif (strlen($password) < 8) $error = "Use a password with at least 8 characters.";
    else {
        try {
            $stmt = $pdo->prepare("INSERT INTO users (full_name, student_number, email, password, role) VALUES (?, ?, ?, ?, 'student')");
            $stmt->execute([$name, $sid, $email, password_hash($password, PASSWORD_DEFAULT)]);
            flash("Your account has been created. You can now sign in.");
            header("Location: index.php"); exit;
        } catch (PDOException $ex) { $error = "Email or student number is already registered."; }
    }
}
$pageTitle = "Create Account | Smart University";
require "includes/header.php";
?>
<main class="auth-page"><section class="auth-card"><a class="brand-mark" href="index.php">SU</a><p class="eyebrow">JOIN OUR COMMUNITY</p><h1>Create your account</h1><p class="muted">Set up your student portal access.</p>
<?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
<form method="post">
<label>Full name</label><input name="full_name" required maxlength="120" placeholder="Your full name">
<label>Student number</label><input name="student_number" required maxlength="40" placeholder="University ID">
<label>University email</label><input type="email" name="email" required placeholder="you@university.edu">
<label>Password</label><input type="password" name="password" minlength="8" required>
<label>Confirm password</label><input type="password" name="confirm_password" minlength="8" required>
<button class="btn primary full">Create account</button>
</form><p class="auth-switch">Already registered? <a href="index.php">Sign in</a></p></section></main>
<?php require "includes/footer.php"; ?>
