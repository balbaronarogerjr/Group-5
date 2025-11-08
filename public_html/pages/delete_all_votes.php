<?php
session_start(); 
require_once './../includes/db_connection.php';

///// para lamang sa admin ang page 
if ($_SESSION['role'] !== 'admin') {
    ///// kapag hindi admin ang nag login automatic babalik sa index.php o sa main page/dashboard
    header('Location: index.php'); 
    exit; 
}

///// DELETE ALL votes - soft delete by setting is_deleted = 1
$stmt = $pdo->prepare("UPDATE votes SET is_deleted = 1");
$stmt->execute(); ///// execute query

///// After deleting all votes, redirect back to admin dashboard
header('Location: ./admin_dashboard.php'); 
exit;
?>
