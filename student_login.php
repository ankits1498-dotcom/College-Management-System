<?php
require_once 'includes/functions.php';

if (isPost()) {
    verifyCsrf();

    $email = filter_var(trim((string) ($_POST['email'] ?? '')), FILTER_VALIDATE_EMAIL);
    $password = (string) ($_POST['password'] ?? '');

    if ($email === false || $password === '') {
        flash('error', 'Please enter a valid email and password.');
        redirect('student_login.php');
    }

    $stmt = db()->prepare('SELECT * FROM students WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    $student = $stmt->fetch();

    if ($student && password_verify($password, $student['password_hash'])) {
        logoutAll();
        regenerateSession();
        $_SESSION['student'] = $student;
        redirect('student_dashboard.php');
    }

    flash('error', 'Invalid student email or password.');
    redirect('student_login.php');
}

$pageTitle = 'Student Login';
$error = flash('error');
$success = flash('success');
require_once 'includes/header.php';
?>
<div class="auth-wrap">
    <section class="auth-showcase">
        <div>
            <div class="brand">
                <div class="brand-mark">ST</div>
                <div class="brand-copy">
                    <h2>Student Portal</h2>
                    <span>Academic records, enrollments, and results</span>
                </div>
            </div>
            <h1>Everything a student needs in one place.</h1>
            <p>Check announcements, see your enrolled courses, and monitor academic performance.</p>
        </div>
        <div class="auth-points">
            <div class="auth-point">Secure student login</div>
            <div class="auth-point">Personal dashboard with profile and course details</div>
            <div class="auth-point">Access published results and notices instantly</div>
        </div>
    </section>
    <section class="auth-panel">
        <div class="form-card">
            <h3>Student Login</h3>
            <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
            <?php if ($success): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>
            <form method="post">
                <?= csrfField() ?>
                <label>Email Address<input type="email" name="email" required></label>
                <label>Password<input type="password" name="password" required></label>
                <button type="submit">Login as Student</button>
            </form>
            <p class="helper">New here? <a href="register.php">Create a student account</a>.</p>
        </div>
    </section>
</div>
<?php require_once 'includes/footer.php'; ?>
