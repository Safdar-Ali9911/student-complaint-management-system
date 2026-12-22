<?php
require_once 'config/database.php';

// Redirect if student is already logged in
if (isset($_SESSION['user_id']) && ($_SESSION['user_role'] ?? '') === 'student') {
    header("Location: dashboard.php");
    exit();
}

$error = "";
$email = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = "Please enter both email and password.";
    } else {
        // Fetch student record using prepared statement
        $stmt = $conn->prepare("SELECT id, name, email, password, role FROM users WHERE email = ? AND role = 'student' LIMIT 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($user = $result->fetch_assoc()) {
            // Verify hashed password
            if (password_verify($password, $user['password'])) {
                session_regenerate_id(true);
                $_SESSION['user_id']    = $user['id'];
                $_SESSION['user_name']  = $user['name'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_role']  = $user['role'];

                header("Location: dashboard.php");
                exit();
            } else {
                $error = "Invalid email or password.";
            }
        } else {
            $error = "Invalid email or password.";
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
    <title>Student Login - Student Complaint System</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header class="navbar">
        <div class="container nav-container">
            <a href="index.php" class="brand">
                <span class="brand-icon">SC</span>
                <span class="brand-text">Student Complaint Portal</span>
            </a>
            <button class="nav-toggle" id="navToggle" aria-label="Toggle Menu">&#9776;</button>
            <nav class="nav-links" id="navLinks">
                <a href="index.php">Home</a>
                <a href="login.php" class="active">Student Login</a>
                <a href="register.php">Register</a>
                <a href="admin/login.php" class="btn btn-accent btn-sm">Admin Portal</a>
            </nav>
        </div>
    </header>

    <main class="auth-wrapper">
        <div class="card auth-card">
            <div class="auth-header">
                <h2>Student Login</h2>
                <p>Sign in to access your complaint dashboard.</p>
            </div>

            <?php if (!empty($error)): ?>
                <div class="alert alert-danger"><?php echo e($error); ?></div>
            <?php endif; ?>

            <form method="POST" action="login.php">
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" placeholder="ali@student.edu" value="<?php echo e($email); ?>" required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Enter your password" required>
                </div>

                <button type="submit" class="btn btn-primary btn-block">Login as Student</button>
            </form>

            <div class="demo-box">
                <strong>Demo Student Account:</strong><br>
                Email: <code>ali@student.edu</code> | Password: <code>student123</code>
            </div>

            <div class="auth-footer">
                New student? <a href="register.php">Register here</a> &nbsp;|&nbsp;
                <a href="admin/login.php">Admin Login</a>
            </div>
        </div>
    </main>

    <footer class="footer">
        <div class="container footer-content">
            <p>&copy; <?php echo date('Y'); ?> Student Complaint Management System.</p>
        </div>
    </footer>

    <script src="assets/js/script.js"></script>
</body>
</html>
