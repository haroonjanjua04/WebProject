<?php
$page_title = 'Admin Users';
require_once __DIR__ . '/../includes/header.php';
require_login();

$errors = [];
$edit = null;

if (isset($_GET['edit'])) {
    $stmt = db()->prepare('SELECT id, name, email, role FROM users WHERE id = ?');
    $stmt->execute([(int) $_GET['edit']]);
    $edit = $stmt->fetch();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';
    $id = (int) ($_POST['id'] ?? 0);

    if ($action === 'delete') {
        if ($id === (int) $_SESSION['user_id']) {
            flash('success', 'You cannot delete your own account while logged in.');
            redirect('users.php');
        }
        $stmt = db()->prepare('DELETE FROM users WHERE id = ?');
        $stmt->execute([$id]);
        flash('success', 'User deleted successfully.');
        redirect('users.php');
    }

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $role = trim($_POST['role'] ?? 'Admin');
    $password = $_POST['password'] ?? '';

    if ($name === '') $errors[] = 'Name is required.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required.';
    if ($action === 'create' && strlen($password) < 6) $errors[] = 'Password must be at least 6 characters.';

    if (!$errors) {
        if ($action === 'update') {
            if ($password !== '') {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = db()->prepare('UPDATE users SET name = ?, email = ?, password = ?, role = ? WHERE id = ?');
                $stmt->execute([$name, $email, $hash, $role, $id]);
            } else {
                $stmt = db()->prepare('UPDATE users SET name = ?, email = ?, role = ? WHERE id = ?');
                $stmt->execute([$name, $email, $role, $id]);
            }
            flash('success', 'User updated successfully.');
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = db()->prepare('INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)');
            $stmt->execute([$name, $email, $hash, $role]);
            flash('success', 'User created successfully.');
        }
        redirect('users.php');
    }
}

$stmt = db()->query('SELECT id, name, email, role, created_at FROM users ORDER BY id DESC');
$users = $stmt->fetchAll();
?>
<section class="section">
    <div class="container admin-layout">
        <?php require __DIR__ . '/_sidebar.php'; ?>
        <div>
            <h1 class="section-title">Admin Users CRUD</h1>
            <?php if ($msg = flash('success')): ?><div class="alert alert-success"><?= e($msg) ?></div><?php endif; ?>
            <?php if ($errors): ?><div class="alert alert-error"><?= e(implode(' ', $errors)) ?></div><?php endif; ?>

            <form class="form-card" method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="<?= $edit ? 'update' : 'create' ?>">
                <?php if ($edit): ?><input type="hidden" name="id" value="<?= e($edit['id']) ?>"><?php endif; ?>
                <div class="form-grid">
                    <div class="form-group">
                        <label>Name</label>
                        <input type="text" name="name" value="<?= e($edit['name'] ?? '') ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" value="<?= e($edit['email'] ?? '') ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Password <?= $edit ? '(leave blank to keep old password)' : '' ?></label>
                        <input type="password" name="password" <?= $edit ? '' : 'required' ?>>
                    </div>
                    <div class="form-group">
                        <label>Role</label>
                        <select name="role">
                            <option value="Admin" <?= selected($edit['role'] ?? 'Admin', 'Admin') ?>>Admin</option>
                            <option value="Manager" <?= selected($edit['role'] ?? '', 'Manager') ?>>Manager</option>
                        </select>
                    </div>
                    <div class="form-group full actions">
                        <button class="btn" type="submit"><?= $edit ? 'Update User' : 'Create User' ?></button>
                        <?php if ($edit): ?><a class="btn btn-secondary" href="users.php">Cancel</a><?php endif; ?>
                    </div>
                </div>
            </form>

            <div class="table-wrapper">
                <table>
                    <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($users as $row): ?>
                        <tr>
                            <td><?= e($row['name']) ?></td>
                            <td><?= e($row['email']) ?></td>
                            <td><?= e($row['role']) ?></td>
                            <td><?= e($row['created_at']) ?></td>
                            <td class="actions">
                                <a class="btn btn-small btn-secondary" href="users.php?edit=<?= e($row['id']) ?>">Edit</a>
                                <form method="post" data-confirm="Delete this user?">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= e($row['id']) ?>">
                                    <button class="btn btn-small btn-danger" type="submit">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
