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
    $status = sanitize_input($_POST['status']);
    $dentist_id = sanitize_input($_POST['dentist_id']);
    $notes = sanitize_input($_POST['notes']);
    
    // Validate input
    if (empty($appointment_id) || empty($status)) {
        set_flash_message('error', 'Appointment ID and status are required');
        header('Location: appointments.php');
        exit();
    }
    
    // Verify status is valid
    if (!in_array($status, ['pending', 'confirmed', 'completed', 'cancelled'])) {
        set_flash_message('error', 'Invalid status');
        header('Location: appointments.php');
        exit();
    }
    
    // Update appointment
    global $conn;
    $appointment_id = $conn->real_escape_string($appointment_id);
    $status = $conn->real_escape_string($status);
    $dentist_id = $conn->real_escape_string($dentist_id);
    $notes = $conn->real_escape_string($notes);
    
    // Check if dentist_id is empty and set to NULL if it is
    $dentist_id_query = empty($dentist_id) ? "NULL" : "'$dentist_id'";
    
    $sql = "UPDATE appointments SET 
            status = '$status', 
            dentist_id = $dentist_id_query, 
            notes = '$notes', 
            updated_at = NOW() 
            WHERE id = '$appointment_id'";
    
    if ($conn->query($sql)) {
        // Optionally send notification to patient about status change
        $appointment_details = $conn->query("SELECT a.*, u.email, u.name FROM appointments a JOIN users u ON a.user_id = u.id WHERE a.id = '$appointment_id'")->fetch_assoc();
        
        if ($appointment_details) {
            // You can add email notification code here
            // Example: send_appointment_status_notification($appointment_details['email'], $appointment_details['name'], $status);
        }
        
        set_flash_message('success', 'Appointment updated successfully');
    } else {
        set_flash_message('error', 'Error updating appointment: ' . $conn->error);
    }
} else {
    set_flash_message('error', 'Invalid request');
}

header('Location: appointments.php');
exit();
?> 