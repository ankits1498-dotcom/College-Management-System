<?php
require_once 'includes/functions.php';

$pageTitle = 'Elegant College Management System';
$studentCount = countTable('students');
$collegeCount = countTable('colleges');
$courseCount = countTable('courses');
$announcementCount = countTable('announcements');
$announcements = array_slice(fetchAnnouncements(), 0, 3);

require_once 'includes/header.php';
?>
<div class="shell">
    <header class="topbar">
        <div class="brand">
            <div class="brand-mark">CM</div>
            <div class="brand-copy">
                <h1>CampusSphere</h1>
                <span>College Management System</span>
            </div>
        </div>
        <nav class="nav">
            <a href="student_login.php">Student Login</a>
            <a href="college_login.php">College Login</a>
            <a class="active" href="register.php">Register</a>
        </nav>
    </header>

    <section class="hero">
        <div class="hero-panel hero-copy">
            <div class="eyebrow">Modern campus operations, simplified</div>
            <h2>Run admissions, academics, and student life from one beautiful dashboard.</h2>
            <p>This system gives students and college administrators a clean digital campus for enrollment, course tracking, results, announcements, and profile management.</p>
            <div class="hero-actions">
                <a class="btn btn-primary" href="register.php">Create Account</a>
                <a class="btn btn-secondary" href="#modules">Explore Modules</a>
            </div>
        </div>
        <aside class="hero-panel hero-side">
            <div class="floating-stat"><strong><?= $studentCount ?></strong><span class="muted">Registered students using the portal</span></div>
            <div class="floating-stat"><strong><?= $collegeCount ?></strong><span class="muted">Colleges managing academics and notices</span></div>
            <div class="floating-stat"><strong><?= $courseCount ?></strong><span class="muted">Courses available for enrollment and evaluation</span></div>
        </aside>
    </section>

    <section class="section">
        <div class="stats-grid">
            <article class="stats-card"><strong><?= $announcementCount ?></strong><span class="muted">Active announcement posts</span></article>
            <article class="stats-card"><strong>24/7</strong><span class="muted">Access to student and admin dashboards</span></article>
            <article class="stats-card"><strong>Secure</strong><span class="muted">Password-hashed authentication flow</span></article>
            <article class="stats-card"><strong>Unified</strong><span class="muted">Academics, admissions, and notices together</span></article>
        </div>
    </section>

    <section class="section" id="modules">
        <div class="section-head">
            <div>
                <h2>Necessary Modules</h2>
                <p class="muted">A complete starter system for everyday college administration.</p>
            </div>
        </div>
        <div class="feature-grid">
            <article class="feature-card glass-card"><h3>Student Records</h3><p class="muted">Register students, manage profile data, and access individual academic details.</p></article>
            <article class="feature-card glass-card"><h3>Course Management</h3><p class="muted">Create courses, assign departments, and let students view current enrollments.</p></article>
            <article class="feature-card glass-card"><h3>Results & Grades</h3><p class="muted">Publish grades by course with semester and performance insights.</p></article>
            <article class="feature-card glass-card"><h3>Announcements</h3><p class="muted">Share notices, events, deadlines, and campus updates in one stream.</p></article>
            <article class="feature-card glass-card"><h3>Role-Based Login</h3><p class="muted">Separate student and college administrator access with tailored dashboards.</p></article>
            <article class="feature-card glass-card"><h3>Admissions Ready</h3><p class="muted">Built to expand with attendance, fees, departments, and timetable modules.</p></article>
        </div>
    </section>

    <section class="section">
        <div class="section-head">
            <div>
                <h2>Latest Announcements</h2>
                <p class="muted">Recent updates from registered colleges.</p>
            </div>
        </div>
        <div class="feature-grid">
            <?php if ($announcements): ?>
                <?php foreach ($announcements as $notice): ?>
                    <article class="feature-card glass-card">
                        <span class="pill"><?= e($notice['college_name']) ?></span>
                        <h3><?= e($notice['title']) ?></h3>
                        <p class="muted"><?= e($notice['body']) ?></p>
                    </article>
                <?php endforeach; ?>
            <?php else: ?>
                <article class="feature-card glass-card">
                    <h3>No announcements yet</h3>
                    <p class="muted">Add your first college account and publish notices from the dashboard.</p>
                </article>
            <?php endif; ?>
        </div>
    </section>

   
<?php require_once 'includes/footer.php'; ?>
