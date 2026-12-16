<?php
require_once 'includes/functions.php';

// Check if session exists before starting one
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Require login for scheduling appointments
if (!is_logged_in()) {
    set_flash_message('error', 'You must be logged in to schedule an appointment');
    redirect('login.php');
}

// Get current user
$user = get_logged_in_user();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $service = sanitize_input($_POST['service']);
    $preferred_date = sanitize_input($_POST['preferred_date']);
    $preferred_time = sanitize_input($_POST['preferred_time']);
    $notes = isset($_POST['notes']) ? sanitize_input($_POST['notes']) : '';
    $phone = sanitize_input($_POST['phone']);
    
    // Validate inputs
    $errors = [];
    
    if (empty($service)) {
        $errors[] = "Service is required";
    }
    
    if (empty($preferred_date)) {
        $errors[] = "Date is required";
    } elseif (strtotime($preferred_date) < strtotime(date('Y-m-d'))) {
        $errors[] = "Appointment date cannot be in the past";
    }
    
    if (empty($preferred_time)) {
        $errors[] = "Time is required";
    }
    
    if (empty($phone)) {
        $errors[] = "Phone number is required";
    }
    
    // If validation passes, save appointment
    if (empty($errors)) {
        // First, update user's phone if it changed
        if ($phone != $user['phone']) {
            global $conn;
            $user_id = $conn->real_escape_string($user['id']);
            $phone = $conn->real_escape_string($phone);
            $conn->query("UPDATE users SET phone = '$phone' WHERE id = '$user_id'");
        }
        
        // Save the appointment
        if (save_appointment($user['id'], $service, $preferred_date, $preferred_time, $notes)) {
            set_flash_message('success', 'Appointment request submitted successfully. We will contact you shortly to confirm.');
            redirect('calendar.php');
        } else {
            set_flash_message('error', 'Error submitting appointment request. Please try again later.');
            redirect('calendar.php');
        }
    } else {
        // If validation fails, set flash message and redirect back to form
        $error_message = implode("<br>", $errors);
        set_flash_message('error', $error_message);
        redirect('calendar.php');
    }
} else {
    // If not a POST request, redirect to form
    redirect('calendar.php');
}
?> 