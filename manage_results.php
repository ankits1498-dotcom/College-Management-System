<?php
require_once 'includes/functions.php';
$college = requireCollege();

if (isPost()) {
    try {
        verifyCsrf();

        $studentId = filter_var($_POST['student_id'] ?? null, FILTER_VALIDATE_INT);
        $courseId = filter_var($_POST['course_id'] ?? null, FILTER_VALIDATE_INT);
        $semester = trim((string) ($_POST['semester'] ?? ''));
        $marks = filter_var($_POST['marks'] ?? null, FILTER_VALIDATE_FLOAT);
        $grade = strtoupper(trim((string) ($_POST['grade'] ?? '')));

        if (!$studentId || !$courseId || $semester === '' || $marks === false || $marks < 0 || $marks > 100 || $grade === '') {
            throw new InvalidArgumentException('Please enter valid result details.');
        }

        $studentCheck = db()->prepare('SELECT COUNT(*) FROM students WHERE id = ? AND college_id = ?');
        $studentCheck->execute([$studentId, (int) $college['id']]);

        $courseCheck = db()->prepare('SELECT COUNT(*) FROM courses WHERE id = ? AND college_id = ?');
        $courseCheck->execute([$courseId, (int) $college['id']]);

        if (!(int) $studentCheck->fetchColumn() || !(int) $courseCheck->fetchColumn()) {
            throw new RuntimeException('Invalid student or course.');
        }

        $stmt = db()->prepare('INSERT INTO results (college_id, student_id, course_id, semester, marks, grade) VALUES (?, ?, ?, ?, ?, ?)');
        $stmt->execute([
            (int) $college['id'],
            $studentId,
            $courseId,
            $semester,
            $marks,
            $grade,
        ]);
        flash('success', 'Result published successfully.');
    } catch (Throwable $e) {
        flash('error', $e instanceof InvalidArgumentException ? $e->getMessage() : 'Result publishing failed. Please check your selections.');
    }
    redirect('manage_results.php');
}

$pageTitle = 'Manage Results';
$studentsStmt = db()->prepare('SELECT id, full_name FROM students WHERE college_id = ? ORDER BY full_name');
$studentsStmt->execute([(int) $college['id']]);
$students = $studentsStmt->fetchAll();

$coursesStmt = db()->prepare('SELECT id, course_name, course_code FROM courses WHERE college_id = ? ORDER BY course_name');
$coursesStmt->execute([(int) $college['id']]);
$courses = $coursesStmt->fetchAll();

$resultsStmt = db()->prepare('SELECT r.*, s.full_name, c.course_name, c.course_code
                              FROM results r
                              JOIN students s ON s.id = r.student_id
                              JOIN courses c ON c.id = r.course_id
                              WHERE r.college_id = ?
                              ORDER BY r.created_at DESC');
$resultsStmt->execute([(int) $college['id']]);
$results = $resultsStmt->fetchAll();

$success = flash('success');
$error = flash('error');
require_once 'dashboard_layout.php';
?>
<div class="page-head">
    <div>
        <h1>Manage Results</h1>
        <p class="muted">Publish grades and keep academic performance transparent.</p>
    </div>
</div>
<div class="info-grid" style="grid-template-columns: 0.95fr 1.05fr;">
    <div class="form-card wide-card">
        <h3>Publish Result</h3>
        <?php if ($success): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>
        <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
        <form method="post">
            <?= csrfField() ?>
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
            <div class="grid-3">
                <label>Semester<input type="text" name="semester" required></label>
                <label>Marks<input type="number" name="marks" step="0.01" min="0" max="100" required></label>
                <label>Grade<input type="text" name="grade" required></label>
            </div>
            <button type="submit">Publish Result</button>
        </form>
    </div>
    <div class="table-card wide-card">
        <h3>Published Results</h3>
        <table>
            <thead><tr><th>Student</th><th>Course</th><th>Semester</th><th>Marks</th><th>Grade</th></tr></thead>
            <tbody>
                <?php if ($results): ?>
                    <?php foreach ($results as $result): ?>
                        <tr>
                            <td><?= e($result['full_name']) ?></td>
                            <td><?= e($result['course_name']) ?> (<?= e($result['course_code']) ?>)</td>
                            <td><?= e($result['semester']) ?></td>
                            <td><?= e($result['marks']) ?></td>
                            <td><span class="pill"><?= e($result['grade']) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="5">No results published yet.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require_once 'dashboard_footer.php'; ?>
