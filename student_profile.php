<?php
require_once 'includes/functions.php';
$student = requireStudent();

if (isPost()) {
    try {
        verifyCsrf();

        $fullName = trim((string) ($_POST['full_name'] ?? ''));
        $phone = trim((string) ($_POST['phone'] ?? ''));
        $gender = trim((string) ($_POST['gender'] ?? ''));
        $department = trim((string) ($_POST['department'] ?? ''));
        $semester = trim((string) ($_POST['semester'] ?? ''));

        if ($fullName === '' || $phone === '' || $department === '' || $semester === '') {
            throw new InvalidArgumentException('Please complete all profile fields.');
        }

        if (!in_array($gender, ['Male', 'Female', 'Other'], true)) {
            throw new InvalidArgumentException('Please select a valid gender.');
        }

        $stmt = db()->prepare('UPDATE students SET full_name = ?, phone = ?, gender = ?, department = ?, semester = ? WHERE id = ?');
        $stmt->execute([
            $fullName,
            $phone,
            $gender,
            $department,
            $semester,
            (int) $student['id'],
        ]);

        $_SESSION['student'] = array_merge($student, [
            'full_name' => $fullName,
            'phone' => $phone,
            'gender' => $gender,
            'department' => $department,
            'semester' => $semester,
        ]);
        flash('success', 'Profile updated successfully.');
    } catch (Throwable $e) {
        flash('error', $e instanceof InvalidArgumentException ? $e->getMessage() : 'Profile update failed.');
    }

    redirect('student_profile.php');
}

$student = requireStudent();
$pageTitle = 'Student Profile';
$success = flash('success');
$error = flash('error');
require_once 'dashboard_layout.php';
?>
<div class="page-head">
    <div>
        <h1>Profile Settings</h1>
        <p class="muted">Keep your student information accurate and current.</p>
    </div>
</div>
<div class="form-card wide-card">
    <h3>Update Profile</h3>
    <?php if ($success): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>
    <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
    <form method="post">
        <?= csrfField() ?>
        <div class="grid-2">
            <label>Full Name<input type="text" name="full_name" value="<?= e($student['full_name']) ?>" required></label>
            <label>Email Address<input type="email" value="<?= e($student['email']) ?>" disabled></label>
        </div>
        <div class="grid-3">
            <label>Phone Number<input type="text" name="phone" value="<?= e($student['phone']) ?>" required></label>
            <label>Gender
                <select name="gender" required>
                    <option value="Male" <?= $student['gender'] === 'Male' ? 'selected' : '' ?>>Male</option>
                    <option value="Female" <?= $student['gender'] === 'Female' ? 'selected' : '' ?>>Female</option>
                    <option value="Other" <?= $student['gender'] === 'Other' ? 'selected' : '' ?>>Other</option>
                </select>
            </label>
            <label>Semester<input type="text" name="semester" value="<?= e($student['semester']) ?>" required></label>
        </div>
        <label>Department<input type="text" name="department" value="<?= e($student['department']) ?>" required></label>
        <button type="submit">Save Changes</button>
    </form>
</div>
<?php require_once 'dashboard_footer.php'; ?>
