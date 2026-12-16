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

// Get count before deletion for reporting
global $conn;
$count_sql = "SELECT COUNT(*) as total FROM appointments WHERE is_archived = 1";
$count_result = $conn->query($count_sql);
$count_row = $count_result->fetch_assoc();
$total_deleted = $count_row['total'];

// First get all archived appointment IDs
$get_ids_sql = "SELECT id FROM appointments WHERE is_archived = 1";
$ids_result = $conn->query($get_ids_sql);

if ($ids_result && $ids_result->num_rows > 0) {
    // Start a transaction to ensure data consistency
    $conn->begin_transaction();
    
    try {
        // Get all appointment IDs
        $appointment_ids = array();
        while ($row = $ids_result->fetch_assoc()) {
            $appointment_ids[] = $row['id'];
        }
        
        // Delete related medical records first
        if (!empty($appointment_ids)) {
            $ids_string = implode(',', $appointment_ids);
            $delete_records_sql = "DELETE FROM medical_records WHERE appointment_id IN ($ids_string)";
            $conn->query($delete_records_sql);
            
            // Now delete the appointments
            $delete_appointments_sql = "DELETE FROM appointments WHERE id IN ($ids_string)";
            $conn->query($delete_appointments_sql);
        }
        
        // Commit the transaction
        $conn->commit();
        
        // Create a more specific message based on how many were deleted
        if ($total_deleted > 0) {
            set_flash_message('success', "$total_deleted archived appointment(s) have been permanently deleted");
        } else {
            set_flash_message('info', "No archived appointments were found to delete");
        }
    } catch (Exception $e) {
        // An error occurred; rollback the transaction
        $conn->rollback();
        set_flash_message('error', 'Error deleting archived appointments: ' . $e->getMessage());
    }
} else {
    set_flash_message('info', "No archived appointments were found to delete");
}

// Redirect back to archived appointments page
header('Location: archived_appointments.php');
exit();
?> 