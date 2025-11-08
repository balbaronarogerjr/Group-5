<?php
session_start();
require_once './../includes/db_connection.php';

// Set the timezone to Philippine Standard Time
date_default_timezone_set('Asia/Manila');

// Token passed in the URL
$token = $_GET['token'] ?? '';
$error = '';
$success = '';

// Trim any potential leading/trailing spaces
$token = trim($token);

// Check token expiry and current time
$stmt = $pdo->prepare("SELECT *, CONVERT_TZ(token_expiry, '+00:00', '+08:00') AS `token_expiry_pht`, NOW() AS `current_time` FROM users WHERE reset_token = ?");
$stmt->execute([$token]);
$user = $stmt->fetch();

// If the form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $token = $_POST['token'];         // Token from form
    $newPassword = $_POST['password']; // New password
    $confirmPassword = $_POST['confirm_password']; // Confirm password

    if ($user) {
        // Check if the token has expired (converted to PHT)
        if ($user['token_expiry_pht'] < date("Y-m-d H:i:s")) {
            $error = "The token has expired.";
        } else {
            // Check if new password and confirm password match
            if ($newPassword !== $confirmPassword) {
                $error = "Passwords do not match.";
            } else {
                // Update password and clear the token
                $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("UPDATE users SET password = ?, reset_token = NULL, token_expiry = NULL WHERE id = ?");
                $stmt->execute([$hashedPassword, $user['id']]);
                $success = "Password has been reset successfully.";
            }
        }
    } else {
        $error = "Invalid token.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password</title>
    <link rel="stylesheet" href="styles.css">
    <!-- FontAwesome CDN for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <style>
        .password-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }
        .toggle-password {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h1>Reset Password</h1>

        <?php
        if (!empty($error)) { echo "<p class='error'>$error</p>"; }
        if (!empty($success)) { echo "<p class='success'>$success</p>"; }
        ?>

        <?php if (empty($success)) { ?>
        <form method="POST" action="">
            <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">

            <!-- New Password Field -->
            <div class="input-group">
                <label for="password">New Password:</label>
                <div class="password-wrapper">
                    <input type="password" name="password" id="password" required>
                    <span class="toggle-password" onclick="togglePassword('password')">
                        <i class="fas fa-eye" id="eye-icon-password"></i>
                    </span>
                </div>
            </div>

            <!-- Confirm Password Field -->
            <div class="input-group">
                <label for="confirm_password">Confirm Password:</label>
                <div class="password-wrapper">
                    <input type="password" name="confirm_password" id="confirm_password" required>
                    <span class="toggle-password" onclick="togglePassword('confirm_password')">
                        <i class="fas fa-eye" id="eye-icon-confirm-password"></i>
                    </span>
                </div>
            </div>

            <button type="submit" class="btn">Reset Password</button>
        </form>
        <?php } ?>

        <p><a href="login.php" class="ftr">Back to login</a></p>
    </div>

    <script>
        function togglePassword(fieldId) {
            const passwordField = document.getElementById(fieldId); 
            const eyeIcon = document.getElementById('eye-icon-' + fieldId); 

            if (passwordField.type === "password") {
                passwordField.type = "text"; 
                eyeIcon.classList.remove("fa-eye");         
                eyeIcon.classList.add("fa-eye-slash");
            } else {
                passwordField.type = "password"; 
                eyeIcon.classList.remove("fa-eye-slash");
                eyeIcon.classList.add("fa-eye");          
            }
        }
    </script>
</body>
</html>
