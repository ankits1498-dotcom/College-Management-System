<?php
require_once 'includes/functions.php';
$student = requireStudent();

$pageTitle = 'Student Dashboard';
$courses = fetchStudentEnrollments((int) $student['id']);
$results = fetchStudentResults((int) $student['id']);
$announcements = fetchAnnouncements((int) $student['college_id']);

require_once 'dashboard_layout.php';
?>
<div class="page-head">
    <div>
        <h1>Welcome back, <?= e($student['full_name']) ?></h1>
        <p class="muted">Track your academic journey from a calm and organized dashboard.</p>
    </div>
    <span class="pill"><?= e($student['department']) ?> | Semester <?= e($student['semester']) ?></span>
</div>

<section class="dashboard-grid" style="grid-template-columns: repeat(3, minmax(0, 1fr));">
    <article class="dashboard-card"><h3>Enrolled Courses</h3><strong><?= count($courses) ?></strong><p class="muted">Active courses linked to your account.</p></article>
    <article class="dashboard-card"><h3>Published Results</h3><strong><?= count($results) ?></strong><p class="muted">Grades released by your college.</p></article>
    <article class="dashboard-card"><h3>Announcements</h3><strong><?= count($announcements) ?></strong><p class="muted">Latest notices from your institution.</p></article>
</section>

<section class="section">
    <div class="table-card wide-card">
        <h3>Recent Announcements</h3>
        <table>
            <thead><tr><th>Title</th><th>Notice</th><th>Date</th></tr></thead>
            <tbody>
                <?php if ($announcements): ?>
                    <?php foreach (array_slice($announcements, 0, 5) as $item): ?>
                        <tr>
                            <td><?= e($item['title']) ?></td>
                            <td><?= e($item['body']) ?></td>
                            <td><?= e(date('d M Y', strtotime($item['created_at']))) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="3">No announcements available.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require_once 'dashboard_footer.php'; ?>
