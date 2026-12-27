<?php
require_once "config.php"; require_once "includes/functions.php"; require_login();
$s=$pdo->prepare("SELECT full_name,student_number,email,created_at FROM users WHERE id=?"); $s->execute([$_SESSION["user_id"]]); $u=$s->fetch();
$pageTitle="My Profile | Smart University"; require "includes/header.php";
?>
<div class="app-layout"><?php require "includes/sidebar.php"; ?><main class="main-content"><header class="topbar"><div><p class="eyebrow">ACCOUNT SETTINGS</p><h1>My profile</h1></div></header><section class="panel profile-panel"><div class="large-avatar"><?= e(strtoupper(substr($u["full_name"],0,1))) ?></div><h2><?= e($u["full_name"]) ?></h2><p class="muted">Student account</p><div class="profile-details"><div><small>Student number</small><b><?= e($u["student_number"]) ?></b></div><div><small>Email address</small><b><?= e($u["email"]) ?></b></div><div><small>Member since</small><b><?= e(date("d M Y",strtotime($u["created_at"]))) ?></b></div></div></section></main></div><?php require "includes/footer.php"; ?>
