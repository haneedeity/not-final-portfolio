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

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $appointment_id = sanitize_input($_POST['appointment_id']);
    $patient_id = sanitize_input($_POST['patient_id']);
    $patient_name = sanitize_input($_POST['patient_name']);
    $patient_email = sanitize_input($_POST['patient_email']);
    $subject = sanitize_input($_POST['subject']);
    $message = sanitize_input($_POST['message']);
    
    // Validate inputs
    if (empty($patient_id) || empty($subject) || empty($message)) {
        set_flash_message('error', 'Patient, subject, and message are required');
        header('Location: appointments.php');
        exit();
    }
    
    // Process sending message
    global $conn;
    $appointment_id = $conn->real_escape_string($appointment_id);
    $patient_id = $conn->real_escape_string($patient_id);
    $subject = $conn->real_escape_string($subject);
    $message = $conn->real_escape_string($message);
    $staff_id = $_SESSION['user_id'];
    
    // Save message to database
    $sql = "INSERT INTO messages (sender_id, receiver_id, subject, message, related_to, related_id, created_at) 
            VALUES ('$staff_id', '$patient_id', '$subject', '$message', 'appointment', '$appointment_id', NOW())";
    
    if ($conn->query($sql)) {
        // Log message sent action
        $history_sql = "INSERT INTO appointment_history 
                        (appointment_id, action, performed_by, details, created_at) 
                        VALUES ('$appointment_id', 'message_sent', '$staff_id', 
                                'Message sent to patient: $subject', NOW())";
        
        // Check if appointment_history table exists before inserting
        if ($conn->query("SHOW TABLES LIKE 'appointment_history'")->num_rows > 0) {
            $conn->query($history_sql);
        }
        
        // Send actual email (you can implement the actual email sending here)
        // Example: send_email($patient_email, $patient_name, $subject, $message);
        
        set_flash_message('success', 'Message sent to ' . $patient_name);
    } else {
        set_flash_message('error', 'Error sending message: ' . $conn->error);
    }
} else {
    set_flash_message('error', 'Invalid request method');
}

header('Location: appointments.php');
exit();
?> 