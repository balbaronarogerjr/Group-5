<?php
session_start();
require_once './../includes/db_connection.php';

if (!isset($_SESSION['pending_user_id'])) {
    ///// Kapag walang pending na user sa session, i-redirect sa login page
    header("Location: login.php");
    exit;
}

$userId = $_SESSION['pending_user_id'];

$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$userId]);
$user = $stmt->fetch();

if (!$user) {
    ///// Kapag walang nahanap na user, i-redirect sa login page
    header("Location: login.php");
    exit;
}

$cooldown = 60; // cooldown na 60 segundo
$now = time();
$canResend = true;
$timeLeft = 0;

///// Tingnan kung pasado na ang cooldown bago magpadala ng bagong OTP
if (isset($_SESSION['last_otp_sent_time'])) {
    $elapsed = $now - $_SESSION['last_otp_sent_time'];
    if ($elapsed < $cooldown) {
        $canResend = false;
        $timeLeft = $cooldown - $elapsed;
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $canResend) {
    try {
        ///// Gumawa ng bagong OTP at expiration time
        $otp = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
        $expiry = date("Y-m-d H:i:s", strtotime("+10 minutes"));

        ///// I-update ang OTP sa database
        $stmt = $pdo->prepare("UPDATE users SET otp = ?, otp_expiry = ? WHERE id = ?");
        $stmt->execute([$otp, $expiry, $userId]);

        ///// I-send ang OTP gamit ang existing send_otp.php
        require 'send_otp.php';

        ///// I-save ang oras ng pagpapadala ng OTP para sa cooldown
        $_SESSION['last_otp_sent_time'] = $now;
        $success = "Naipadala na ang bagong OTP sa iyong email.";
        $canResend = false;
        $timeLeft = $cooldown;
    } catch (Exception $e) {
        ///// Kapag nagkaroon ng error sa pagpapadala ng OTP
        $error = "Nabigong magpadala ng OTP. Pakisubukang muli.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Magpadala Muli ng OTP</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="login-container">
    <h1>Magpadala Muli ng OTP</h1>

    <?php if (!empty($success)) echo "<p class='success'>$success</p>"; ?>
    <?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>

    <?php if ($canResend): ?>
        <form method="POST">
            <button type="submit" class="btn">Magpadala Muli ng OTP</button>
        </form>
    <?php else: ?>
        <p>Pakihintay ang <span id="timer"><?php echo $timeLeft; ?></span> segundo bago magpadala muli ng OTP.</p>
    <?php endif; ?>

    <p><a href="verify_otp.php">Bumalik sa Pag-verify ng OTP</a></p>
</div>

<?php if (!$canResend): ?>
<script>
// Countdown timer para sa resend button
let timeLeft = <?php echo $timeLeft; ?>;
const timerEl = document.getElementById('timer');

const countdown = setInterval(() => {
    timeLeft--;
    timerEl.textContent = timeLeft;
    if (timeLeft <= 0) {
        clearInterval(countdown);
        location.reload(); // I-reload ang page para lumabas uli ang button
    }
}, 1000);
</script>
<?php endif; ?>

</body>
</html>
