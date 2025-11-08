<?php
// REST API endpoint to send password reset emails using an external provider (SendGrid by default).
// Expects JSON POST: { "email": "user@example.com" }
header('Content-Type: application/json');

require_once __DIR__ . '/../../includes/db_connection.php';
require_once __DIR__ . '/../../includes/email_config.php';

// Allow only POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$email = isset($input['email']) ? trim($input['email']) : null;

if (!$email || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid email']);
    exit;
}

// Lookup user
$stmt = $pdo->prepare('SELECT * FROM users WHERE email = ?');
$stmt->execute([$email]);
$user = $stmt->fetch();
if (!$user) {
    http_response_code(404);
    echo json_encode(['success' => false, 'message' => 'No user with that email']);
    exit;
}

// Generate token and save
try {
    $token = bin2hex(random_bytes(32));
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Could not generate token']);
    exit;
}
$expires = date('Y-m-d H:i:s', strtotime('+1 hour'));
$update = $pdo->prepare('UPDATE users SET reset_token = ?, token_expiry = ? WHERE email = ?');
$update->execute([$token, $expires, $email]);

// Build reset link dynamically (strip /pages/api/... from PHP_SELF)
$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'];
$phpPath = $_SERVER['PHP_SELF'];
$basePath = preg_replace('#/pages/api/.*$#', '', $phpPath);
$resetLink = $scheme . '://' . $host . $basePath . '/reset_password.php?token=' . $token;

// Prepare email content
$subject = 'Password Reset Request';
$htmlContent = "<p>Hello,</p><p>We received a request to reset your password. Click the link below to reset it (link expires in 1 hour):</p><p><a href=\"$resetLink\">$resetLink</a></p><p>If you didn't request this, please ignore this message.</p>";

// This API only uses Mailgun. SendGrid/Twilio services have been intentionally removed per request.
if (empty(MAILGUN_API_KEY) || empty(MAILGUN_DOMAIN)) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Mailgun not configured (MAILGUN_API_KEY or MAILGUN_DOMAIN missing)']);
    exit;
}

$mgDomain = MAILGUN_DOMAIN;
$postFields = [
    'from' => RESET_FROM_NAME . ' <' . RESET_FROM_EMAIL . '>',
    'to' => $email,
    'subject' => $subject,
    'html' => $htmlContent
];

$ch = curl_init('https://api.mailgun.net/v3/' . $mgDomain . '/messages');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_USERPWD, 'api:' . MAILGUN_API_KEY);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $postFields);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curlErr = curl_error($ch);
curl_close($ch);

if ($response === false || ($httpCode < 200 || $httpCode >= 300)) {
    http_response_code(502);
    echo json_encode(['success' => false, 'message' => 'Failed to send email via Mailgun', 'provider_response' => $response ?: $curlErr, 'http_code' => $httpCode]);
    exit;
}

echo json_encode(['success' => true, 'message' => 'Reset link sent (Mailgun)']);
exit;

?>
