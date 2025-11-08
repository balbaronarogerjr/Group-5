<?php
session_start();

require_once './../includes/db_connection.php';

if (!isset($_SESSION['pending_user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['pending_user_id'];

$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if ($user) {
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['role'] = $user['role'];
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $entered_otp = $_POST['otp'];

    if (!isset($_SESSION['otp']) || !isset($_SESSION['role']) || !isset($_SESSION['otp_time'])) {
        echo "Session expired or invalid access.";
        exit;
    }

    $otp_generated_time = $_SESSION['otp_time'];
    $current_time = time();

    if (($current_time - $otp_generated_time) > 300) {
        echo "OTP expired. Please request a new one.";
        unset($_SESSION['otp']);
        exit;
    }

    if ($entered_otp == $_SESSION['otp']) {
        // Clear OTP after successful match
        unset($_SESSION['otp']);
        unset($_SESSION['otp_time']);
        unset($_SESSION['pending_user_id']);

        // Redirect based on role
        if ($user['role'] == 'admin') {
            header("Location: admin_dashboard.php");
            exit;
        } else {
            header("Location: student_dashboard.php");
            exit;
        }
    } else {
        echo "Incorrect OTP. Please try again.";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Verify OTP</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
        <h1>Verify OTP</h1>
    </header>

    <div class="verify-otp-container">
        <h2>Enter the OTP sent to your email</h2>

        <?php if (isset($error)) { echo "<p class='error'>$error</p>"; } ?>

        <!-- OTP verification form -->
        <form method="POST" action="">
            <div class="input-group">
                <label for="otp">OTP:</label>
                <input type="text" id="otp" name="otp" required><br><br>
            </div>

            <button type="submit" class="btn">Verify OTP</button>
        </form>
    </div>
</body>
</html>
