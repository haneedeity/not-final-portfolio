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
    $dentist_id = sanitize_input($_POST['dentist_id']);
    $notes = sanitize_input($_POST['notes']);
    
    // Validate inputs
    if (empty($appointment_id) || empty($dentist_id)) {
        set_flash_message('error', 'Appointment ID and dentist assignment are required');
        header('Location: appointments.php');
        exit();
    }
    
    // Update appointment to confirmed status and assign dentist
    global $conn;
    $appointment_id = $conn->real_escape_string($appointment_id);
    $dentist_id = $conn->real_escape_string($dentist_id);
    $notes = $conn->real_escape_string($notes);
    
    // Get appointment and patient details for notification
    $appointment_query = "SELECT a.*, u.email, u.name FROM appointments a 
                          JOIN users u ON a.user_id = u.id 
                          WHERE a.id = '$appointment_id'";
    $appointment_details = $conn->query($appointment_query)->fetch_assoc();
    
    // Get dentist name for notification
    $dentist_query = "SELECT name FROM users WHERE id = '$dentist_id'";
    $dentist_result = $conn->query($dentist_query);
    $dentist_name = $dentist_result->fetch_assoc()['name'];
    
    // Update appointment status to confirmed
    $sql = "UPDATE appointments SET 
            status = 'confirmed', 
            dentist_id = '$dentist_id', 
            notes = '$notes', 
            updated_at = NOW() 
            WHERE id = '$appointment_id'";
    
    if ($conn->query($sql)) {
        // Add approval record to appointment history
        $staff_id = $_SESSION['user_id'];
        $history_sql = "INSERT INTO appointment_history 
                        (appointment_id, action, performed_by, details, created_at) 
                        VALUES ('$appointment_id', 'approved', '$staff_id', 
                                'Appointment approved and assigned to Dr. $dentist_name', NOW())";
        
        // Check if appointment_history table exists before inserting
        if ($conn->query("SHOW TABLES LIKE 'appointment_history'")->num_rows > 0) {
            $conn->query($history_sql);
        }
        
        // Send notification to patient (you can implement actual email sending here)
        if ($appointment_details) {
            // Email notification code would go here
            // Example: send_appointment_approval_notification($appointment_details['email'], $appointment_details['name'], $dentist_name);
        }
        
        set_flash_message('success', 'Appointment approved and assigned to ' . $dentist_name);
    } else {
        set_flash_message('error', 'Error approving appointment: ' . $conn->error);
    }
} else {
    set_flash_message('error', 'Invalid request method');
}

header('Location: appointments.php');
exit();
?> 