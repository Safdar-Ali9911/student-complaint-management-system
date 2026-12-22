<?php
require_once 'config/database.php';

$loggedOut = isset($_GET['logged_out']);
$isStudent = isset($_SESSION['user_id']) && ($_SESSION['user_role'] ?? '') === 'student';
$isAdmin   = isset($_SESSION['user_id']) && ($_SESSION['user_role'] ?? '') === 'admin';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Complaint Management System</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <!-- Top Navigation Bar -->
    <header class="navbar">
        <div class="container nav-container">
            <a href="index.php" class="brand">
                <span class="brand-icon">SC</span>
                <span class="brand-text">Student Complaint Portal</span>
            </a>

            <button class="nav-toggle" id="navToggle" aria-label="Toggle Menu">&#9776;</button>

            <nav class="nav-links" id="navLinks">
                <a href="index.php" class="active">Home</a>
                <?php if ($isStudent): ?>
                    <a href="dashboard.php">Student Dashboard</a>
                    <a href="submit_complaint.php">Submit Complaint</a>
                    <a href="my_complaints.php">My Complaints</a>
                    <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
                <?php elseif ($isAdmin): ?>
                    <a href="admin/dashboard.php">Admin Dashboard</a>
                    <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
                <?php else: ?>
                    <a href="login.php">Student Login</a>
                    <a href="register.php">Register</a>
                    <a href="admin/login.php" class="btn btn-accent btn-sm">Admin Portal</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <?php if ($loggedOut): ?>
        <div class="container mt-20">
            <div class="alert alert-success">
                You have been logged out successfully.
                <button class="alert-close" type="button">&times;</button>
            </div>
        </div>
    <?php endif; ?>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container hero-grid">
            <div class="hero-content">
                <span class="hero-tag">University Digital Support Portal</span>
                <h1>Submit &amp; Track Student Complaints Easily</h1>
                <p>
                    A simple, transparent, and secure platform for university students to report academic,
                    campus, hostel, or IT issues and monitor resolution progress in real time.
                </p>
                <div class="hero-actions">
                    <?php if ($isStudent): ?>
                        <a href="dashboard.php" class="btn btn-primary btn-lg">Go to My Dashboard</a>
                        <a href="submit_complaint.php" class="btn btn-outline-dark btn-lg">Submit a Complaint</a>
                    <?php elseif ($isAdmin): ?>
                        <a href="admin/dashboard.php" class="btn btn-primary btn-lg">Go to Admin Dashboard</a>
                    <?php else: ?>
                        <a href="register.php" class="btn btn-primary btn-lg">Register as Student</a>
                        <a href="login.php" class="btn btn-outline-dark btn-lg">Student Login</a>
                        <a href="admin/login.php" class="btn btn-secondary btn-lg">Admin Login</a>
                    <?php endif; ?>
                </div>
            </div>

            <div class="hero-card">
                <h3>Portal Status Workflow</h3>
                <div class="workflow-item">
                    <span class="step-dot step-1">1</span>
                    <div>
                        <strong>Pending</strong>
                        <p>Your complaint is received and queued for review.</p>
                    </div>
                </div>
                <div class="workflow-item">
                    <span class="step-dot step-2">2</span>
                    <div>
                        <strong>In Progress</strong>
                        <p>University administration is actively investigating the issue.</p>
                    </div>
                </div>
                <div class="workflow-item">
                    <span class="step-dot step-3">3</span>
                    <div>
                        <strong>Resolved</strong>
                        <p>The issue has been solved and officially closed.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works Section -->
    <section class="section">
        <div class="container">
            <div class="section-header">
                <h2>How the System Works</h2>
                <p>Three simple steps from reporting a problem to getting it resolved.</p>
            </div>
            <div class="grid-3">
                <div class="card feature-card">
                    <div class="feature-number">01</div>
                    <h3>Create Your Account</h3>
                    <p>Register using your name and university email address with secure encrypted passwords.</p>
                </div>
                <div class="card feature-card">
                    <div class="feature-number">02</div>
                    <h3>Submit a Complaint</h3>
                    <p>Select a complaint category, write a clear title and description, and submit directly to administration.</p>
                </div>
                <div class="card feature-card">
                    <div class="feature-number">03</div>
                    <h3>Track Live Status</h3>
                    <p>Check your dashboard anytime to see whether your complaint is Pending, In Progress, or Resolved.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Key Features Section -->
    <section class="section section-alt">
        <div class="container">
            <div class="section-header">
                <h2>Key System Features</h2>
                <p>Built with clean, secure web technologies for reliability and ease of use.</p>
            </div>
            <div class="grid-4">
                <div class="card mini-card">
                    <h4>Paperless Process</h4>
                    <p>No more handwritten applications or misplaced paper forms.</p>
                </div>
                <div class="card mini-card">
                    <h4>Role-Based Access</h4>
                    <p>Separate secure portals for Students and University Administrators.</p>
                </div>
                <div class="card mini-card">
                    <h4>Secure Database</h4>
                    <p>Protected with PHP password hashing and SQL prepared statements.</p>
                </div>
                <div class="card mini-card">
                    <h4>Instant Updates</h4>
                    <p>Status changes made by Admin appear immediately on the student dashboard.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container footer-content">
            <p>&copy; <?php echo date('Y'); ?> Student Complaint Management System. BSCS Web Development Project.</p>
            <p class="footer-sub">Built with HTML5, CSS3, JavaScript, PHP &amp; MySQL</p>
        </div>
    </footer>

    <script src="assets/js/script.js"></script>
</body>
</html>
