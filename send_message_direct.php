<?php
session_start();
require_once '../includes/functions.php';

// Check if user is logged in and is staff
if (!is_logged_in()) {
    set_flash_message('error', 'Please login to access this page');
    header('Location: ../login.php');
    exit();
}

// Check if user has the right role
$user_role = get_current_user_role();
if ($user_role !== 'staff') {
    set_flash_message('error', 'You do not have permission to access this page');
    header('Location: ../index.php');
    exit();
}

// Get current user
$user = get_logged_in_user();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate inputs
    $receiver_id = isset($_POST['receiver_id']) ? intval($_POST['receiver_id']) : 0;
    $subject = isset($_POST['subject']) ? sanitize_input($_POST['subject']) : '';
    $message = isset($_POST['message']) ? sanitize_input($_POST['message']) : '';
    
    $errors = [];
    
    if (empty($receiver_id)) {
        $errors[] = "Recipient is required";
    }
    
    if (empty($subject)) {
        $errors[] = "Subject is required";
    }
    
    if (empty($message)) {
        $errors[] = "Message content is required";
    }
    
    if (empty($errors)) {
        // Verify receiver exists and is a valid user
        $receiver = get_user_by_id($receiver_id);
        
        if ($receiver && in_array($receiver['role'], ['customer', 'dentist', 'staff', 'admin'])) {
            // Send the message
            if (save_message($user['id'], $receiver_id, $subject, $message)) {
                set_flash_message('success', 'Message sent successfully to ' . $receiver['name']);
                header('Location: messages.php');
                exit();
            } else {
                set_flash_message('error', 'Error sending message. Please try again later.');
            }
        } else {
            set_flash_message('error', 'Invalid recipient. Please select a valid user.');
        }
    } else {
        $error_message = implode("<br>", $errors);
        set_flash_message('error', $error_message);
    }
} else {
    set_flash_message('error', 'Invalid request method');
}

// Redirect back
header('Location: messages.php?tab=compose');
exit();
?> 