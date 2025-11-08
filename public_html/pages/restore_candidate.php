<?php
session_start();///// Start ng session para magamit ang session data (e.g. role ng user)
///// I-include ang database connection gamit PDO
require_once './../includes/db_connection.php';
if ($_SESSION['role'] !== 'admin') {
    // Kung hindi admin, redirect sa admin dashboard (or you could send them to index.php too)
    header('Location: admin_dashboard.php');
    exit;
}
if (isset($_GET['id'])) {
    $id = $_GET['id']; ///// Kunin ang ID ng candidate na gusto i-restore

    /////I-update yung `is_deleted` field sa database to 0 (ibig sabihin active na ulit)
    $stmt = $pdo->prepare("UPDATE candidates SET is_deleted = 0 WHERE id = ?");
    $stmt->execute([$id]);

    ///// Balik agad sa admin dashboard after ma-restore
    header('Location: ./admin_dashboard.php');
	exit;

}
?>

