<?php
require_once __DIR__ . '/functions.php';
$page_title = $page_title ?? APP_NAME;
$isAdminPage = str_contains($_SERVER['SCRIPT_NAME'] ?? '', '/admin/');
$base = $isAdminPage ? '../' : '';
$user = current_user();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($page_title) ?> | <?= e(APP_NAME) ?></title>
    <link rel="stylesheet" href="<?= $base ?>assets/css/style.css">
</head>
<body>
<header class="site-header">
    <div class="container nav-wrapper">
        <a class="brand" href="<?= $base ?>index.php">Fellowship Portal</a>
        <button class="nav-toggle" aria-label="Toggle navigation">Menu</button>
        <nav class="main-nav">
            <a href="<?= $base ?>index.php">Home</a>
            <a href="<?= $base ?>about.php">About</a>
            <a href="<?= $base ?>programs.php">Programs</a>
            <a href="<?= $base ?>apply.php">Apply</a>
            <a href="<?= $base ?>contact.php">Contact</a>
            <?php if ($user): ?>
                <a href="<?= $base ?>admin/index.php">Admin</a>
                <a class="btn btn-small" href="<?= $base ?>logout.php">Logout</a>
            <?php else: ?>
                <a class="btn btn-small" href="<?= $base ?>login.php">Login</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main>
