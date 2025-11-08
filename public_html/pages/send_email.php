<?php
// This page is now a client UI that posts to the REST API at ./api/send_email.php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password</title>
    <link rel="stylesheet" href="styles.css"> <!-- Include your CSS here -->
</head>
<body>
    <div class="login-container">
        <h1>Forgot Password</h1>
        <form id="reset-form">
            <div class="input-group">
                <label for="email">Enter your email:</label>
                <input id="email" type="email" name="email" required>
            </div>
            <button type="submit" class="btn">Send Reset Link</button>
        </form>
        <p id="message" style="margin-top:1rem;color:#333"></p>
        <p><a href="login.php" class="ftr">Back to Login</a></p>
    </div>

    <script>
    document.getElementById('reset-form').addEventListener('submit', async function (e) {
        e.preventDefault();
        const email = document.getElementById('email').value.trim();
        const messageEl = document.getElementById('message');
        messageEl.textContent = 'Sending...';

        try {
            const resp = await fetch('./api/send_email.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ email })
            });
            const data = await resp.json();
            if (resp.ok && data.success) {
                messageEl.style.color = 'green';
                messageEl.textContent = data.message || 'Reset link sent. Check your email.';
            } else {
                messageEl.style.color = 'crimson';
                messageEl.textContent = data.message || 'Error sending reset link.';
            }
        } catch (err) {
            messageEl.style.color = 'crimson';
            messageEl.textContent = 'Network error. Please try again later.';
            console.error(err);
        }
    });
    </script>
</body>
</html>
