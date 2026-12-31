
<?php
require_once("includes/security.php");

// Allow POST requests only
if($_SERVER['REQUEST_METHOD'] !== 'POST'){
    header("Location: login.php");
    exit();
}

// Validate CSRF token
validate_csrf_token();

// Clear session variables
$_SESSION = [];

// Delete session cookie
if(ini_get("session.use_cookies")){
    $params = session_get_cookie_params();

    setcookie(
        session_name(),
        '',
        [
            'expires' => time() - 42000,
            'path' => $params['path'],
            'domain' => $params['domain'],
            'secure' => $params['secure'],
            'httponly' => $params['httponly'],
            'samesite' => $params['samesite']
        ]
    );
}

// Destroy session
session_destroy();

// Redirect to login
header("Location: login.php");
exit();
?>
