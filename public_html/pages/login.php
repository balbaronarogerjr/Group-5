<?php
///// Import PHPMailer classes first
require __DIR__ . '/../vendor/autoload.php'; // Composer autoload

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

session_start(); 

require_once './../includes/db_connection.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $otp = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT); // 6-digit OTP
        $expiry = date("Y-m-d H:i:s", strtotime("+10 minutes"));

        $stmt = $pdo->prepare("UPDATE users SET otp = ?, otp_expiry = ? WHERE id = ?");
        $stmt->execute([$otp, $expiry, $user['id']]);

        $mail = new PHPMailer(true);

        try {
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'schoolvotinggroup@gmail.com';        /////your Gmail
            $mail->Password   = 'pjxk ptbm kzui rorz';           ///// app password in Gmail 
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;

            $mail->setFrom('your-email@gmail.com', 'School Voting System');
            $mail->addAddress($user['email'], $user['username']);

            $mail->isHTML(true);
            $mail->Subject = 'Your OTP Code';
            $mail->Body    = "<p>Hello <b>{$user['username']}</b>,</p>
                              <p>Your OTP code is: <b>{$otp}</b></p>
                              <p>This code will expire in 10 minutes.</p>";
            $mail->AltBody = "Your OTP code is: {$otp}";

            $mail->send();

            // ✅ Only set session and redirect if email was sent successfully
            $_SESSION['pending_user_id'] = $user['id'];
			$_SESSION['otp'] = $otp;
			$_SESSION['otp_time'] = time();
			$_SESSION['role'] = $user['role'];
            header("Location: verify_otp.php");
            exit;

        } catch (Exception $e) {
            $error = "Mailer Error: " . $mail->ErrorInfo;
        }

    } else {
        $error = "Invalid username or password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"> <!-- Para sa tamang character encoding -->
    <title>Login</title> <!-- Title ng page -->

    <link rel="stylesheet" href="styles.css"> <!-- External CSS-->

    <!-- Font Awesome CDN para sa eye icon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
    <header>
        <h1>School Voting System</h1>
    </header>

    <div class="login-container">
        <h1>Login Here</h1>

        <!-- Error message kung meron -->
        <?php if (!empty($error)) { echo "<p class='error'>$error</p>"; } ?>

        <!-- Actual login form -->
        <form method="POST" action="">
            <div class="input-group">
                <label for="username">Username:</label>
                <input type="text" id="username" name="username" required><br><br>
            </div>

            <div class="input-group password-group">
                <label for="password">Password:</label>
                <div class="password-wrapper">
                    <input type="password" id="password" name="password" required>
                    <!-- Eye icon to toggle password visibility -->
                    <span class="toggle-password" onclick="togglePassword()">
                        <i class="fas fa-eye" id="eye-icon"></i>
                    </span>
                </div>
            </div>

            <button type="submit" class="btn">Login</button>
        </form>
        <p>Don't have an account? <a href="register.php" class="ftr">Register here</a></p>
		<p><a href="forgot_password.php" class="ftr">Forgot your password?</a></p>
    </div>
<script>
function togglePassword() {
    const passwordInput = document.getElementById('password'); // kunin password input
    const eyeIcon = document.getElementById('eye-icon');       // kunin icon

    if (passwordInput.type === "password") {
        passwordInput.type = "text";  // ipakita password
        eyeIcon.classList.remove("fa-eye");         
        eyeIcon.classList.add("fa-eye-slash");     // palitan icon
    } else {
        passwordInput.type = "password"; // itago ulit password
        eyeIcon.classList.remove("fa-eye-slash");
        eyeIcon.classList.add("fa-eye");           // balik icon
    }
}
</script>
</body>
</html>
