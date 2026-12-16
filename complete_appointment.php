<?php
session_start();
require_once '../includes/functions.php';
require_once '../includes/dentist_functions.php';

// Check if user is logged in and is dentist
require_role('dentist');

$dentist_id = $_SESSION['user_id'];

// Check if appointment ID is provided
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    set_flash_message('error', 'Invalid appointment ID');
    header('Location: dashboard.php');
    exit();
}

$appointment_id = intval($_GET['id']);

// Try to complete the appointment
if (complete_appointment($appointment_id, $dentist_id)) {
    set_flash_message('success', 'Appointment marked as completed successfully');
    
    // Check if we should redirect back to a specific page
    $redirect = isset($_GET['return']) ? sanitize_input($_GET['return']) : 'dashboard.php';
    
    // Add security check to prevent open redirect
    if (!in_array($redirect, ['dashboard.php', 'appointments.php', 'view_appointment.php'])) {
        $redirect = 'dashboard.php';
    }
    
    // If returning to view appointment, include the ID
    if ($redirect == 'view_appointment.php') {
        $redirect .= "?id=$appointment_id";
    }
    
    header("Location: $redirect");
} else {
    set_flash_message('error', 'Failed to mark appointment as completed. Please try again.');
    header('Location: dashboard.php');
}
exit();
?> 