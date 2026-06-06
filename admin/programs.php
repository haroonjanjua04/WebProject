<?php
$page_title = 'Programs CRUD';
require_once __DIR__ . '/../includes/header.php';
require_login();

$errors = [];
$edit = null;

if (isset($_GET['edit'])) {
    $stmt = db()->prepare('SELECT * FROM programs WHERE id = ?');
    $stmt->execute([(int) $_GET['edit']]);
    $edit = $stmt->fetch();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';

    if ($action === 'delete') {
        $id = (int) ($_POST['id'] ?? 0);
        $stmt = db()->prepare('DELETE FROM programs WHERE id = ?');
        $stmt->execute([$id]);
        flash('success', 'Program deleted successfully.');
        redirect('programs.php');
    }

    $title = trim($_POST['title'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $durationWeeks = (int) ($_POST['duration_weeks'] ?? 0);
    $deadline = $_POST['deadline'] ?? '';
    $status = $_POST['status'] ?? 'Active';
    $description = trim($_POST['description'] ?? '');

    if ($title === '') $errors[] = 'Title is required.';
    if ($category === '') $errors[] = 'Category is required.';
    if ($durationWeeks <= 0) $errors[] = 'Duration must be greater than zero.';
    if ($deadline === '') $errors[] = 'Deadline is required.';
    if ($description === '') $errors[] = 'Description is required.';

    if (!$errors) {
        if ($action === 'update') {
            $id = (int) ($_POST['id'] ?? 0);
            $stmt = db()->prepare('UPDATE programs SET title = ?, category = ?, duration_weeks = ?, description = ?, deadline = ?, status = ? WHERE id = ?');
            $stmt->execute([$title, $category, $durationWeeks, $description, $deadline, $status, $id]);
            flash('success', 'Program updated successfully.');
        } else {
            $stmt = db()->prepare('INSERT INTO programs (title, category, duration_weeks, description, deadline, status) VALUES (?, ?, ?, ?, ?, ?)');
            $stmt->execute([$title, $category, $durationWeeks, $description, $deadline, $status]);
            flash('success', 'Program created successfully.');
        }
        redirect('programs.php');
    }
}

$q = trim($_GET['q'] ?? '');
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 8;
$params = [];
$where = '';

if ($q !== '') {
    $where = 'WHERE title LIKE ? OR category LIKE ? OR description LIKE ?';
    $like = '%' . $q . '%';
    $params = [$like, $like, $like];
}

$countStmt = db()->prepare("SELECT COUNT(*) FROM programs $where");
$countStmt->execute($params);
$total = (int) $countStmt->fetchColumn();
[$page, $pages, $offset] = paginate($total, $page, $perPage);

$stmt = db()->prepare("SELECT * FROM programs $where ORDER BY id DESC LIMIT $perPage OFFSET $offset");
$stmt->execute($params);
$programs = $stmt->fetchAll();
?>
<section class="section">
    <div class="container admin-layout">
        <?php require __DIR__ . '/_sidebar.php'; ?>
        <div>
            <h1 class="section-title">Programs CRUD</h1>
            <?php if ($msg = flash('success')): ?>
                <div class="alert alert-success"><?= e($msg) ?></div>
            <?php endif; ?>
            <?php if ($errors): ?>
                <div class="alert alert-error"><?= e(implode(' ', $errors)) ?></div>
            <?php endif; ?>

            <form class="form-card" method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="<?= $edit ? 'update' : 'create' ?>">
                <?php if ($edit): ?><input type="hidden" name="id" value="<?= e($edit['id']) ?>"><?php endif; ?>
                <div class="form-grid">
                    <div class="form-group">
                        <label>Title</label>
                        <input type="text" name="title" value="<?= e($edit['title'] ?? '') ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Category</label>
                        <input type="text" name="category" value="<?= e($edit['category'] ?? '') ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Duration Weeks</label>
                        <input type="number" name="duration_weeks" min="1" value="<?= e((string) ($edit['duration_weeks'] ?? '4')) ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Deadline</label>
                        <input type="date" name="deadline" value="<?= e($edit['deadline'] ?? '') ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Status</label>
                        <select name="status">
                            <option value="Active" <?= selected($edit['status'] ?? 'Active', 'Active') ?>>Active</option>
                            <option value="Inactive" <?= selected($edit['status'] ?? '', 'Inactive') ?>>Inactive</option>
                        </select>
                    </div>
                    <div class="form-group full">
                        <label>Description</label>
                        <textarea name="description" required><?= e($edit['description'] ?? '') ?></textarea>
                    </div>
                    <div class="form-group full actions">
                        <button class="btn" type="submit"><?= $edit ? 'Update Program' : 'Create Program' ?></button>
                        <?php if ($edit): ?><a class="btn btn-secondary" href="programs.php">Cancel</a><?php endif; ?>
                    </div>
                </div>
            </form>

            <form class="search-row" method="get">
                <input type="text" name="q" value="<?= e($q) ?>" placeholder="Search programs">
                <button class="btn" type="submit">Search</button>
            </form>

            <div class="table-wrapper">
                <table>
                    <thead>
                    <tr>
                        <th>Title</th>
                        <th>Category</th>
                        <th>Duration</th>
                        <th>Deadline</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($programs as $program): ?>
                        <tr>
                            <td><?= e($program['title']) ?></td>
                            <td><?= e($program['category']) ?></td>
                            <td><?= e($program['duration_weeks']) ?> weeks</td>
                            <td><?= e($program['deadline']) ?></td>
                            <td><?= e($program['status']) ?></td>
                            <td class="actions">
                                <a class="btn btn-small btn-secondary" href="programs.php?edit=<?= e($program['id']) ?>">Edit</a>
                                <form method="post" data-confirm="Delete this program?">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= e($program['id']) ?>">
                                    <button class="btn btn-small btn-danger" type="submit">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (!$programs): ?>
                        <tr><td colspan="6">No programs found.</td></tr>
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
