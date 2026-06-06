<?php
$page_title = 'Home';
require_once __DIR__ . '/includes/header.php';
?>
<section class="hero">
    <div class="container hero-grid">
        <div>
            <h1>Manage student fellowships through one dynamic web portal.</h1>
            <p>This website allows students to explore programs, submit applications, and contact the organization. Administrators can manage programs, applications, users, and messages from a secure admin panel.</p>
            <a class="btn" href="programs.php">View Programs</a>
            <a class="btn btn-secondary" href="apply.php">Apply Now</a>
        </div>
        <div class="hero-card">
            <h2>Project Features</h2>
            <ul>
                <li>PHP and MySQL database connectivity</li>
                <li>Authentication with session handling</li>
                <li>CRUD operations from admin panel</li>
                <li>Search, pagination, file upload, and responsive design</li>
            </ul>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <h2 class="section-title">Core Modules</h2>
        <p class="section-subtitle">The application is designed around practical database relationships and real-world website functions.</p>
        <div class="grid-3">
            <div class="card">
                <span class="badge">Students</span>
                <h3>Apply Online</h3>
                <p>Students can select a fellowship program, submit personal details, and upload a supporting document.</p>
            </div>
            <div class="card">
                <span class="badge">Admin</span>
                <h3>Manage Records</h3>
                <p>Admin users can create, read, update, and delete programs, applications, users, and contact messages.</p>
            </div>
            <div class="card">
                <span class="badge">Database</span>
                <h3>Connected Tables</h3>
                <p>The system uses related MySQL tables for users, programs, applications, and contact messages.</p>
            </div>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
