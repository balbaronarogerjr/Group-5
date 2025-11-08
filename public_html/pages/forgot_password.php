<?php
///// Simulan natin ang session para sa future use
session_start();

require_once './../includes/db_connection.php';
///// I-include yung database connection

$error = '';
$success = '';
$showForm = true; ///// Flag para i-hide ang form kapag may success na

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];

    ///// I-check kung may user na may ganyang email
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user) {
        ///// Generate token (pang-reset)
        $token = bin2hex(random_bytes(32));
        $expires = date("Y-m-d H:i:s", strtotime('+1 hour'));

        ///// Store token sa database (kailangan mo muna magdagdag ng columns sa 'users' table: reset_token, token_expiry)
        $stmt = $pdo->prepare("UPDATE users SET reset_token = ?, token_expiry = ? WHERE email = ?");
        $stmt->execute([$token, $expires, $email]);

        ///// Halimbawa email send (you can replace this with actual email sending)
        $resetLink = "https://steelblue-horse-349798.hostingersite.com/pages/reset_password.php?token=$token";

        ///// Sa real system, send via mail() or PHPMailer
        $success = "Reset link sent! <a href='$resetLink'>Click here</a>";
        $showForm = false; ///// I-hide na ang form pag may success
    } else {
        $error = "Email not found.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Forgot Password</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="login-container">
        <h1>Forgot Password</h1>

        <?php if (!empty($error)) { echo "<p class='error'>$error</p>"; } ?>
        <?php if (!empty($success)) { echo "<p class='success'>$success</p>"; } ?>

        <?php if ($showForm): ?>
        <form method="POST" action="">
            <div class="input-group">
                <label for="email">Enter your email:</label>
                <input type="email" name="email" required>
            </div>
            <button type="submit" class="btn">Send Reset Link</button>
        </form>
        <?php endif; ?>

        <p><a href="login.php" class="ftr">Back to login</a></p>
    </div>
</body>
</html>
