<?php
require_once "config.php"; require_once "includes/functions.php"; require_login();
if ($_SERVER["REQUEST_METHOD"]==="POST" && isset($_POST["course_id"])) {
    $cid=(int)$_POST["course_id"];
    $check=$pdo->prepare("SELECT id FROM enrollments WHERE user_id=? AND course_id=?"); $check->execute([$_SESSION["user_id"],$cid]);
    if ($check->fetch()) flash("You are already enrolled in this course.","error");
    else { try { $ins=$pdo->prepare("INSERT INTO enrollments(user_id,course_id) VALUES(?,?)"); $ins->execute([$_SESSION["user_id"],$cid]); flash("Course added to your schedule."); } catch(PDOException $e){flash("Could not enroll in this course.","error");} }
    header("Location: courses.php"); exit;
}
$courses=$pdo->query("SELECT c.*, (SELECT COUNT(*) FROM enrollments e WHERE e.course_id=c.id) AS enrolled FROM courses c ORDER BY c.code")->fetchAll();
$mine=$pdo->prepare("SELECT course_id FROM enrollments WHERE user_id=?"); $mine->execute([$_SESSION["user_id"]]); $myIds=array_column($mine->fetchAll(),"course_id");
$pageTitle="Course Catalog | Smart University"; require "includes/header.php";
?>
<div class="app-layout"><?php require "includes/sidebar.php"; ?><main class="main-content"><header class="topbar"><div><p class="eyebrow">ACADEMICS</p><h1>Course catalog</h1></div></header><?php show_flash(); ?><section class="panel"><div class="panel-head"><div><p class="eyebrow">EXPLORE LEARNING</p><h2>Available courses</h2></div><span class="chip"><?= count($courses) ?> courses</span></div><div class="course-grid">
<?php foreach($courses as $c): ?><article class="course-card"><div class="course-top"><span class="course-code"><?= e($c["code"]) ?></span><span class="chip"><?= (int)$c["credit_hours"] ?> credits</span></div><h3><?= e($c["title"]) ?></h3><p><?= e($c["description"]) ?></p><div class="course-meta"><span>Instructor: <?= e($c["instructor"]) ?></span><span><?= (int)$c["enrolled"] ?> enrolled</span></div>
<?php if(in_array($c["id"],$myIds)): ?><button class="btn enrolled full" disabled>✓ Enrolled</button><?php else: ?><form method="post"><input type="hidden" name="course_id" value="<?= (int)$c["id"] ?>"><button class="btn primary full">Enroll in course</button></form><?php endif; ?></article><?php endforeach; ?>
</div></section></main></div><?php require "includes/footer.php"; ?>
