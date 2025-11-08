<?php
session_start();

$enteredOtp = $_POST['otp'] ?? '';
$savedOtp = $_SESSION['otp'] ?? '';
$otpTime = $_SESSION['otp_time'] ?? 0;

if (!$enteredOtp || !$savedOtp) {
    die('OTP not found. Please request again.');
}

if (time() - $otpTime > 600) { // 10 minutes expiry
    die('OTP expired. Please resend OTP.');
}

if ($enteredOtp === $savedOtp) {
    // OTP is correct! Proceed to login or dashboard
    echo 'OTP verified successfully! You can now login.';
    // Optionally unset OTP session vars here
    unset($_SESSION['otp'], $_SESSION['otp_time'], $_SESSION['otp_email']);
} else {
    echo 'Incorrect OTP. Please try again.';
}
