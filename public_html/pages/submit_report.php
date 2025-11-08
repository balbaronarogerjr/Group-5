<?php
session_start();
require_once './../includes/db_connection.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = $_SESSION['user_id'];
    $subject = trim($_POST['subject']);
    $description = trim($_POST['description']);

    if ($subject !== '' && $description !== '') {
        // Check if the same report already exists to prevent duplicates
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM reports WHERE student_id = ? AND subject = ? AND description = ?");
        $stmt->execute([$student_id, $subject, $description]);
        $count = $stmt->fetchColumn();

        if ($count == 0) {
            $stmt = $pdo->prepare("INSERT INTO reports (student_id, subject, description) VALUES (?, ?, ?)");
            $stmt->execute([$student_id, $subject, $description]);
            $message = "Report submitted successfully!";
        } else {
            $message = "You have already submitted this report.";
        }
    } else {
        $message = "Please fill in all fields.";
    }

    // Redirect to avoid form resubmission on reload
    header("Location: student_dashboard.php?report_message=" . urlencode($message));
    exit;
}
?>
