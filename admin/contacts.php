<?php
$page_title = 'Contact Messages';
require_once __DIR__ . '/../includes/header.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';
    $id = (int) ($_POST['id'] ?? 0);

    if ($action === 'mark_read') {
        $stmt = db()->prepare('UPDATE contact_messages SET status = ? WHERE id = ?');
        $stmt->execute(['Read', $id]);
        flash('success', 'Message marked as read.');
    }

    if ($action === 'delete') {
        $stmt = db()->prepare('DELETE FROM contact_messages WHERE id = ?');
        $stmt->execute([$id]);
        flash('success', 'Message deleted.');
    }

    redirect('contacts.php');
}

$q = trim($_GET['q'] ?? '');
$params = [];
$where = '';
if ($q !== '') {
    $where = 'WHERE name LIKE ? OR email LIKE ? OR subject LIKE ? OR message LIKE ?';
    $like = '%' . $q . '%';
    $params = [$like, $like, $like, $like];
}
$stmt = db()->prepare("SELECT * FROM contact_messages $where ORDER BY created_at DESC");
$stmt->execute($params);
$messages = $stmt->fetchAll();
?>
<section class="section">
    <div class="container admin-layout">
        <?php require __DIR__ . '/_sidebar.php'; ?>
        <div>
            <h1 class="section-title">Contact Messages</h1>
            <?php if ($msg = flash('success')): ?><div class="alert alert-success"><?= e($msg) ?></div><?php endif; ?>
            <form class="search-row" method="get">
                <input type="text" name="q" value="<?= e($q) ?>" placeholder="Search messages">
                <button class="btn" type="submit">Search</button>
            </form>
            <div class="table-wrapper">
                <table>
                    <thead>
                    <tr>
                        <th>Sender</th>
                        <th>Subject</th>
                        <th>Message</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($messages as $message): ?>
                        <tr>
                            <td><?= e($message['name']) ?><br><small><?= e($message['email']) ?></small></td>
                            <td><?= e($message['subject']) ?></td>
                            <td><?= e($message['message']) ?></td>
                            <td><?= e($message['status']) ?></td>
                            <td class="actions">
                                <form method="post">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="action" value="mark_read">
                                    <input type="hidden" name="id" value="<?= e($message['id']) ?>">
                                    <button class="btn btn-small" type="submit">Mark Read</button>
                                </form>
                                <form method="post" data-confirm="Delete this message?">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= e($message['id']) ?>">
                                    <button class="btn btn-small btn-danger" type="submit">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (!$messages): ?>
                        <tr><td colspan="5">No messages found.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
