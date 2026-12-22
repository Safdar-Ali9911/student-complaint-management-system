<?php
require_once '../config/database.php';

// Protect page: only logged-in admins can access
if (!isset($_SESSION['user_id']) || ($_SESSION['user_role'] ?? '') !== 'admin') {
    header("Location: login.php");
    exit();
}

$admin_name = $_SESSION['user_name'];

// Read and clear any one-time flash message from status updates
$flashSuccess = $_SESSION['flash_success'] ?? '';
$flashError   = $_SESSION['flash_error'] ?? '';
unset($_SESSION['flash_success'], $_SESSION['flash_error']);

// Filter by status if requested
$filterStatus = $_GET['status'] ?? 'All';
$allowedFilters = ['All', 'Pending', 'In Progress', 'Resolved'];
if (!in_array($filterStatus, $allowedFilters, true)) {
    $filterStatus = 'All';
}

// Fetch overall statistics across all student complaints
$stats = [
    'total'       => 0,
    'pending'     => 0,
    'in_progress' => 0,
    'resolved'    => 0
];

$statSql = "
    SELECT
        COUNT(*) AS total,
        SUM(CASE WHEN status = 'Pending' THEN 1 ELSE 0 END) AS pending,
        SUM(CASE WHEN status = 'In Progress' THEN 1 ELSE 0 END) AS in_progress,
        SUM(CASE WHEN status = 'Resolved' THEN 1 ELSE 0 END) AS resolved
    FROM complaints
";
$statRes = $conn->query($statSql);
if ($statRes && ($row = $statRes->fetch_assoc())) {
    $stats['total']       = (int)$row['total'];
    $stats['pending']     = (int)$row['pending'];
    $stats['in_progress'] = (int)$row['in_progress'];
    $stats['resolved']    = (int)$row['resolved'];
}

// Fetch complaints joined with student details
$complaints = [];
if ($filterStatus === 'All') {
    $stmt = $conn->prepare("
        SELECT c.id, c.title, c.category, c.description, c.status, c.created_at,
               u.name AS student_name, u.email AS student_email
        FROM complaints c
        INNER JOIN users u ON c.user_id = u.id
        ORDER BY c.created_at DESC
    ");
} else {
    $stmt = $conn->prepare("
        SELECT c.id, c.title, c.category, c.description, c.status, c.created_at,
               u.name AS student_name, u.email AS student_email
        FROM complaints c
        INNER JOIN users u ON c.user_id = u.id
        WHERE c.status = ?
        ORDER BY c.created_at DESC
    ");
    $stmt->bind_param("s", $filterStatus);
}

$stmt->execute();
$res = $stmt->get_result();
while ($item = $res->fetch_assoc()) {
    $complaints[] = $item;
}
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Student Complaint System</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <header class="navbar navbar-admin">
        <div class="container nav-container">
            <a href="dashboard.php" class="brand">
                <span class="brand-icon brand-icon-admin">AD</span>
                <span class="brand-text">Admin Dashboard</span>
            </a>
            <button class="nav-toggle" id="navToggle" aria-label="Toggle Menu">&#9776;</button>
            <nav class="nav-links" id="navLinks">
                <a href="dashboard.php" class="active">All Complaints</a>
                <a href="../index.php">Public Home</a>
                <a href="../logout.php" class="btn btn-outline-light btn-sm">Logout</a>
            </nav>
        </div>
    </header>

    <main class="container page-content">
        <div class="page-header">
            <div>
                <h1>Administrator Overview</h1>
                <p>Logged in as <strong><?php echo e($admin_name); ?></strong>. Review complaints and update resolution statuses.</p>
            </div>
        </div>

        <?php if (!empty($flashSuccess)): ?>
            <div class="alert alert-success">
                <?php echo e($flashSuccess); ?>
                <button class="alert-close" type="button">&times;</button>
            </div>
        <?php endif; ?>

        <?php if (!empty($flashError)): ?>
            <div class="alert alert-danger">
                <?php echo e($flashError); ?>
                <button class="alert-close" type="button">&times;</button>
            </div>
        <?php endif; ?>

        <!-- Summary Cards -->
        <div class="grid-4 mb-24">
            <div class="card stat-card stat-navy">
                <span class="stat-label">Total Complaints</span>
                <span class="stat-value"><?php echo $stats['total']; ?></span>
            </div>
            <div class="card stat-card stat-amber">
                <span class="stat-label">Pending Complaints</span>
                <span class="stat-value"><?php echo $stats['pending']; ?></span>
            </div>
            <div class="card stat-card stat-blue">
                <span class="stat-label">In Progress</span>
                <span class="stat-value"><?php echo $stats['in_progress']; ?></span>
            </div>
            <div class="card stat-card stat-green">
                <span class="stat-label">Resolved Complaints</span>
                <span class="stat-value"><?php echo $stats['resolved']; ?></span>
            </div>
        </div>

        <!-- Filter & Live Search Bar -->
        <div class="card toolbar-card mb-20">
            <div class="filter-tabs">
                <?php foreach ($allowedFilters as $statusOpt): ?>
                    <a
                        href="dashboard.php?status=<?php echo urlencode($statusOpt); ?>"
                        class="filter-tab <?php echo ($filterStatus === $statusOpt) ? 'active' : ''; ?>"
                    >
                        <?php echo e($statusOpt); ?>
                    </a>
                <?php endforeach; ?>
            </div>
            <div class="search-box">
                <input type="text" id="tableSearch" placeholder="Search student, title, or category...">
            </div>
        </div>

        <!-- All Complaints Management Table -->
        <div class="card">
            <div class="card-header">
                <h2>Student Complaints (<?php echo count($complaints); ?>)</h2>
            </div>

            <?php if (empty($complaints)): ?>
                <div class="empty-state">
                    <p>No student complaints match the selected filter.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="data-table" id="complaintsTable">
                        <thead>
                            <tr>
                                <th>#ID</th>
                                <th>Student</th>
                                <th>Complaint Details</th>
                                <th>Category</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Update Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($complaints as $c): ?>
                                <tr>
                                    <td>#<?php echo (int)$c['id']; ?></td>
                                    <td>
                                        <strong><?php echo e($c['student_name']); ?></strong><br>
                                        <small class="text-muted"><?php echo e($c['student_email']); ?></small>
                                    </td>
                                    <td class="desc-cell">
                                        <strong><?php echo e($c['title']); ?></strong><br>
                                        <span class="text-muted"><?php echo nl2br(e($c['description'])); ?></span>
                                    </td>
                                    <td><?php echo e($c['category']); ?></td>
                                    <td>
                                        <span class="badge <?php echo getStatusBadgeClass($c['status']); ?>">
                                            <?php echo e($c['status']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('d M Y', strtotime($c['created_at'])); ?></td>
                                    <td>
                                        <form method="POST" action="update_status.php" class="status-form">
                                            <input type="hidden" name="complaint_id" value="<?php echo (int)$c['id']; ?>">
                                            <input type="hidden" name="return_filter" value="<?php echo e($filterStatus); ?>">
                                            <select name="status" class="status-select" aria-label="Select Status">
                                                <option value="Pending" <?php echo ($c['status'] === 'Pending') ? 'selected' : ''; ?>>Pending</option>
                                                <option value="In Progress" <?php echo ($c['status'] === 'In Progress') ? 'selected' : ''; ?>>In Progress</option>
                                                <option value="Resolved" <?php echo ($c['status'] === 'Resolved') ? 'selected' : ''; ?>>Resolved</option>
                                            </select>
                                            <button type="submit" class="btn btn-primary btn-xs">Update</button>
                                        </form>
                                    </td>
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
            <p>&copy; <?php echo date('Y'); ?> Student Complaint Management System — Admin Panel.</p>
        </div>
    </footer>

    <script src="../assets/js/script.js"></script>
</body>
</html>
