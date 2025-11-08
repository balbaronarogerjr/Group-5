<?php
// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Capture the password from the form input
    $password = $_POST['password'];

    // Hash the password securely
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password Hashing</title>
</head>
<body>
    <h1>Password Hashing Example</h1>

    <form method="POST" action="">
        <label for="password">Enter Password:</label>
        <input type="password" id="password" name="password" required><br><br>
        <button type="submit">Hash Password</button>
    </form>

    <?php
    if (isset($hashed_password)) {
        echo "<h2>Hashed Password:</h2>";
        echo "<p><strong>$hashed_password</strong></p>";
    }
    ?>
</body>
</html>
