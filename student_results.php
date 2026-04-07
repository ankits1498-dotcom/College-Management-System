<?php
require_once 'includes/functions.php';
$student = requireStudent();
$pageTitle = 'My Results';
$results = fetchStudentResults((int) $student['id']);
require_once 'dashboard_layout.php';
?>
<div class="page-head">
    <div>
        <h1>My Results</h1>
        <p class="muted">Published grades and performance overview.</p>
    </div>
</div>
<div class="table-card wide-card">
    <table>
        <thead><tr><th>Course</th><th>Semester</th><th>Marks</th><th>Grade</th><th>College</th></tr></thead>
        <tbody>
            <?php if ($results): ?>
                <?php foreach ($results as $result): ?>
                    <tr>
                        <td><?= e($result['course_name']) ?> (<?= e($result['course_code']) ?>)</td>
                        <td><?= e($result['semester']) ?></td>
                        <td><?= e($result['marks']) ?></td>
                        <td><span class="pill"><?= e($result['grade']) ?></span></td>
                        <td><?= e($result['college_name']) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="5">Results have not been published yet.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?php require_once 'dashboard_footer.php'; ?>
