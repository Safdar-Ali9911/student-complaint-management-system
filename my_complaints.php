<?php
require_once 'config/database.php';

// Protect page: only logged-in students can access
if (!isset($_SESSION['user_id']) || ($_SESSION['user_role'] ?? '') !== 'student') {
    header("Location: login.php");
    exit();
}

$student_id = (int)$_SESSION['user_id'];
$filterStatus = $_GET['status'] ?? 'All';
$allowedFilters = ['All', 'Pending', 'In Progress', 'Resolved'];
if (!in_array($filterStatus, $allowedFilters, true)) {
    $filterStatus = 'All';
}

$complaints = [];
if ($filterStatus === 'All') {
    $stmt = $conn->prepare("
        SELECT id, title, category, description, status, created_at
        FROM complaints
        WHERE user_id = ?
        ORDER BY created_at DESC
    ");
    $stmt->bind_param("i", $student_id);
} else {
    $stmt = $conn->prepare("
        SELECT id, title, category, description, status, created_at
        FROM complaints
        WHERE user_id = ? AND status = ?
        ORDER BY created_at DESC
    ");
    $stmt->bind_param("is", $student_id, $filterStatus);
}

$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $complaints[] = $row;
}
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Complaints - Student Complaint System</title>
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
                <a href="submit_complaint.php">Submit Complaint</a>
                <a href="my_complaints.php" class="active">My Complaints</a>
                <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
            </nav>
        </div>
    </header>

    <main class="container page-content">
        <div class="page-header">
            <div>
                <h1>My Submitted Complaints</h1>
                <p>View all complaints you have submitted and track their current status.</p>
            </div>
            <a href="submit_complaint.php" class="btn btn-primary">+ Submit New Complaint</a>
        </div>

        <!-- Filter Bar -->
        <div class="card toolbar-card mb-20">
            <div class="filter-tabs">
                <?php foreach ($allowedFilters as $statusOpt): ?>
                    <a
                        href="my_complaints.php?status=<?php echo urlencode($statusOpt); ?>"
                        class="filter-tab <?php echo ($filterStatus === $statusOpt) ? 'active' : ''; ?>"
                    >
                        <?php echo e($statusOpt); ?>
                    </a>
                <?php endforeach; ?>
            </div>
            <div class="search-box">
                <input type="text" id="tableSearch" placeholder="Search by title or category...">
            </div>
        </div>

        <!-- Complaints List -->
        <div class="card">
            <?php if (empty($complaints)): ?>
                <div class="empty-state">
                    <p>No complaints found for the selected filter.</p>
                    <a href="submit_complaint.php" class="btn btn-primary">Submit a Complaint</a>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="data-table" id="complaintsTable">
                        <thead>
                            <tr>
                                <th>#ID</th>
                                <th>Title</th>
                                <th>Category</th>
                                <th>Description</th>
                                <th>Status</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($complaints as $c): ?>
                                <tr>
                                    <td>#<?php echo (int)$c['id']; ?></td>
                                    <td><strong><?php echo e($c['title']); ?></strong></td>
                                    <td><?php echo e($c['category']); ?></td>
                                    <td class="desc-cell"><?php echo nl2br(e($c['description'])); ?></td>
                                    <td>
                                        <span class="badge <?php echo getStatusBadgeClass($c['status']); ?>">
                                            <?php echo e($c['status']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('d M Y, h:i A', strtotime($c['created_at'])); ?></td>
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
