<?php
session_start();
require_once './../includes/db_connection.php';

// ///// Restrict access to admins only /////
if ($_SESSION['role'] !== 'admin') {
    header('Location: index.php');
    exit;
}

// ///// Handle voter removal (Remove voter) /////
if (isset($_GET['remove'])) {
    $voter_id = $_GET['remove'];

    // ///// Ensure the user is a student before deleting /////
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ? AND role = 'student'");
    $stmt->execute([$voter_id]);
    $voter = $stmt->fetch();

    if ($voter) {
        // ///// Delete the voter from the database /////
        $delete_stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
        $delete_stmt->execute([$voter_id]);

        // ///// Redirect back to voters list page after deletion /////
        header('Location: voters_list.php');
        exit;
    }
}

// ///// Query to get all registered voters (students) and whether they have voted or not /////
$stmt = $pdo->prepare("SELECT  users.id, users.username, MAX(votes.id) AS vote_id 
					   FROM users 
                       LEFT JOIN votes ON users.id = votes.user_id AND votes.is_deleted = 0 
                       WHERE users.role = 'student'
					   GROUP BY users.id");
$stmt->execute();
$voters = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Voters List - Admin</title>
    <link rel="stylesheet" href="admin.css">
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

.section-box {
    width: 100%;
    max-width: 900px; /* Limit the width of the box */
    margin: 0 auto; /* Center the section */
    padding: 20px;
    border-radius: 10px;
    background: rgba(0, 0, 0, 0.4); /* Semi-transparent black background */
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.6); /* Optional shadow for depth */
}

/* Table settings */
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
}

.btn-remove {
    padding: 5px 10px;
    background-color: #f44336;
    color: white;
    text-decoration: none;
    border-radius: 5px;
}

.btn-remove:hover {
    background-color: #d32f2f;
}

/* Vote status colors */
.vote-status {
    font-weight: bold;
}

.voted {
    color: #4CAF50; /* Green for "Voted" */
}

.not-voted {
    color: #F44336; /* Red for "Not Voted" */
}
a {
background-color: #00cc99;
    color: black;
    padding: 10px 20px;
    border-radius: 10px;
    text-decoration: none;
    font-weight: bold;
}

a:hover {
text-decoration: underline;
}
h2{
text-align: center;
}

    </style>
</head>
<body>

<header>
    <h1>Voters List</h1>
    <a href="admin_dashboard.php">Back to Dashboard</a>
</header>

<main>
    <h2>List of Registered Voters (Students)</h2>

    <div class="section-box">
        <?php if (!empty($voters)): ?>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Username</th>
                    <th>Vote Status</th>
                    <th>Action</th>
                </tr>
                <?php foreach ($voters as $voter): ?>
                    <tr>
                        <td><?= htmlspecialchars($voter['id']); ?></td>
                        <td><?= htmlspecialchars($voter['username']); ?></td>
                        <td>
                            <?php if ($voter['vote_id']): ?>
                                <span class="vote-status voted">Voted</span>
                            <?php else: ?>
                                <span class="vote-status not-voted">Not Voted Yet</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="voters_list.php?remove=<?= $voter['id']; ?>" class="btn-remove" onclick="return confirm('Are you sure you want to remove this voter?')">Remove</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php else: ?>
            <p>No voters registered yet.</p>
        <?php endif; ?>
    </div>
</main>

<footer>
    <p>&copy; 2025 School Voting System</p>
</footer>

</body>
</html>
