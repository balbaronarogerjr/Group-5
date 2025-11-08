<?php
// I-include ang database connection (PDO)
require_once './../includes/db_connection.php';

session_start(); // Simula ng session, para magamit session data

// Check kung admin yung naka-login
if ($_SESSION['role'] !== 'admin') {
    header('Location: index.php'); // Kung hindi admin, balik sa homepage
    exit; // Itigil agad script
}

if (isset($_GET['vote_id'])) {
    $vote_id = $_GET['vote_id']; // Kunin yung ID ng vote na gusto i-delete

    // I-delete yung vote galing sa database
    $stmt = $pdo->prepare("DELETE FROM votes WHERE id = ?");
    $stmt->execute([$vote_id]);

    // Balik sa admin dashboard pagkatapos mag-delete
    header('Location: ./admin_dashboard.php');
	exit;

}
?>

