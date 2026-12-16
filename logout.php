<?php
// Start the session first
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Store a temporary logout message
$logout_message = "You have been successfully logged out";

// Clear all session variables
$_SESSION = array();

// Delete the session cookie
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Destroy the session
session_destroy();

// Start a new session for the flash message
session_start();
$_SESSION['flash'] = array(
    'type' => 'success',
    'message' => $logout_message
);

// Redirect to the login page
header("Location: login.php");
exit();
?> 