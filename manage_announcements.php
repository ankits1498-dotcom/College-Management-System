<?php
require_once 'includes/functions.php';
$college = requireCollege();

if (isPost()) {
    try {
        verifyCsrf();

        $title = trim((string) ($_POST['title'] ?? ''));
        $body = trim((string) ($_POST['body'] ?? ''));

        if ($title === '' || $body === '') {
            throw new InvalidArgumentException('Please enter both a title and a message.');
        }

        $stmt = db()->prepare('INSERT INTO announcements (college_id, title, body) VALUES (?, ?, ?)');
        $stmt->execute([
            (int) $college['id'],
            $title,
            $body,
        ]);
        flash('success', 'Announcement posted successfully.');
    } catch (Throwable $e) {
        flash('error', $e instanceof InvalidArgumentException ? $e->getMessage() : 'Announcement could not be posted.');
    }
    redirect('manage_announcements.php');
}

$pageTitle = 'Manage Announcements';
$announcements = fetchAnnouncements((int) $college['id']);
$success = flash('success');
$error = flash('error');
require_once 'dashboard_layout.php';
?>
<div class="page-head">
    <div>
        <h1>Announcements</h1>
        <p class="muted">Keep students informed about deadlines, events, and updates.</p>
    </div>
</div>
<div class="info-grid" style="grid-template-columns: 0.9fr 1.1fr;">
    <div class="form-card wide-card">
        <h3>Create Announcement</h3>
        <?php if ($success): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>
        <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
        <form method="post">
            <?= csrfField() ?>
            <label>Title<input type="text" name="title" required></label>
            <label>Message<textarea name="body" required></textarea></label>
            <button type="submit">Post Announcement</button>
        </form>
    </div>
    <div class="table-card wide-card">
        <h3>Announcement Feed</h3>
        <table>
            <thead><tr><th>Title</th><th>Message</th><th>Date</th></tr></thead>
            <tbody>
                <?php if ($announcements): ?>
                    <?php foreach ($announcements as $notice): ?>
                        <tr>
                            <td><?= e($notice['title']) ?></td>
                            <td><?= e($notice['body']) ?></td>
                            <td><?= e(date('d M Y', strtotime($notice['created_at']))) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="3">No announcements yet.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require_once 'dashboard_footer.php'; ?>
