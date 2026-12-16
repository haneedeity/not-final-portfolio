<?php
session_start();
require_once '../includes/functions.php';

// Check if user is logged in and is admin
if (!is_logged_in() || get_current_user_role() !== 'admin') {
    die("Permission denied");
}

// This is just a test file to check database connectivity
global $conn;

$user_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($user_id > 0) {
    // Just check if the user exists
    $sql = "SELECT * FROM users WHERE id = $user_id";
    $result = $conn->query($sql);
    
    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();
        echo "User exists: " . $user['name'] . " (Role: " . $user['role'] . ")<br>";
        
        // Check if we can delete this user
        if ($user['role'] == 'admin') {
            echo "Cannot delete admin users";
        } else {
            echo "User can be deleted";
        }
    } else {
        echo "User not found";
    }
} else {
    echo "No user ID provided";
}
?> 