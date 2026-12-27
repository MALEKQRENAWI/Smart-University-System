<aside class="sidebar">
  <a class="side-brand" href="dashboard.php"><span class="brand-mark small">SU</span><span>Smart University<small>ACADEMIC PORTAL</small></span></a>
  <div class="side-label">WORKSPACE</div>
  <a class="nav-link" href="dashboard.php">▦ <span>Overview</span></a>
  <a class="nav-link" href="courses.php">▤ <span>Course Catalog</span></a>
  <a class="nav-link" href="my_courses.php">▣ <span>My Courses</span></a>
  <a class="nav-link" href="grades.php">▥ <span>Grades</span></a>
  <a class="nav-link" href="schedule.php">◷ <span>Schedule</span></a>
  <a class="nav-link" href="profile.php">◎ <span>My Profile</span></a>
  <?php if (($_SESSION["role"] ?? "") === "admin"): ?>
    <div class="side-label admin-label">ADMINISTRATION</div>
    <a class="nav-link" href="admin.php">⚙ <span>Admin Panel</span></a>
  <?php endif; ?>
  <a class="nav-link logout-link" href="logout.php">↪ <span>Sign out</span></a>
</aside>
