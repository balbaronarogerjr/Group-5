<?php
// Konekta sa database gamit PDO
require_once './../includes/db_connection.php';

session_start(); // Start ng session

// Check kung admin ang naka-login
if ($_SESSION['role'] !== 'admin') {
    header('Location: index.php'); // Kung hindi admin, i-redirect palabas
    exit;
}
if (isset($_GET['vote_id'])) {
    $vote_id = $_GET['vote_id']; // Kunin yung ID ng vote na gusto i-restore

    ///// I-restore ang vote sa pamamagitan ng pag-set ng `is_deleted = FALSE`
    $stmt = $pdo->prepare("UPDATE votes SET is_deleted = FALSE WHERE id = ?");
    $stmt->execute([$vote_id]); // Execute with the vote ID

    // After restore, balik sa admin dashboard
    header('Location: ./admin_dashboard.php');
	exit;

}
?>

