<?php
$page_title = 'Programs';
require_once __DIR__ . '/includes/header.php';

$q = trim($_GET['q'] ?? '');
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 6;
$params = [];
$where = "WHERE status = 'Active'";

if ($q !== '') {
    $where .= ' AND (title LIKE ? OR category LIKE ? OR description LIKE ?)';
    $like = '%' . $q . '%';
    $params = [$like, $like, $like];
}

$countStmt = db()->prepare("SELECT COUNT(*) FROM programs $where");
$countStmt->execute($params);
$total = (int) $countStmt->fetchColumn();
[$page, $pages, $offset] = paginate($total, $page, $perPage);

$stmt = db()->prepare("SELECT * FROM programs $where ORDER BY deadline ASC LIMIT $perPage OFFSET $offset");
$stmt->execute($params);
$programs = $stmt->fetchAll();
?>
<section class="section">
    <div class="container">
        <h1 class="section-title">Available Fellowship Programs</h1>
        <p class="section-subtitle">Search active programs and apply for the fellowship that matches your interest.</p>

        <form class="search-row" method="get">
            <input type="text" name="q" value="<?= e($q) ?>" placeholder="Search programs">
            <button class="btn" type="submit">Search</button>
        </form>

        <div class="grid-3">
            <?php foreach ($programs as $program): ?>
                <div class="card">
                    <span class="badge"><?= e($program['category']) ?></span>
                    <h3><?= e($program['title']) ?></h3>
                    <p><?= e($program['description']) ?></p>
                    <p><strong>Duration:</strong> <?= e($program['duration_weeks']) ?> weeks</p>
                    <p><strong>Deadline:</strong> <?= e($program['deadline']) ?></p>
                    <a class="btn btn-small" href="apply.php?program_id=<?= e($program['id']) ?>">Apply</a>
                </div>
            <?php endforeach; ?>
        </div>

        <?php if (!$programs): ?>
            <div class="alert alert-error">No active programs found.</div>
        <?php endif; ?>

        <?php if ($pages > 1): ?>
            <div class="pagination">
                <?php for ($i = 1; $i <= $pages; $i++): ?>
                    <?php if ($i === $page): ?>
                        <span class="active"><?= $i ?></span>
                    <?php else: ?>
                        <a href="?q=<?= urlencode($q) ?>&page=<?= $i ?>"><?= $i ?></a>
                    <?php endif; ?>
                <?php endfor; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
