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
    $reason = sanitize_input($_POST['reason']);
    
    // Validate inputs
    if (empty($appointment_id) || empty($reason)) {
        set_flash_message('error', 'Appointment ID and reason for declining are required');
        header('Location: appointments.php');
        exit();
    }
    
    // Update appointment status to cancelled and add reason as note
    global $conn;
    $appointment_id = $conn->real_escape_string($appointment_id);
    $reason = $conn->real_escape_string($reason);
    
    // Get appointment and patient details for notification
    $appointment_query = "SELECT a.*, u.email, u.name FROM appointments a 
                          JOIN users u ON a.user_id = u.id 
                          WHERE a.id = '$appointment_id'";
    $appointment_details = $conn->query($appointment_query)->fetch_assoc();
    
    // Update appointment status to cancelled
    $sql = "UPDATE appointments SET 
            status = 'cancelled', 
            notes = CONCAT(IFNULL(notes,''), '\n\nDeclined Reason: $reason'), 
            updated_at = NOW() 
            WHERE id = '$appointment_id'";
    
    if ($conn->query($sql)) {
        // Add decline record to appointment history
        $staff_id = $_SESSION['user_id'];
        $history_sql = "INSERT INTO appointment_history 
                        (appointment_id, action, performed_by, details, created_at) 
                        VALUES ('$appointment_id', 'declined', '$staff_id', 
                                'Appointment declined. Reason: $reason', NOW())";
        
        // Check if appointment_history table exists before inserting
        if ($conn->query("SHOW TABLES LIKE 'appointment_history'")->num_rows > 0) {
            $conn->query($history_sql);
        }
        
        // Send notification to patient (you can implement actual email sending here)
        if ($appointment_details) {
            // Email notification code would go here
            // Example: send_appointment_decline_notification($appointment_details['email'], $appointment_details['name'], $reason);
        }
        
        set_flash_message('success', 'Appointment has been declined');
    } else {
        set_flash_message('error', 'Error declining appointment: ' . $conn->error);
    }
} else {
    set_flash_message('error', 'Invalid request method');
}

header('Location: appointments.php');
exit();
?> 