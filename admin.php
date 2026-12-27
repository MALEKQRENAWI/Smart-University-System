<?php
require_once "config.php"; require_once "includes/functions.php"; require_admin();
if ($_SERVER["REQUEST_METHOD"]==="POST") {
    $action=$_POST["action"] ?? "";
    if ($action==="add_course") {
        $s=$pdo->prepare("INSERT INTO courses(code,title,description,instructor,credit_hours) VALUES(?,?,?,?,?)");
        try {$s->execute([trim($_POST["code"]),trim($_POST["title"]),trim($_POST["description"]),trim($_POST["instructor"]),(int)$_POST["credit_hours"]]); flash("Course created.");}
        catch(PDOException $e){flash("Course code already exists or data is invalid.","error");}
    } elseif ($action==="publish_grade") {
        $s=$pdo->prepare("INSERT INTO grades(user_id,course_id,grade,semester) VALUES(?,?,?,?)");
        try {$s->execute([(int)$_POST["user_id"],(int)$_POST["course_id"],trim($_POST["grade"]),trim($_POST["semester"])]); flash("Grade published.");}
        catch(PDOException $e){flash("Could not publish grade.","error");}
    }
    header("Location: admin.php"); exit;
}
$students=$pdo->query("SELECT id,full_name,student_number,email FROM users WHERE role='student' ORDER BY full_name")->fetchAll();
$courses=$pdo->query("SELECT id,code,title FROM courses ORDER BY code")->fetchAll();
$pageTitle="Admin Panel | Smart University"; require "includes/header.php";
?>
<div class="app-layout"><?php require "includes/sidebar.php"; ?><main class="main-content"><header class="topbar"><div><p class="eyebrow">SYSTEM CONTROL</p><h1>Admin panel</h1></div><span class="chip">Administrator</span></header><?php show_flash(); ?>
<div class="admin-grid"><section class="panel"><div class="panel-head"><h2>Add a course</h2></div><form method="post" class="admin-form"><input type="hidden" name="action" value="add_course"><label>Course code</label><input name="code" required placeholder="WEB201"><label>Course title</label><input name="title" required><label>Description</label><textarea name="description" rows="3"></textarea><label>Instructor</label><input name="instructor" required><label>Credit hours</label><input type="number" name="credit_hours" min="1" max="6" value="3" required><button class="btn primary">Create course</button></form></section>
<section class="panel"><div class="panel-head"><h2>Publish a grade</h2></div><form method="post" class="admin-form"><input type="hidden" name="action" value="publish_grade"><label>Student</label><select name="user_id" required><?php foreach($students as $st): ?><option value="<?= (int)$st["id"] ?>"><?= e($st["full_name"]." — ".$st["student_number"]) ?></option><?php endforeach; ?></select><label>Course</label><select name="course_id" required><?php foreach($courses as $c): ?><option value="<?= (int)$c["id"] ?>"><?= e($c["code"]." — ".$c["title"]) ?></option><?php endforeach; ?></select><label>Grade</label><select name="grade"><option>A</option><option>A-</option><option>B+</option><option>B</option><option>B-</option><option>C+</option><option>C</option><option>D</option><option>F</option></select><label>Semester</label><input name="semester" value="Spring 2026" required><button class="btn primary">Publish grade</button></form></section></div>
<section class="panel"><div class="panel-head"><h2>Registered students</h2><span class="chip"><?= count($students) ?> students</span></div><div class="table-wrap"><table><thead><tr><th>NAME</th><th>STUDENT NUMBER</th><th>EMAIL</th></tr></thead><tbody><?php foreach($students as $st): ?><tr><td><?= e($st["full_name"]) ?></td><td><?= e($st["student_number"]) ?></td><td><?= e($st["email"]) ?></td></tr><?php endforeach; ?></tbody></table></div></section>
</main></div><?php require "includes/footer.php"; ?>
