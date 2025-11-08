<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $role = $_POST['role']; // 'student' or 'admin'

    // Generate OTP
    $otp = rand(100000, 999999);

    // Store in session
    $_SESSION['otp'] = $otp;
    $_SESSION['email'] = $email;
    $_SESSION['role'] = $role;
	$_SESSION['otp_time'] = time(); 

    // Send OTP email via Mailgun HTTP API
    require_once __DIR__ . '/../includes/email_config.php';

    // Basic validation
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo 'Invalid email address.';
        exit;
    }

    if (empty(MAILGUN_API_KEY) || empty(MAILGUN_DOMAIN)) {
        echo 'Mailgun is not configured. Please set MAILGUN_API_KEY and MAILGUN_DOMAIN.';
        exit;
    }

    $subject = 'Your OTP Code';
    $text = "Your OTP is: $otp";

    $postFields = [
        'from' => RESET_FROM_NAME . ' <' . RESET_FROM_EMAIL . '>',
        'to' => $email,
        'subject' => $subject,
        'text' => $text
    ];

    $ch = curl_init('https://api.mailgun.net/v3/' . MAILGUN_DOMAIN . '/messages');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_USERPWD, 'api:' . MAILGUN_API_KEY);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $postFields);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlErr = curl_error($ch);
    curl_close($ch);

    if ($response === false || $httpCode < 200 || $httpCode >= 300) {
        // Show a helpful error for debugging; in production you may want to log this instead
        $providerMsg = $response ?: $curlErr;
        echo "Error sending OTP: " . htmlspecialchars($providerMsg);
        exit;
    }

    // On success redirect to verification page
    header('Location: verify_otp.php');
    exit();
}
?>
