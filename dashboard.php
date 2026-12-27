<?php
require_once "config.php"; require_once "includes/functions.php"; require_login();
$uid = $_SESSION["user_id"];
$stmt = $pdo->prepare("SELECT COUNT(*) FROM enrollments WHERE user_id=?"); $stmt->execute([$uid]); $courseCount = (int)$stmt->fetchColumn();
$stmt = $pdo->prepare("SELECT COALESCE(SUM(c.credit_hours),0) FROM enrollments e JOIN courses c ON c.id=e.course_id WHERE e.user_id=?"); $stmt->execute([$uid]); $hours = (int)$stmt->fetchColumn();
$stmt = $pdo->prepare("SELECT c.code,c.title,c.credit_hours FROM enrollments e JOIN courses c ON c.id=e.course_id WHERE e.user_id=? ORDER BY c.code LIMIT 5"); $stmt->execute([$uid]); $courses = $stmt->fetchAll();
$pageTitle = "Dashboard | Smart University"; require "includes/header.php";
?>
<div class="app-layout"><?php require "includes/sidebar.php"; ?><main class="main-content">
<header class="topbar"><div><p class="eyebrow">STUDENT WORKSPACE</p><h1>Overview</h1></div><div class="user-pill"><span class="avatar"><?= e(strtoupper(substr($_SESSION["user_name"],0,1))) ?></span><span><?= e($_SESSION["user_name"]) ?><small><?= e(ucfirst($_SESSION["role"])) ?></small></span></div></header>
<?php show_flash(); ?>
<section class="hero"><div><p class="eyebrow light">YOUR CAMPUS, CONNECTED</p><h2>Welcome back, <?= e($_SESSION["user_name"]) ?>.</h2><p>Stay on top of your semester and keep moving forward.</p></div><div class="hero-symbol">✦</div></section>
<section class="metric-grid"><article class="metric"><span class="metric-icon">▤</span><p>Enrolled courses</p><h3><?= $courseCount ?></h3><small>Current semester</small></article><article class="metric"><span class="metric-icon">◷</span><p>Credit hours</p><h3><?= $hours ?></h3><small>Registered credits</small></article><article class="metric"><span class="metric-icon">◎</span><p>Account type</p><h3 class="metric-word"><?= e(ucfirst($_SESSION["role"])) ?></h3><small>Portal access</small></article></section>
<section class="panel"><div class="panel-head"><div><p class="eyebrow">ACADEMIC OVERVIEW</p><h2>My enrolled courses</h2></div><a class="text-link" href="my_courses.php">View all →</a></div>
<?php if (!$courses): ?><div class="empty-state">You have not enrolled in any courses yet. <a href="courses.php">Browse the course catalog</a>.</div><?php else: ?><div class="table-wrap"><table><thead><tr><th>CODE</th><th>COURSE</th><th>CREDIT HOURS</th></tr></thead><tbody><?php foreach($courses as $c): ?><tr><td><b><?= e($c["code"]) ?></b></td><td><?= e($c["title"]) ?></td><td><?= (int)$c["credit_hours"] ?></td></tr><?php endforeach; ?></tbody></table></div><?php endif; ?></section>
</main></div><?php require "includes/footer.php"; ?>
