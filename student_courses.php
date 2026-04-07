<?php
require_once 'includes/functions.php';
$student = requireStudent();
$pageTitle = 'My Courses';
$courses = fetchStudentEnrollments((int) $student['id']);
require_once 'dashboard_layout.php';
?>
<div class="page-head">
    <div>
        <h1>My Courses</h1>
        <p class="muted">Courses enrolled for your current academic journey.</p>
    </div>
</div>
<div class="table-card wide-card">
    <table>
        <thead><tr><th>Course Code</th><th>Course Name</th><th>Department</th><th>College</th><th>Status</th></tr></thead>
        <tbody>
            <?php if ($courses): ?>
                <?php foreach ($courses as $course): ?>
                    <tr>
                        <td><?= e($course['course_code']) ?></td>
                        <td><?= e($course['course_name']) ?></td>
                        <td><?= e($course['department']) ?></td>
                        <td><?= e($course['college_name']) ?></td>
                        <td><span class="pill"><?= e($course['status']) ?></span></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="5">No course enrollments yet.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?php require_once 'dashboard_footer.php'; ?>
