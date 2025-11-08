<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head><title>Request OTP</title></head>
<body>
<h2>Enter your email to receive OTP</h2>
<form method="POST" action="send_otp.php">
  <label>Enter your email:</label>
  <input type="email" name="email" required />
  <button type="submit">Send OTP</button>
</form>
</body>
</html>
