<?php
session_start();
require_once './../includes/db_connection.php';

// Check if admin is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

// Fetch all reports joined with student info
$stmt = $pdo->prepare("
    SELECT reports.id, reports.subject, reports.description, reports.created_at, users.username AS student_name
    FROM reports
    JOIN users ON reports.student_id = users.id
    ORDER BY reports.created_at DESC
");
$stmt->execute();
$reports = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Admin - View Reports</title>
    <style>
    body { 
		font-family: Arial, sans-serif;
		background: url('voters_list.jpg') no-repeat center center fixed;
		background-size: cover;
		background-position: center;
		background-attachment: fixed;
		color: white;
		margin: 0;
		padding: 0; 
	}
	header, footer {
		text-align: center;
		margin: 10px 0;
	}
    table {
		width: 100%; /* Ensure table fills the section */
		max-width: 900px; /* Limit the table width */
		border-collapse: collapse;
		table-layout: auto; /* Auto layout for column width */
		margin: 0 auto; /* Center the table */ 
	}
    th, td { 
		padding: 10px;
		text-align: left;
		border: 1px solid #ddd; 
	}
    th {
		background-color: #4CAF50;
		color: white;
		text-align: center;
	}
        tr:nth-child(even) { background: transparent; }
	h1 { 
		text-align: center;
		margin-bottom: 10px 0;
	}
	a {
		background-color: #00cc99;
		color: black;
		padding: 10px 20px;
		border-radius: 10px;
		text-decoration: none;
		font-weight: bold;
		text-align: center;
	}

	a:hover {
		text-decoration: underline;
	}
	p{
		text-align: center;
	}
    </style>
</head>
<body>
	<header>
		<h1>Submitted Reports</h1>
		<a href="admin_dashboard.php">Back to Dashboard</a>
	</header><br><br>
	<?php if (isset($_GET['message'])): ?>
    <p style="color: lightgreen; text-align:center;"><?= htmlspecialchars($_GET['message']) ?></p>
	<?php endif; ?>

    <?php if (empty($reports)): ?>
        <p style="font-size: 100px; color: white;">No reports submitted yet.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Student</th>
                    <th>Subject</th>
                    <th>Description</th>
                    <th>Submitted At</th>
					<th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($reports as $report): ?>
                <tr>
                    <td><?= htmlspecialchars($report['student_name']) ?></td>
                    <td><?= htmlspecialchars($report['subject']) ?></td>
                    <td><?= nl2br(htmlspecialchars($report['description'])) ?></td>
                    <td><?= htmlspecialchars($report['created_at']) ?></td>
					<td style="text-align: center;">
						<form method="POST" action="delete_report.php" onsubmit="return confirm('Are you sure you want to delete this report?');">
						<input type="hidden" name="report_id" value="<?= $report['id'] ?>">
						<button type="submit" style="background-color: red; color: white; border: none; padding: 5px 10px; border-radius: 4px; cursor: pointer;">Delete</button>
						</form>
					</td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
<footer>
    <p>&copy; 2025 School Voting System</p>
</footer>
</body>
</html>
