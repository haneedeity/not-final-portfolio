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

if (isset($_GET['id'])) {
    $appointment_id = sanitize_input($_GET['id']);
    
    // Validate input
    if (empty($appointment_id)) {
        set_flash_message('error', 'Invalid appointment ID');
        header('Location: appointments.php');
        exit();
    }
    
    global $conn;
    $appointment_id = $conn->real_escape_string($appointment_id);
    
    // Check if appointment exists and is in confirmed status
    $check_sql = "SELECT a.*, u.name as patient_name, u.email as patient_email 
                 FROM appointments a 
                 JOIN users u ON a.user_id = u.id 
                 WHERE a.id = '$appointment_id' AND a.status = 'confirmed'";
    
    $result = $conn->query($check_sql);
    
    if ($result->num_rows == 0) {
        set_flash_message('error', 'Appointment not found or not in confirmed status');
        header('Location: appointments.php');
        exit();
    }
    
    $appointment = $result->fetch_assoc();
    
    // Update appointment status to completed
    $sql = "UPDATE appointments SET 
            status = 'completed', 
            updated_at = NOW() 
            WHERE id = '$appointment_id'";
    
    if ($conn->query($sql)) {
        // Add record to appointment history
        $staff_id = $_SESSION['user_id'];
        $history_sql = "INSERT INTO appointment_history 
                        (appointment_id, action, performed_by, details, created_at) 
                        VALUES ('$appointment_id', 'completed', '$staff_id', 
                                'Appointment marked as completed', NOW())";
        
        // Check if appointment_history table exists before inserting
        if ($conn->query("SHOW TABLES LIKE 'appointment_history'")->num_rows > 0) {
            $conn->query($history_sql);
        }
        
        // Send notification to patient (optional)
        // Example: send_appointment_completed_notification($appointment['patient_email'], $appointment['patient_name']);
        
        set_flash_message('success', 'Appointment marked as completed');
    } else {
        set_flash_message('error', 'Error updating appointment: ' . $conn->error);
    }
} else {
    set_flash_message('error', 'Invalid request');
}

header('Location: appointments.php');
exit();
?> 