<?php
require_once 'includes/functions.php';
$college = requireCollege();

if (isPost() && ($_POST['action'] ?? '') === 'enroll') {
    try {
        verifyCsrf();

        $studentId = filter_var($_POST['student_id'] ?? null, FILTER_VALIDATE_INT);
        $courseId = filter_var($_POST['course_id'] ?? null, FILTER_VALIDATE_INT);

        if (!$studentId || !$courseId) {
            throw new InvalidArgumentException('Please select both a student and a course.');
        }

        $studentCheck = db()->prepare('SELECT COUNT(*) FROM students WHERE id = ? AND college_id = ?');
        $studentCheck->execute([$studentId, (int) $college['id']]);

        $courseCheck = db()->prepare('SELECT COUNT(*) FROM courses WHERE id = ? AND college_id = ?');
        $courseCheck->execute([$courseId, (int) $college['id']]);

        if (!(int) $studentCheck->fetchColumn() || !(int) $courseCheck->fetchColumn()) {
            throw new RuntimeException('Invalid student or course.');
        }

        $stmt = db()->prepare('INSERT INTO enrollments (student_id, course_id, status) VALUES (?, ?, ?)');
        $stmt->execute([$studentId, $courseId, 'Active']);
        flash('success', 'Student enrolled successfully.');
    } catch (Throwable $e) {
        flash('error', $e instanceof InvalidArgumentException ? $e->getMessage() : 'Enrollment failed. The student may already be enrolled in this course.');
    }
    redirect('manage_students.php');
}

$pageTitle = 'Manage Students';
$studentsStmt = db()->prepare('SELECT * FROM students WHERE college_id = ? ORDER BY created_at DESC');
$studentsStmt->execute([(int) $college['id']]);
$students = $studentsStmt->fetchAll();

$coursesStmt = db()->prepare('SELECT * FROM courses WHERE college_id = ? ORDER BY course_name');
$coursesStmt->execute([(int) $college['id']]);
$courses = $coursesStmt->fetchAll();

$success = flash('success');
$error = flash('error');
require_once 'dashboard_layout.php';
?>
<div class="page-head">
    <div>
        <h1>Manage Students</h1>
        <p class="muted">Review student registrations and assign courses.</p>
    </div>
</div>

<div class="info-grid" style="grid-template-columns: 1.1fr 0.9fr;">
    <div class="table-card wide-card">
        <h3>Registered Students</h3>
        <?php if ($success): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>
        <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
        <table>
            <thead><tr><th>Name</th><th>Email</th><th>Department</th><th>Semester</th></tr></thead>
            <tbody>
                <?php if ($students): ?>
                    <?php foreach ($students as $student): ?>
                        <tr>
                            <td><?= e($student['full_name']) ?></td>
                            <td><?= e($student['email']) ?></td>
                            <td><?= e($student['department']) ?></td>
                            <td><?= e($student['semester']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="4">No students registered yet.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="form-card wide-card">
        <h3>Enroll Student in Course</h3>
        <form method="post">
            <?= csrfField() ?>
            <input type="hidden" name="action" value="enroll">
            <label>Student
                <select name="student_id" required>
                    <option value="">Select student</option>
                    <?php foreach ($students as $student): ?>
                        <option value="<?= $student['id'] ?>"><?= e($student['full_name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>Course
                <select name="course_id" required>
                    <option value="">Select course</option>
                    <?php foreach ($courses as $course): ?>
                        <option value="<?= $course['id'] ?>"><?= e($course['course_name']) ?> (<?= e($course['course_code']) ?>)</option>
                    <?php endforeach; ?>
                </select>
            </label>
            <button type="submit">Enroll Student</button>
        </form>
    </div>
</div>
<?php require_once 'dashboard_footer.php'; ?>
