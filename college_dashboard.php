<?php
require_once 'includes/functions.php';
$college = requireCollege();
$pageTitle = 'College Dashboard';

$studentCount = countTable('students', 'college_id = ?', [(int) $college['id']]);
$courseCount = countTable('courses', 'college_id = ?', [(int) $college['id']]);
$resultCount = countTable('results', 'college_id = ?', [(int) $college['id']]);
$announcementCount = countTable('announcements', 'college_id = ?', [(int) $college['id']]);
$announcements = fetchAnnouncements((int) $college['id']);

require_once 'dashboard_layout.php';
?>
<div class="page-head">
    <div>
        <h1><?= e($college['college_name']) ?> Dashboard</h1>
        <p class="muted">Manage academics, students, and campus communication from one place.</p>
    </div>
    <span class="pill"><?= e($college['principal_name']) ?></span>
</div>

<section class="dashboard-grid" style="grid-template-columns: repeat(4, minmax(0, 1fr));">
    <article class="dashboard-card"><h3>Students</h3><strong><?= $studentCount ?></strong><p class="muted">Registered under your college</p></article>
    <article class="dashboard-card"><h3>Courses</h3><strong><?= $courseCount ?></strong><p class="muted">Created and managed by your admin team</p></article>
    <article class="dashboard-card"><h3>Results</h3><strong><?= $resultCount ?></strong><p class="muted">Published academic records</p></article>
    <article class="dashboard-card"><h3>Announcements</h3><strong><?= $announcementCount ?></strong><p class="muted">Messages delivered to students</p></article>
</section>

<section class="section">
    <div class="table-card wide-card">
        <h3>Recent Announcements</h3>
        <table>
            <thead><tr><th>Title</th><th>Body</th><th>Date</th></tr></thead>
            <tbody>
                <?php if ($announcements): ?>
                    <?php foreach (array_slice($announcements, 0, 5) as $notice): ?>
                        <tr>
                            <td><?= e($notice['title']) ?></td>
                            <td><?= e($notice['body']) ?></td>
                            <td><?= e(date('d M Y', strtotime($notice['created_at']))) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="3">No announcements posted yet.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require_once 'dashboard_footer.php'; ?>
