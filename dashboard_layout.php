<?php
require_once 'includes/functions.php';

$student = currentStudent();
$college = currentCollege();

if ($student) {
    $menu = [
        'student_dashboard.php' => 'Dashboard',
        'student_courses.php' => 'My Courses',
        'student_results.php' => 'My Results',
        'student_profile.php' => 'Profile',
    ];
    $title = $student['full_name'];
    $subtitle = 'Student Portal';
} else {
    $menu = [
        'college_dashboard.php' => 'Dashboard',
        'manage_students.php' => 'Manage Students',
        'manage_courses.php' => 'Manage Courses',
        'manage_results.php' => 'Manage Results',
        'manage_announcements.php' => 'Announcements',
    ];
    $title = $college['college_name'] ?? 'College Admin';
    $subtitle = 'College Administration';
}
?>
<?php require_once 'includes/header.php'; ?>
<div class="dashboard-shell">
    <aside class="sidebar">
        <div class="brand">
            <div class="brand-mark">CM</div>
            <div class="brand-copy">
                <h2><?= e($title) ?></h2>
                <span><?= e($subtitle) ?></span>
            </div>
        </div>
        <nav>
            <?php foreach ($menu as $link => $label): ?>
                <a class="<?= basename($_SERVER['PHP_SELF']) === $link ? 'active' : '' ?>" href="<?= e($link) ?>"><?= e($label) ?></a>
            <?php endforeach; ?>
            <form method="post" action="logout.php" style="margin: 0;">
                <?= csrfField() ?>
                <button type="submit" style="width: 100%; text-align: left; padding: 12px 14px; border-radius: 16px; background: transparent; box-shadow: none; color: var(--muted);">Logout</button>
            </form>
        </nav>
    </aside>
    <main class="content">
