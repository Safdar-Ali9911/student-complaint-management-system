<?php
// =================================================================
// Database Connection & Common Helper Functions
// =================================================================

// Start PHP session if it has not been started yet
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// XAMPP Default MySQL Configuration
$db_host = "localhost";
$db_user = "root";
$db_pass = ""; // Default XAMPP MySQL password is empty
$db_name = "student_complaint_system";

// Create MySQLi database connection
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

// Check connection and show a clear error message if it fails
if ($conn->connect_error) {
    die(
        "<div style='font-family: sans-serif; max-width: 600px; margin: 50px auto; padding: 20px; border: 1px solid #dc2626; border-radius: 8px; background: #fef2f2; color: #991b1b;'>" .
        "<h3>Database Connection Failed</h3>" .
        "<p><strong>Error:</strong> " . htmlspecialchars($conn->connect_error) . "</p>" .
        "<p>Please make sure MySQL is running in XAMPP and you have imported <code>database.sql</code> into phpMyAdmin.</p>" .
        "</div>"
    );
}

// Set character encoding to UTF-8 for proper text handling
$conn->set_charset("utf8mb4");

/**
 * Helper function to safely escape HTML output (prevents XSS attacks).
 */
function e($text) {
    return htmlspecialchars((string)$text, ENT_QUOTES, 'UTF-8');
}

/**
 * Helper function to return CSS class name for complaint status badges.
 */
function getStatusBadgeClass($status) {
    if ($status === 'Resolved') {
        return 'badge-resolved';
    } elseif ($status === 'In Progress') {
        return 'badge-progress';
    }
    return 'badge-pending';
}
?>
