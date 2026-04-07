<?php
require_once 'includes/functions.php';

if (isPost()) {
    try {
        verifyCsrf();

        $role = $_POST['role'] ?? '';

        if ($role === 'student') {
            $collegeId = filter_var($_POST['college_id'] ?? null, FILTER_VALIDATE_INT);
            $fullName = trim((string) ($_POST['full_name'] ?? ''));
            $email = filter_var(trim((string) ($_POST['email'] ?? '')), FILTER_VALIDATE_EMAIL);
            $phone = trim((string) ($_POST['phone'] ?? ''));
            $gender = trim((string) ($_POST['gender'] ?? ''));
            $department = trim((string) ($_POST['department'] ?? ''));
            $semester = trim((string) ($_POST['semester'] ?? ''));
            $password = (string) ($_POST['password'] ?? '');

            if (!$collegeId || $email === false || $fullName === '' || $phone === '' || $department === '' || $semester === '' || strlen($password) < 6) {
                throw new InvalidArgumentException('Please complete all student fields with valid values.');
            }

            if (!in_array($gender, ['Male', 'Female', 'Other'], true)) {
                throw new InvalidArgumentException('Please select a valid gender.');
            }

            $collegeCheck = db()->prepare('SELECT COUNT(*) FROM colleges WHERE id = ?');
            $collegeCheck->execute([$collegeId]);
            if (!(int) $collegeCheck->fetchColumn()) {
                throw new InvalidArgumentException('Please select an existing college.');
            }

            $stmt = db()->prepare('INSERT INTO students (college_id, full_name, email, phone, gender, department, semester, password_hash)
                                   VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
            $stmt->execute([
                $collegeId,
                $fullName,
                $email,
                $phone,
                $gender,
                $department,
                $semester,
                password_hash($password, PASSWORD_DEFAULT),
            ]);
            flash('success', 'Student account created successfully. Please log in.');
            redirect('student_login.php');
        }

        if ($role === 'college') {
            $collegeName = trim((string) ($_POST['college_name'] ?? ''));
            $email = filter_var(trim((string) ($_POST['email'] ?? '')), FILTER_VALIDATE_EMAIL);
            $phone = trim((string) ($_POST['phone'] ?? ''));
            $address = trim((string) ($_POST['address'] ?? ''));
            $principalName = trim((string) ($_POST['principal_name'] ?? ''));
            $password = (string) ($_POST['password'] ?? '');

            if ($email === false || $collegeName === '' || $phone === '' || $address === '' || $principalName === '' || strlen($password) < 6) {
                throw new InvalidArgumentException('Please complete all college fields with valid values.');
            }

            $stmt = db()->prepare('INSERT INTO colleges (college_name, email, phone, address, principal_name, password_hash)
                                   VALUES (?, ?, ?, ?, ?, ?)');
            $stmt->execute([
                $collegeName,
                $email,
                $phone,
                $address,
                $principalName,
                password_hash($password, PASSWORD_DEFAULT),
            ]);
            flash('success', 'College account created successfully. Please log in.');
            redirect('college_login.php');
        }

        throw new InvalidArgumentException('Invalid registration role.');
    } catch (Throwable $e) {
        flash('error', $e instanceof InvalidArgumentException ? $e->getMessage() : 'Registration failed. Email may already exist.');
        redirect('register.php');
    }
}

$pageTitle = 'Register';
$colleges = db()->query('SELECT id, college_name FROM colleges ORDER BY college_name')->fetchAll();
$error = flash('error');
require_once 'includes/header.php';
?>
<div class="auth-wrap" data-tab-group>
    <section class="auth-showcase">
        <div>
            <div class="brand">
                <div class="brand-mark">CM</div>
                <div class="brand-copy">
                    <h2>CampusSphere</h2>
                    <span>Smart onboarding for colleges and students</span>
                </div>
            </div>
            <h1>Open the door to a more organized campus.</h1>
            <p>Create student and college accounts from one shared registration experience.</p>
        </div>
        <div class="auth-points">
            <div class="auth-point">Student registration with department and semester details</div>
            <div class="auth-point">College registration with admin credentials and profile data</div>
            <div class="auth-point">Ready for MySQL-backed dashboard modules immediately after setup</div>
        </div>
    </section>
    <section class="auth-panel">
        <div class="form-card">
            <div class="tabs">
                <button type="button" class="tab-btn active" data-tab-target="#student-register">Student Register</button>
                <button type="button" class="tab-btn" data-tab-target="#college-register">College Register</button>
            </div>
            <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>

            <div id="student-register" class="tab-pane active">
                <h3>Create Student Account</h3>
                <form method="post">
                    <?= csrfField() ?>
                    <input type="hidden" name="role" value="student">
                    <div class="grid-2">
                        <label>Full Name<input type="text" name="full_name" required></label>
                        <label>Email Address<input type="email" name="email" required></label>
                    </div>
                    <div class="grid-2">
                        <label>Phone Number<input type="text" name="phone" required></label>
                        <label>Gender
                            <select name="gender" required>
                                <option value="">Select gender</option>
                                <option>Male</option>
                                <option>Female</option>
                                <option>Other</option>
                            </select>
                        </label>
                    </div>
                    <div class="grid-3">
                        <label>Department<input type="text" name="department" required></label>
                        <label>Semester<input type="text" name="semester" required></label>
                        <label>College
                            <select name="college_id" required>
                                <option value="">Select college</option>
                                <?php foreach ($colleges as $college): ?>
                                    <option value="<?= $college['id'] ?>"><?= e($college['college_name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </label>
                    </div>
                    <label>Password<input type="password" name="password" minlength="6" required></label>
                    <button type="submit">Register Student</button>
                </form>
            </div>

            <div id="college-register" class="tab-pane">
                <h3>Create College Account</h3>
                <form method="post">
                    <?= csrfField() ?>
                    <input type="hidden" name="role" value="college">
                    <div class="grid-2">
                        <label>College Name<input type="text" name="college_name" required></label>
                        <label>Admin Email<input type="email" name="email" required></label>
                    </div>
                    <div class="grid-2">
                        <label>Phone Number<input type="text" name="phone" required></label>
                        <label>Principal Name<input type="text" name="principal_name" required></label>
                    </div>
                    <label>Address<textarea name="address" required></textarea></label>
                    <label>Password<input type="password" name="password" minlength="6" required></label>
                    <button type="submit">Register College</button>
                </form>
            </div>
            <p class="helper">Already have an account? <a href="student_login.php">Student login</a> or <a href="college_login.php">college login</a>.</p>
        </div>
    </section>
</div>
<?php require_once 'includes/footer.php'; ?>
