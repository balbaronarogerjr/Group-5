<?php
session_start();
require_once './../includes/db_connection.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch current user data
$stmt = $pdo->prepare("SELECT username, email FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if (!$user) {
    die("User not found.");
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['password_confirmation'];

    // Basic validation
    if (empty($username) || empty($email)) {
        $message = "Username and email cannot be empty.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Invalid email format.";
    } elseif (!empty($password) && $password !== $confirm_password) {
        // Check if the password and confirm password match
        $message = "Passwords do not match.";
    } else {
        if (!empty($password)) {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("UPDATE users SET username = ?, email = ?, password = ? WHERE id = ?");
            $stmt->execute([$username, $email, $hashed_password, $user_id]);
        } else {
            $stmt = $pdo->prepare("UPDATE users SET username = ?, email = ? WHERE id = ?");
            $stmt->execute([$username, $email, $user_id]);
        }
        $message = "Profile updated successfully.";
        // Redirect to the dashboard after successful profile update
        // header('Location: admin_dashboard.php'); // Adjust the redirect to the correct dashboard page
        //exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Edit Profile</title>
    <style>
        /* General Body Styling */
        body {
            background: url('edit_profile.jpg') no-repeat center center fixed;
            background-size: cover;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: white;
            margin: 0;
            padding: 0;
        }

        .form-container {
            width: 100%;
            max-width: 500px;
            margin: 50px auto;
            background: rgba(0, 0, 0, 0.8);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.6);
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #eee;
        }

        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
            font-size: 1.1rem;
            color: white;
        }

        input[type="text"], input[type="email"], input[type="password"] {
            width: 100%;
            padding: 12px;
            margin-top: 8px;
            border: none;
            border-radius: 10px;
            font-size: 1rem;
            background: rgba(255, 255, 255, 0.15);
            color: white;
            outline: none;
            box-sizing: border-box;
            transition: background 0.3s ease;
        }

        input[type="text"]:focus, input[type="email"]:focus, input[type="password"]:focus {
            background: rgba(255, 255, 255, 0.3);
            box-shadow: 0 0 8px #3a9bdc;
        }

        button {
            margin-top: 25px;
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 10px;
            font-size: 1.2rem;
            font-weight: bold;
            background-color: #3a9bdc;
            color: white;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        button:hover {
            background-color: #2573b8;
        }

        .success-message {
            text-align: center;
            margin-bottom: 20px;
            color: #7cf27c;
            font-weight: bold;
        }

        /* Success message styling */
        .message {
            text-align: center;
            margin-bottom: 20px;
            color: #7cf27c;
            font-weight: bold;
        }

        /* Back button styling */
        .back-button {
            display: inline-block;
            margin-top: 15px;
            text-decoration: none;
            padding: 10px 40px;
            background-color: #ff4444;
            color: white;
            border-radius: 10px;
            text-align: center;
            width: 100%;
            cursor: pointer;
            transition: background-color 0.3s ease;
			width: auto; 
            margin-left: 50%;
            transform: translateX(-50%);
        }

        .back-button:hover {
            background-color: #ff2e2e;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Edit Profile</h2>

        <?php if ($message): ?>
            <div class="message"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <label for="username">Username:</label>
            <input type="text" name="username" value="<?= htmlspecialchars($user['username']) ?>" required />

            <label for="email">Email:</label>
            <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required />

            <label for="password">New Password (leave blank to keep current):</label>
            <input type="password" name="password" />

            <label for="password_confirmation">Confirm New Password:</label>
            <input type="password" name="password_confirmation" />

            <button type="submit">Update Profile</button>
        </form>

        <!-- Back Button -->
        <a href="javascript:history.back()" class="back-button">Back</a>
    </div>
</body>
</html>
