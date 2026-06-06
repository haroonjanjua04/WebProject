<?php
$page_title = 'Apply';
require_once __DIR__ . '/includes/header.php';

$errors = [];
$selectedProgram = (int) ($_GET['program_id'] ?? ($_POST['program_id'] ?? 0));

$programStmt = db()->query("SELECT id, title FROM programs WHERE status = 'Active' ORDER BY title ASC");
$programs = $programStmt->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $programId = (int) ($_POST['program_id'] ?? 0);
    $fullName = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $city = trim($_POST['city'] ?? '');
    $university = trim($_POST['university'] ?? '');
    $motivation = trim($_POST['motivation'] ?? '');

    if ($programId <= 0) $errors[] = 'Program is required.';
    if ($fullName === '') $errors[] = 'Full name is required.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required.';
    if ($phone === '') $errors[] = 'Phone is required.';
    if ($university === '') $errors[] = 'University is required.';
    if (strlen($motivation) < 20) $errors[] = 'Motivation must be at least 20 characters.';

    if (!$errors) {
        try {
            $fileName = upload_application_file($_FILES['document'] ?? []);
            $stmt = db()->prepare('INSERT INTO applications (program_id, full_name, email, phone, city, university, motivation, document, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
            $stmt->execute([$programId, $fullName, $email, $phone, $city, $university, $motivation, $fileName, 'Pending']);
            flash('success', 'Application submitted successfully.');
            redirect('apply.php');
        } catch (Throwable $e) {
            $errors[] = $e->getMessage();
        }
    }
}
?>
<section class="section">
    <div class="container">
        <h1 class="section-title">Student Application Form</h1>
        <p class="section-subtitle">Submit your fellowship application and attach a supporting document if required.</p>

        <?php if ($msg = flash('success')): ?>
            <div class="alert alert-success"><?= e($msg) ?></div>
        <?php endif; ?>

        <?php if ($errors): ?>
            <div class="alert alert-error"><?= e(implode(' ', $errors)) ?></div>
        <?php endif; ?>

        <form class="form-card" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <div class="form-grid">
                <div class="form-group full">
                    <label for="program_id">Program</label>
                    <select name="program_id" id="program_id" required>
                        <option value="">Select program</option>
                        <?php foreach ($programs as $program): ?>
                            <option value="<?= e($program['id']) ?>" <?= (int) $program['id'] === $selectedProgram ? 'selected' : '' ?>><?= e($program['title']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="full_name">Full Name</label>
                    <input type="text" name="full_name" id="full_name" required>
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" name="email" id="email" required>
                </div>
                <div class="form-group">
                    <label for="phone">Phone</label>
                    <input type="text" name="phone" id="phone" required>
                </div>
                <div class="form-group">
                    <label for="city">City</label>
                    <input type="text" name="city" id="city">
                </div>
                <div class="form-group full">
                    <label for="university">University</label>
                    <input type="text" name="university" id="university" required>
                </div>
                <div class="form-group full">
                    <label for="motivation">Motivation</label>
                    <textarea name="motivation" id="motivation" required></textarea>
                </div>
                <div class="form-group full">
                    <label for="document">Supporting Document</label>
                    <input type="file" name="document" id="document" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                </div>
                <div class="form-group full">
                    <button class="btn" type="submit">Submit Application</button>
                </div>
            </div>
        </form>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
