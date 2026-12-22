<?php
require_once 'config/database.php';

// Protect page: only logged-in students can access
if (!isset($_SESSION['user_id']) || ($_SESSION['user_role'] ?? '') !== 'student') {
    header("Location: login.php");
    exit();
}

$student_id   = (int)$_SESSION['user_id'];
$student_name = $_SESSION['user_name'];

// Fetch complaint counts for this student
$stats = [
    'total'       => 0,
    'pending'     => 0,
    'in_progress' => 0,
    'resolved'    => 0
];

$statStmt = $conn->prepare("
    SELECT
        COUNT(*) AS total,
        SUM(CASE WHEN status = 'Pending' THEN 1 ELSE 0 END) AS pending,
        SUM(CASE WHEN status = 'In Progress' THEN 1 ELSE 0 END) AS in_progress,
        SUM(CASE WHEN status = 'Resolved' THEN 1 ELSE 0 END) AS resolved
    FROM complaints
    WHERE user_id = ?
");
$statStmt->bind_param("i", $student_id);
$statStmt->execute();
$statRow = $statStmt->get_result()->fetch_assoc();
if ($statRow) {
    $stats['total']       = (int)$statRow['total'];
    $stats['pending']     = (int)$statRow['pending'];
    $stats['in_progress'] = (int)$statRow['in_progress'];
    $stats['resolved']    = (int)$statRow['resolved'];
}
$statStmt->close();

// Fetch 5 most recent complaints submitted by this student
$recentComplaints = [];
$listStmt = $conn->prepare("
    SELECT id, title, category, status, created_at
    FROM complaints
    WHERE user_id = ?
    ORDER BY created_at DESC
    LIMIT 5
");
$listStmt->bind_param("i", $student_id);
$listStmt->execute();
$res = $listStmt->get_result();
while ($row = $res->fetch_assoc()) {
    $recentComplaints[] = $row;
}
$listStmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard - Student Complaint System</title>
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
                <a href="dashboard.php" class="active">Dashboard</a>
                <a href="submit_complaint.php">Submit Complaint</a>
                <a href="my_complaints.php">My Complaints</a>
                <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
            </nav>
        </div>
    </header>

    <main class="container page-content">
        <!-- Welcome Banner -->
        <div class="page-header">
            <div>
                <h1>Welcome, <?php echo e($student_name); ?>!</h1>
                <p>Track the status of your complaints or report a new campus issue.</p>
            </div>
            <div class="header-actions">
                <a href="submit_complaint.php" class="btn btn-primary">+ Submit New Complaint</a>
                <a href="my_complaints.php" class="btn btn-outline-dark">View All Complaints</a>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="grid-4 mb-24">
            <div class="card stat-card stat-navy">
                <span class="stat-label">Total Complaints</span>
                <span class="stat-value"><?php echo $stats['total']; ?></span>
            </div>
            <div class="card stat-card stat-amber">
                <span class="stat-label">Pending</span>
                <span class="stat-value"><?php echo $stats['pending']; ?></span>
            </div>
            <div class="card stat-card stat-blue">
                <span class="stat-label">In Progress</span>
                <span class="stat-value"><?php echo $stats['in_progress']; ?></span>
            </div>
            <div class="card stat-card stat-green">
                <span class="stat-label">Resolved</span>
                <span class="stat-value"><?php echo $stats['resolved']; ?></span>
            </div>
        </div>

        <!-- Recent Complaints Table -->
        <div class="card">
            <div class="card-header">
                <h2>Recent Complaints</h2>
                <a href="my_complaints.php" class="link-primary">See All &rarr;</a>
            </div>

            <?php if (empty($recentComplaints)): ?>
                <div class="empty-state">
                    <p>You have not submitted any complaints yet.</p>
                    <a href="submit_complaint.php" class="btn btn-primary">Submit Your First Complaint</a>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>#ID</th>
                                <th>Title</th>
                                <th>Category</th>
                                <th>Status</th>
                                <th>Date Submitted</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentComplaints as $item): ?>
                                <tr>
                                    <td>#<?php echo (int)$item['id']; ?></td>
                                    <td><strong><?php echo e($item['title']); ?></strong></td>
                                    <td><?php echo e($item['category']); ?></td>
                                    <td>
                                        <span class="badge <?php echo getStatusBadgeClass($item['status']); ?>">
                                            <?php echo e($item['status']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('d M Y, h:i A', strtotime($item['created_at'])); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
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
