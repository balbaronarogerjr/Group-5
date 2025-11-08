<?php
session_start();
require_once './../includes/db_connection.php';

// Check if user is admin (assuming admin role)
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $report_id = $_POST['report_id'] ?? null;

    if ($report_id) {
        $stmt = $pdo->prepare("DELETE FROM reports WHERE id = ?");
        $stmt->execute([$report_id]);

        // Redirect back with success message
        header("Location: view_reports.php?message=" . urlencode("Report deleted successfully."));
        exit;
    }
}

// Redirect back if something goes wrong
header("Location: view_reports.php?message=" . urlencode("Invalid request."));
exit;
?>
