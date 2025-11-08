<?php
session_start();
require './../includes/db_connection.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    ///// Pagkuha ng data mula sa form
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
	$password = $_POST['password'];
	$confirm_password = $_POST['confirm_password'];
    $role = $_POST['role'];

    ///// Pag-validate ng inputs
    if (empty($username) || empty($email) || empty($password) || empty($confirm_password) || empty($role)) {
        $error = "All fields are required!";
		} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
		$error = "Invalid email format!";
		} elseif ($password !== $confirm_password) {
		$error = "Passwords do not match!";
		} else {
        ///// Check kung username o email ay nagamit na
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$username, $email]);
        $user = $stmt->fetch();

        if ($user) {
            $error = "Username or email is already exists!";
        } else {
            ///// Hash the password securely
            $password_hash = password_hash($password, PASSWORD_DEFAULT);

            ///// I-insert ang bagong user
            $stmt = $pdo->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)");
            $stmt->execute([$username, $email, $password_hash, $role]);

            $success = "User successfully registered! Redirecting to login...";
			header("refresh:3;url=login.php"); // Redirect after 3 seconds

        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register New User</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet" />

    <!-- Internal CSS -->
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: url('register.jpg') no-repeat center center/cover;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            color: white;
        }

        .container {
            background-color: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(10px);
            padding: 2rem;
            border-radius: 10px;
            max-width: 400px;
            width: 90%;
            text-align: center;
        }

        h1 {
            margin-bottom: 1.5rem;
        }

        label {
            display: block;
            text-align: left;
            margin: 10px 0 5px;
            font-weight: 500;
        }

        input, select {
            width: 100%;
            padding: 10px;
            margin-bottom: 1rem;
            border: none;
            border-radius: 5px;
        }

        button {
            width: 100%;
            padding: 10px;
            background-color: #4CAF50;
            border: none;
            border-radius: 5px;
            color: white;
            font-size: 1rem;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        button:hover {
            background-color: #45a049;
        }

        .message {
            margin-bottom: 1rem;
        }

        a.button {
            display: inline-block;
            margin-top: 1rem;
            padding: 10px 15px;
            background-color: #2196F3;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: background-color 0.3s ease;
        }

        a.button:hover {
            background-color: #1976D2;
        }
    </style>
</head>
<body>

    <div class="container">
        <h1>Register New User</h1>

        <!-- Display error message if exists -->
        <?php if (!empty($error)) { echo "<p class='message' style='color:red;'>$error</p>"; } ?>

        <!-- Display success message after registration -->
        <?php if (!empty($success)) { echo "<p class='message' style='color:lightgreen;'>$success</p>"; } ?>

        <!-- Display the form if the registration was not successful yet -->
        <form method="POST" action="register.php">

            <label for="username">Username:</label>
            <input type="text" id="username" name="username" required>
			
			<label for="email">Email:</label>
			<input type="email" id="email" name="email" required>

            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>
			
			<label for="confirm_password">Confirm Password:</label>
			<input type="password" id="confirm_password" name="confirm_password" required>


            <label for="role">Role:</label>
            <select name="role" required>
                <option value="student">Student</option>
                <option value="admin">Admin</option>
            </select>

            <button type="submit">Register</button>
        </form>

        <a href="login.php" class="button">Back to Login Page</a>
    </div>

</body>
</html>

