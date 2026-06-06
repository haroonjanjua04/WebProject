<?php
$page_title = 'Applications';
require_once __DIR__ . '/../includes/header.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';
    $id = (int) ($_POST['id'] ?? 0);

    if ($action === 'update_status') {
        $status = $_POST['status'] ?? 'Pending';
        $stmt = db()->prepare('UPDATE applications SET status = ? WHERE id = ?');
        $stmt->execute([$status, $id]);
        flash('success', 'Application status updated.');
    }

    if ($action === 'delete') {
        $stmt = db()->prepare('SELECT document FROM applications WHERE id = ?');
        $stmt->execute([$id]);
        $document = $stmt->fetchColumn();

        $deleteStmt = db()->prepare('DELETE FROM applications WHERE id = ?');
        $deleteStmt->execute([$id]);

        if ($document && file_exists(UPLOAD_DIR . $document)) {
            unlink(UPLOAD_DIR . $document);
        }

        flash('success', 'Application deleted.');
    }

    redirect('applications.php');
}

$q = trim($_GET['q'] ?? '');
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 8;
$params = [];
$where = '';

if ($q !== '') {
    $where = 'WHERE a.full_name LIKE ? OR a.email LIKE ? OR a.university LIKE ? OR p.title LIKE ?';
    $like = '%' . $q . '%';
    $params = [$like, $like, $like, $like];
}

$countStmt = db()->prepare("SELECT COUNT(*) FROM applications a JOIN programs p ON p.id = a.program_id $where");
$countStmt->execute($params);
$total = (int) $countStmt->fetchColumn();
[$page, $pages, $offset] = paginate($total, $page, $perPage);

$stmt = db()->prepare("SELECT a.*, p.title AS program_title FROM applications a JOIN programs p ON p.id = a.program_id $where ORDER BY a.created_at DESC LIMIT $perPage OFFSET $offset");
$stmt->execute($params);
$applications = $stmt->fetchAll();
?>
<section class="section">
    <div class="container admin-layout">
        <?php require __DIR__ . '/_sidebar.php'; ?>
        <div>
            <h1 class="section-title">Applications</h1>
            <?php if ($msg = flash('success')): ?><div class="alert alert-success"><?= e($msg) ?></div><?php endif; ?>

            <form class="search-row" method="get">
                <input type="text" name="q" value="<?= e($q) ?>" placeholder="Search applications">
                <button class="btn" type="submit">Search</button>
            </form>

            <div class="table-wrapper">
                <table>
                    <thead>
                    <tr>
                        <th>Applicant</th>
                        <th>Program</th>
                        <th>University</th>
                        <th>Document</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($applications as $application): ?>
                        <tr>
                            <td>
                                <?= e($application['full_name']) ?><br>
                                <small><?= e($application['email']) ?> | <?= e($application['phone']) ?></small><br>
                                <small><?= e($application['city']) ?></small>
                            </td>
                            <td><?= e($application['program_title']) ?></td>
                            <td><?= e($application['university']) ?></td>
                            <td>
                                <?php if ($application['document']): ?>
                                    <a class="badge" href="../uploads/applications/<?= e($application['document']) ?>" target="_blank">View File</a>
                                <?php else: ?>
                                    No file
                                <?php endif; ?>
                            </td>
                            <td><?= e($application['status']) ?></td>
                            <td class="actions">
                                <form method="post">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="action" value="update_status">
                                    <input type="hidden" name="id" value="<?= e($application['id']) ?>">
                                    <select name="status">
                                        <option value="Pending" <?= selected($application['status'], 'Pending') ?>>Pending</option>
                                        <option value="Shortlisted" <?= selected($application['status'], 'Shortlisted') ?>>Shortlisted</option>
                                        <option value="Accepted" <?= selected($application['status'], 'Accepted') ?>>Accepted</option>
                                        <option value="Rejected" <?= selected($application['status'], 'Rejected') ?>>Rejected</option>
                                    </select>
                                    <button class="btn btn-small" type="submit">Update</button>
                                </form>
                                <form method="post" data-confirm="Delete this application?">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= e($application['id']) ?>">
                                    <button class="btn btn-small btn-danger" type="submit">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (!$applications): ?>
                        <tr><td colspan="6">No applications found.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <?php if ($pages > 1): ?>
                <div class="pagination">
                    <?php for ($i = 1; $i <= $pages; $i++): ?>
                        <?= $i === $page ? '<span class="active">' . $i . '</span>' : '<a href="?q=' . urlencode($q) . '&page=' . $i . '">' . $i . '</a>' ?>
                    <?php endfor; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
