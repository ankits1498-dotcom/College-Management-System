<?php
require_once 'includes/functions.php';

if (isPost()) {
    verifyCsrf();

    $email = filter_var(trim((string) ($_POST['email'] ?? '')), FILTER_VALIDATE_EMAIL);
    $password = (string) ($_POST['password'] ?? '');

    if ($email === false || $password === '') {
        flash('error', 'Please enter a valid email and password.');
        redirect('college_login.php');
    }

    $stmt = db()->prepare('SELECT * FROM colleges WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    $college = $stmt->fetch();

    if ($college && password_verify($password, $college['password_hash'])) {
        logoutAll();
        regenerateSession();
        $_SESSION['college'] = $college;
        redirect('college_dashboard.php');
    }

    flash('error', 'Invalid college email or password.');
    redirect('college_login.php');
}

$pageTitle = 'College Login';
$error = flash('error');
$success = flash('success');
require_once 'includes/header.php';
?>
<div class="auth-wrap">
    <section class="auth-showcase">
        <div>
            <div class="brand">
                <div class="brand-mark">CL</div>
                <div class="brand-copy">
                    <h2>College Admin</h2>
                    <span>Manage students, courses, results, and notices</span>
                </div>
            </div>
            <h1>Lead your campus from one unified admin space.</h1>
            <p>Create courses, update student records, publish grades, and post college announcements.</p>
        </div>
        <div class="auth-points">
            <div class="auth-point">Separate college administrator access</div>
            <div class="auth-point">Course, result, and announcement management</div>
            <div class="auth-point">Scalable starter architecture for more modules</div>
        </div>
    </section>
    <section class="auth-panel">
        <div class="form-card">
            <h3>College Login</h3>
            <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
            <?php if ($success): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>
            <form method="post">
                <?= csrfField() ?>
                <label>Admin Email<input type="email" name="email" required></label>
                <label>Password<input type="password" name="password" required></label>
                <button type="submit">Login as College</button>
            </form>
            <p class="helper">Need a college account? <a href="register.php">Register your college</a>.</p>
        </div>
    </section>
</div>
<?php require_once 'includes/footer.php'; ?>
