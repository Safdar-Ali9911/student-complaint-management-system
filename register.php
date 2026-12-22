<?php
require_once 'config/database.php';

// Redirect if student is already logged in
if (isset($_SESSION['user_id']) && ($_SESSION['user_role'] ?? '') === 'student') {
    header("Location: dashboard.php");
    exit();
}

$error = "";
$success = "";
$name = "";
$email = "";

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name             = trim($_POST['name'] ?? '');
    $email            = trim($_POST['email'] ?? '');
    $password         = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // 1. Validate user inputs
    if (empty($name) || empty($email) || empty($password) || empty($confirm_password)) {
        $error = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters long.";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } else {
        // 2. Check if email already exists using a prepared statement
        $checkStmt = $conn->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
        $checkStmt->bind_param("s", $email);
        $checkStmt->execute();
        $checkStmt->store_result();

        if ($checkStmt->num_rows > 0) {
            $error = "An account with this email already exists. Please log in.";
        } else {
            // 3. Hash the password securely using bcrypt
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $role = 'student';

            // 4. Insert the new student into the 'users' table
            $insertStmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
            $insertStmt->bind_param("ssss", $name, $email, $hashedPassword, $role);

            if ($insertStmt->execute()) {
                $success = "Registration successful! You can now log in with your email and password.";
                $name = "";
                $email = "";
            } else {
                $error = "Something went wrong while creating your account. Please try again.";
            }
            $insertStmt->close();
        }
        $checkStmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration - Student Complaint System</title>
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
                <a href="login.php">Student Login</a>
                <a href="register.php" class="active">Register</a>
                <a href="admin/login.php" class="btn btn-accent btn-sm">Admin Portal</a>
            </nav>
        </div>
    </header>

    <main class="auth-wrapper">
        <div class="card auth-card">
            <div class="auth-header">
                <h2>Student Registration</h2>
                <p>Create your student account to submit and track complaints.</p>
            </div>

            <?php if (!empty($error)): ?>
                <div class="alert alert-danger"><?php echo e($error); ?></div>
            <?php endif; ?>

            <?php if (!empty($success)): ?>
                <div class="alert alert-success">
                    <?php echo e($success); ?>
                    <br><a href="login.php" class="alert-link">Click here to Login &rarr;</a>
                </div>
            <?php endif; ?>

            <form method="POST" action="register.php" id="registerForm" novalidate>
                <div class="form-group">
                    <label for="name">Full Name</label>
                    <input type="text" id="name" name="name" placeholder="e.g. Ayesha Khan" value="<?php echo e($name); ?>" required>
                </div>

                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" placeholder="e.g. ayesha@student.edu" value="<?php echo e($email); ?>" required>
                </div>

                <div class="form-group">
                    <label for="password">Password (minimum 6 characters)</label>
                    <input type="password" id="password" name="password" placeholder="Enter password" required minlength="6">
                </div>

                <div class="form-group">
                    <label for="confirm_password">Confirm Password</label>
                    <input type="password" id="confirm_password" name="confirm_password" placeholder="Re-enter password" required minlength="6">
                </div>

                <div id="clientError" class="alert alert-danger hidden"></div>

                <button type="submit" class="btn btn-primary btn-block">Create Student Account</button>
            </form>

            <div class="auth-footer">
                Already have an account? <a href="login.php">Student Login</a>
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
