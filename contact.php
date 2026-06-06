<?php
$page_title = 'Contact';
require_once __DIR__ . '/includes/header.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name === '') $errors[] = 'Name is required.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required.';
    if ($subject === '') $errors[] = 'Subject is required.';
    if (strlen($message) < 10) $errors[] = 'Message must be at least 10 characters.';

    if (!$errors) {
        $stmt = db()->prepare('INSERT INTO contact_messages (name, email, subject, message, status) VALUES (?, ?, ?, ?, ?)');
        $stmt->execute([$name, $email, $subject, $message, 'New']);
        flash('success', 'Your message has been sent successfully.');
        redirect('contact.php');
    }
}
?>
<section class="section">
    <div class="container grid-2">
        <div>
            <h1 class="section-title">Contact Us</h1>
            <p class="section-subtitle">Send a message for fellowship guidance, application support, or program information.</p>
            <div class="card">
                <h3>Office Information</h3>
                <p><strong>Email:</strong> info@example.com</p>
                <p><strong>Phone:</strong> +92 300 0000000</p>
                <p><strong>Address:</strong> University Road, Islamabad</p>
            </div>
        </div>
        <div>
            <?php if ($msg = flash('success')): ?>
                <div class="alert alert-success"><?= e($msg) ?></div>
            <?php endif; ?>
            <?php if ($errors): ?>
                <div class="alert alert-error"><?= e(implode(' ', $errors)) ?></div>
            <?php endif; ?>
            <form class="form-card" method="post">
                <?= csrf_field() ?>
                <div class="form-group">
                    <label for="name">Name</label>
                    <input type="text" name="name" id="name" required>
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" name="email" id="email" required>
                </div>
                <div class="form-group">
                    <label for="subject">Subject</label>
                    <input type="text" name="subject" id="subject" required>
                </div>
                <div class="form-group">
                    <label for="message">Message</label>
                    <textarea name="message" id="message" required></textarea>
                </div>
                <button class="btn" type="submit">Send Message</button>
            </form>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
