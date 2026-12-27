<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}
function require_login() {
    if (empty($_SESSION["user_id"])) {
        header("Location: index.php");
        exit;
    }
}
function require_admin() {
    require_login();
    if (($_SESSION["role"] ?? "student") !== "admin") {
        http_response_code(403);
        exit("Access denied. Administrator account required.");
    }
}
function flash($message, $type = "success") {
    $_SESSION["flash"] = ["message" => $message, "type" => $type];
}
function show_flash() {
    if (!empty($_SESSION["flash"])) {
        $f = $_SESSION["flash"];
        echo '<div class="alert ' . e($f["type"]) . '">' . e($f["message"]) . '</div>';
        unset($_SESSION["flash"]);
    }
}
