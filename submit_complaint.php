<?php
require_once 'config/database.php';

// Protect page: only logged-in students can access
if (!isset($_SESSION['user_id']) || ($_SESSION['user_role'] ?? '') !== 'student') {
    header("Location: login.php");
    exit();
}

$student_id = (int)$_SESSION['user_id'];
$error      = "";
$success    = "";
$title      = "";
$category   = "";
$description = "";

$categories = [
    'Academic',
    'IT / Lab Facilities',
    'Library',
    'Hostel & Accommodation',
    'Transport',
    'Administration',
    'Other'
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title       = trim($_POST['title'] ?? '');
    $category    = trim($_POST['category'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if (empty($title) || empty($category) || empty($description)) {
        $error = "Please fill in all fields before submitting.";
    } elseif (strlen($title) < 5) {
        $error = "Complaint title must be at least 5 characters long.";
    } elseif (!in_array($category, $categories, true)) {
        $error = "Please select a valid complaint category.";
    } elseif (strlen($description) < 10) {
        $error = "Please provide a more detailed description (at least 10 characters).";
    } else {
        // Insert new complaint with default status 'Pending'
        $status = 'Pending';
        $stmt = $conn->prepare("INSERT INTO complaints (user_id, title, category, description, status) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("issss", $student_id, $title, $category, $description, $status);

        if ($stmt->execute()) {
            $success     = "Your complaint has been submitted successfully! Current status: Pending.";
            $title       = "";
            $category    = "";
            $description = "";
        } else {
            $error = "Failed to submit your complaint. Please try again.";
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
    <title>Submit Complaint - Student Complaint System</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header class="navbar">
        <div class="container nav-container">
            <a href="dashboard.php" class="brand">
                <span class="brand-icon">SC</span>
                <span class="brand-text">Student Portal</span>
            </a>
            <button class="nav-toggle" id="navToggle" aria-label="Toggle Menu">&#9776;</button>
            <nav class="nav-links" id="navLinks">
                <a href="dashboard.php">Dashboard</a>
                <a href="submit_complaint.php" class="active">Submit Complaint</a>
                <a href="my_complaints.php">My Complaints</a>
                <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
            </nav>
        </div>
    </header>

    <main class="container page-content">
        <div class="form-container">
            <div class="page-header">
                <div>
                    <h1>Submit a New Complaint</h1>
                    <p>Clearly describe your issue so the university administration can resolve it quickly.</p>
                </div>
                <a href="my_complaints.php" class="btn btn-outline-dark">View My Complaints</a>
            </div>

            <div class="card">
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger"><?php echo e($error); ?></div>
                <?php endif; ?>

                <?php if (!empty($success)): ?>
                    <div class="alert alert-success">
                        <?php echo e($success); ?>
                        <br><a href="my_complaints.php" class="alert-link">Track in My Complaints &rarr;</a>
                    </div>
                <?php endif; ?>

                <form method="POST" action="submit_complaint.php" id="complaintForm">
                    <div class="form-group">
                        <label for="title">Complaint Title</label>
                        <input
                            type="text"
                            id="title"
                            name="title"
                            maxlength="150"
                            placeholder="e.g. Air conditioner not working in Room C-201"
                            value="<?php echo e($title); ?>"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="category">Category</label>
                        <select id="category" name="category" required>
                            <option value="">-- Select a Category --</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?php echo e($cat); ?>" <?php echo ($category === $cat) ? 'selected' : ''; ?>>
                                    <?php echo e($cat); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="description">Complaint Description</label>
                        <textarea
                            id="description"
                            name="description"
                            rows="6"
                            placeholder="Explain the issue, location, and any relevant details..."
                            required
                        ><?php echo e($description); ?></textarea>
                        <small class="form-hint" id="charCount">0 characters typed</small>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Submit Complaint</button>
                        <a href="dashboard.php" class="btn btn-outline-dark">Cancel</a>
                    </div>
                </form>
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
