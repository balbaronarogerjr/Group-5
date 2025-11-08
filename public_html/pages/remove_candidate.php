<?php
session_start(); 
// Simula ng session para magamit natin ang session data (pang-check kung sino yung naka-login)

require_once './../includes/db_connection.php';
// I-include yung database connection (PDO)

if ($_SESSION['role'] !== 'admin') {
    // Check kung admin ang role
    header('Location: admin_dashboard.php'); // Kung hindi, balik na lang sa dashboard
    exit;
}
if (isset($_GET['id'])) {
    $id = $_GET['id']; // Kunin yung ID ng kandidato na gusto i-delete

    // I-update yung `is_deleted` field para sa soft delete
    $stmt = $pdo->prepare("UPDATE candidates SET is_deleted = 1 WHERE id = ?");
    $stmt->execute([$id]); // Execute yung update query gamit ang candidate ID

    // After soft delete, balik sa admin dashboard
    header('Location: ./admin_dashboard.php');
	exit;

}
?>

