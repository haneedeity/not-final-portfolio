<?php
session_start();
require_once '../includes/functions.php';

// Check if user is logged in and is staff
require_role('staff');

// Check if appointment ID is provided
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    set_flash_message('error', 'Invalid appointment ID');
    header('Location: appointments.php');
    exit();
}

$appointment_id = intval($_GET['id']);
$return_page = isset($_GET['return']) ? $_GET['return'] : 'appointments.php';

// Get the appointment to ensure it exists and is pending
$sql = "SELECT * FROM appointments WHERE id = $appointment_id AND status = 'pending'";
$result = $conn->query($sql);

if (!$result || $result->num_rows == 0) {
    set_flash_message('error', 'Appointment not found or is not in pending status');
    header("Location: $return_page");
    exit();
}

// Update the appointment status to confirmed
$update_sql = "UPDATE appointments SET status = 'confirmed', updated_at = NOW() WHERE id = $appointment_id";

if ($conn->query($update_sql)) {
    set_flash_message('success', 'Appointment has been confirmed successfully');
    
    // Get patient info for notification
    $patient_sql = "SELECT a.*, u.email as patient_email, u.name as patient_name 
                   FROM appointments a 
                   JOIN users u ON a.user_id = u.id 
                   WHERE a.id = $appointment_id";
    $patient_result = $conn->query($patient_sql);
    
    if ($patient_result && $patient_result->num_rows > 0) {
        $appointment = $patient_result->fetch_assoc();
        
        // Send confirmation message to patient
        $staff_id = $_SESSION['user_id'];
        $patient_id = $appointment['user_id'];
        $subject = "Appointment Confirmation";
        $message = "Dear {$appointment['patient_name']},\n\n";
        $message .= "Your appointment scheduled for " . date('F d, Y', strtotime($appointment['appointment_date'])) . " at " . date('h:i A', strtotime($appointment['appointment_time'])) . " has been confirmed.\n\n";
        $message .= "Service: {$appointment['service']}\n";
        $message .= "Please arrive 15 minutes before your scheduled time.\n\n";
        $message .= "If you need to reschedule or cancel, please contact us as soon as possible.\n\n";
        $message .= "Thank you,\nC.M. Policarpio Dental Clinic Staff";
        
        save_message($staff_id, $patient_id, $subject, $message);
    }
    
    // If the return page is view_appointment.php, append the id parameter
    if ($return_page == 'view_appointment.php') {
        header("Location: $return_page?id=$appointment_id");
    } else {
        header("Location: $return_page");
    }
} else {
    set_flash_message('error', 'Failed to confirm appointment. Please try again.');
    
    // If the return page is view_appointment.php, append the id parameter
    if ($return_page == 'view_appointment.php') {
        header("Location: $return_page?id=$appointment_id");
    } else {
        header("Location: $return_page");
    }
}
exit();
?> 