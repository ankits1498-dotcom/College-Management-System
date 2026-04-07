<?php
require_once 'includes/functions.php';
$college = requireCollege();

if (isPost()) {
    try {
        verifyCsrf();

        $courseName = trim((string) ($_POST['course_name'] ?? ''));
        $courseCode = strtoupper(trim((string) ($_POST['course_code'] ?? '')));
        $department = trim((string) ($_POST['department'] ?? ''));
        $credits = filter_var($_POST['credits'] ?? null, FILTER_VALIDATE_INT);

        if ($courseName === '' || $courseCode === '' || $department === '' || $credits === false || $credits < 1 || $credits > 10) {
            throw new InvalidArgumentException('Please enter valid course details.');
        }

        $stmt = db()->prepare('INSERT INTO courses (college_id, course_name, course_code, department, credits) VALUES (?, ?, ?, ?, ?)');
        $stmt->execute([
            (int) $college['id'],
            $courseName,
            $courseCode,
            $department,
            $credits,
        ]);
        flash('success', 'Course created successfully.');
    } catch (Throwable $e) {
        flash('error', $e instanceof InvalidArgumentException ? $e->getMessage() : 'Course creation failed. Please check your inputs.');
    }
    redirect('manage_courses.php');
}

$pageTitle = 'Manage Courses';
$coursesStmt = db()->prepare('SELECT * FROM courses WHERE college_id = ? ORDER BY created_at DESC');
$coursesStmt->execute([(int) $college['id']]);
$courses = $coursesStmt->fetchAll();
$success = flash('success');
$error = flash('error');
require_once 'dashboard_layout.php';
?>
<div class="page-head">
    <div>
        <h1>Manage Courses</h1>
        <p class="muted">Create and maintain the academic catalog for your college.</p>
    </div>
</div>
<div class="info-grid" style="grid-template-columns: 0.9fr 1.1fr;">
    <div class="form-card wide-card">
        <h3>Add New Course</h3>
        <?php if ($success): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>
        <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
        <form method="post">
            <?= csrfField() ?>
            <label>Course Name<input type="text" name="course_name" required></label>
            <div class="grid-2">
                <label>Course Code<input type="text" name="course_code" required></label>
                <label>Credits<input type="number" name="credits" min="1" max="10" required></label>
            </div>
            <label>Department<input type="text" name="department" required></label>
            <button type="submit">Save Course</button>
        </form>
    </div>
    <div class="table-card wide-card">
        <h3>Course List</h3>
        <table>
            <thead><tr><th>Course</th><th>Code</th><th>Department</th><th>Credits</th></tr></thead>
            <tbody>
                <?php if ($courses): ?>
                    <?php foreach ($courses as $course): ?>
                        <tr>
                            <td><?= e($course['course_name']) ?></td>
                            <td><?= e($course['course_code']) ?></td>
                            <td><?= e($course['department']) ?></td>
                            <td><?= e($course['credits']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="4">No courses created yet.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require_once 'dashboard_footer.php'; ?>
