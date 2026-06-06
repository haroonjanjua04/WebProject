<?php
$page_title = 'Dashboard';
require_once __DIR__ . '/../includes/header.php';
require_login();

$programs = (int) db()->query('SELECT COUNT(*) FROM programs')->fetchColumn();
$applications = (int) db()->query('SELECT COUNT(*) FROM applications')->fetchColumn();
$messages = (int) db()->query('SELECT COUNT(*) FROM contact_messages')->fetchColumn();
$users = (int) db()->query('SELECT COUNT(*) FROM users')->fetchColumn();

$recentStmt = db()->query('SELECT a.*, p.title AS program_title FROM applications a JOIN programs p ON p.id = a.program_id ORDER BY a.created_at DESC LIMIT 5');
$recentApplications = $recentStmt->fetchAll();
?>
<section class="section">
    <div class="container admin-layout">
        <?php require __DIR__ . '/_sidebar.php'; ?>
        <div>
            <h1 class="section-title">Dashboard</h1>
            <?php if ($msg = flash('success')): ?>
                <div class="alert alert-success"><?= e($msg) ?></div>
            <?php endif; ?>
            <div class="stats-grid">
                <div class="stat-card"><strong><?= $programs ?></strong><span>Programs</span></div>
                <div class="stat-card"><strong><?= $applications ?></strong><span>Applications</span></div>
                <div class="stat-card"><strong><?= $messages ?></strong><span>Messages</span></div>
                <div class="stat-card"><strong><?= $users ?></strong><span>Users</span></div>
            </div>

            <h2>Recent Applications</h2>
            <div class="table-wrapper">
                <table>
                    <thead>
                    <tr>
                        <th>Applicant</th>
                        <th>Program</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($recentApplications as $row): ?>
                        <tr>
                            <td><?= e($row['full_name']) ?><br><small><?= e($row['email']) ?></small></td>
                            <td><?= e($row['program_title']) ?></td>
                            <td><?= e($row['status']) ?></td>
                            <td><?= e($row['created_at']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (!$recentApplications): ?>
                        <tr><td colspan="4">No applications found.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
