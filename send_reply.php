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
    $message_id = isset($_POST['message_id']) ? intval($_POST['message_id']) : 0;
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
        // Get information about the original message to set parent_id
        global $conn;
        $sql = "SELECT * FROM messages WHERE id = " . $conn->real_escape_string($message_id);
        $result = $conn->query($sql);
        
        if ($result && $result->num_rows > 0) {
            $original_message = $result->fetch_assoc();
            
            // Determine parent_id
            $parent_id = $original_message['parent_id'] ? $original_message['parent_id'] : $message_id;
            
            // Save the reply
            if (save_message($user['id'], $receiver_id, $subject, $message, $parent_id)) {
                // Get receiver info
                $receiver = get_user_by_id($receiver_id);
                $receiver_name = $receiver ? $receiver['name'] : 'Patient';
                
                set_flash_message('success', 'Your reply has been sent successfully to ' . $receiver_name);
                
                // Redirect back to the message
                header('Location: view_message.php?id=' . $message_id);
                exit();
            } else {
                set_flash_message('error', 'Error sending message. Please try again later.');
            }
        } else {
            set_flash_message('error', 'Original message not found.');
        }
    } else {
        $error_message = implode("<br>", $errors);
        set_flash_message('error', $error_message);
    }
} else {
    set_flash_message('error', 'Invalid request method');
}

// Redirect back
header('Location: dashboard.php');
exit();
?> 