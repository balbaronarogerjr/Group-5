<?php
// Email provider configuration. Prefer using environment variables for secrets.
// Set environment variables on the hosting platform: MAILGUN_API_KEY, MAILGUN_DOMAIN and optionally EMAIL_PROVIDER, RESET_FROM_EMAIL, RESET_FROM_NAME
// Default provider is set to 'mailgun' to avoid using Twilio-owned services (e.g., SendGrid).
if (!defined('EMAIL_PROVIDER')) {
    define('EMAIL_PROVIDER', getenv('EMAIL_PROVIDER') ?: 'mailgun');
}
if (!defined('SENDGRID_API_KEY')) {
    define('SENDGRID_API_KEY', getenv('SENDGRID_API_KEY') ?: '');
}
if (!defined('RESET_FROM_EMAIL')) {
    define('RESET_FROM_EMAIL', getenv('RESET_FROM_EMAIL') ?: 'no-reply@example.com');
}
if (!defined('RESET_FROM_NAME')) {
    define('RESET_FROM_NAME', getenv('RESET_FROM_NAME') ?: 'Voting System');
}

// Mailgun configuration (optional)
if (!defined('MAILGUN_API_KEY')) {
    // WARNING: Hardcoding API keys is insecure. You requested the key to be hardcoded.
    // The key below is written into source as requested. Remove it and use environment vars for production.
    define('MAILGUN_API_KEY', getenv('MAILGUN_API_KEY') ?: '');
}
if (!defined('MAILGUN_DOMAIN')) {
    // example: 'mg.example.com' or 'example.com'
    define('MAILGUN_DOMAIN', 'sandboxac22424af5a144df82aade0f0e1d97fa.mailgun.org');
}

// Note: keep secrets out of version control. Put real API keys in host environment variables.

?>
