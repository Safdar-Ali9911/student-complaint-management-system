<?php
require_once '../config/database.php';

// Protect endpoint: only logged-in admins can update statuses
if (!isset($_SESSION['user_id']) || ($_SESSION['user_role'] ?? '') !== 'admin') {
    header("Location: login.php");
    exit();
}

// Allow only POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: dashboard.php");
    exit();
}

$complaint_id  = isset($_POST['complaint_id']) ? (int)$_POST['complaint_id'] : 0;
$new_status    = trim($_POST['status'] ?? '');
$return_filter = $_POST['return_filter'] ?? 'All';

$allowedStatuses = ['Pending', 'In Progress', 'Resolved'];
$allowedFilters  = ['All', 'Pending', 'In Progress', 'Resolved'];

if (!in_array($return_filter, $allowedFilters, true)) {
    $return_filter = 'All';
}

// Validate input values
if ($complaint_id <= 0 || !in_array($new_status, $allowedStatuses, true)) {
    $_SESSION['flash_error'] = "Invalid complaint ID or status selected.";
    header("Location: dashboard.php?status=" . urlencode($return_filter));
    exit();
}

// Update the complaint status in the database using a prepared statement
$stmt = $conn->prepare("UPDATE complaints SET status = ? WHERE id = ?");
$stmt->bind_param("si", $new_status, $complaint_id);

if ($stmt->execute()) {
    $_SESSION['flash_success'] = "Complaint #{$complaint_id} status updated to '{$new_status}'.";
} else {
    $_SESSION['flash_error'] = "Failed to update complaint status. Please try again.";
}

$stmt->close();

header("Location: dashboard.php?status=" . urlencode($return_filter));
exit();
?>
