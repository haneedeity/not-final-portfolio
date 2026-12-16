<?php
// Make sure session is started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once '../includes/functions.php';

// Check if user is logged in
if (!is_logged_in()) {
    echo "Not logged in";
    exit();
}

// Check role directly without using require_role
$user_role = get_current_user_role();
echo "Current user role: " . $user_role;

// Show session data for debugging
echo "<pre>";
print_r($_SESSION);
echo "</pre>";
?> 