<?php
require_once '../config/database.php';

// Redirect if admin is already logged in
if (isset($_SESSION['user_id']) && ($_SESSION['user_role'] ?? '') === 'admin') {
    header("Location: dashboard.php");
    exit();
}

$error = "";
$email = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = "Please enter both admin email and password.";
    } else {
        // Verify admin credentials using prepared statement
        $stmt = $conn->prepare("SELECT id, name, email, password, role FROM users WHERE email = ? AND role = 'admin' LIMIT 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($admin = $result->fetch_assoc()) {
            if (password_verify($password, $admin['password'])) {
                session_regenerate_id(true);
                $_SESSION['user_id']    = $admin['id'];
                $_SESSION['user_name']  = $admin['name'];
                $_SESSION['user_email'] = $admin['email'];
                $_SESSION['user_role']  = $admin['role'];

                header("Location: dashboard.php");
                exit();
            } else {
                $error = "Invalid administrator credentials.";
            }
        } else {
            $error = "Invalid administrator credentials.";
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Student Complaint System</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <header class="navbar navbar-admin">
        <div class="container nav-container">
            <a href="../index.php" class="brand">
                <span class="brand-icon brand-icon-admin">AD</span>
                <span class="brand-text">Admin Portal</span>
            </a>
            <button class="nav-toggle" id="navToggle" aria-label="Toggle Menu">&#9776;</button>
            <nav class="nav-links" id="navLinks">
                <a href="../index.php">Home</a>
                <a href="../login.php">Student Login</a>
                <a href="login.php" class="active">Admin Login</a>
            </nav>
        </div>
    </header>

    <main class="auth-wrapper">
        <div class="card auth-card">
            <div class="auth-header">
                <span class="admin-pill">Authorized Personnel Only</span>
                <h2>Administrator Login</h2>
                <p>Sign in to manage and update student complaints.</p>
            </div>

            <?php if (!empty($error)): ?>
                <div class="alert alert-danger"><?php echo e($error); ?></div>
            <?php endif; ?>

            <form method="POST" action="login.php">
                <div class="form-group">
                    <label for="email">Admin Email</label>
                    <input type="email" id="email" name="email" placeholder="admin@university.edu" value="<?php echo e($email); ?>" required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Enter admin password" required>
                </div>

                <button type="submit" class="btn btn-primary btn-block">Login to Admin Dashboard</button>
            </form>

            <div class="demo-box">
                <strong>Demo Admin Credentials:</strong><br>
                Email: <code>admin@university.edu</code> | Password: <code>admin123</code>
            </div>

            <div class="auth-footer">
                <a href="../index.php">&larr; Back to Home Page</a>
            </div>
        </div>
    </main>

    <footer class="footer">
        <div class="container footer-content">
            <p>&copy; <?php echo date('Y'); ?> Student Complaint Management System.</p>
        </div>
    </footer>

    <script src="../assets/js/script.js"></script>
</body>
</html>
