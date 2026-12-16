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
    $user_id = sanitize_input($_POST['user_id']);
    $service = sanitize_input($_POST['service']);
    $appointment_date = sanitize_input($_POST['appointment_date']);
    $appointment_time = sanitize_input($_POST['appointment_time']);
    $dentist_id = sanitize_input($_POST['dentist_id']);
    $notes = sanitize_input($_POST['notes']);
    
    // Default status to pending
    $status = 'pending';
    
    // Validate inputs
    $errors = [];
    
    if (empty($user_id)) {
        $errors[] = "Patient is required";
    }
    
    if (empty($service)) {
        $errors[] = "Service is required";
    }
    
    if (empty($appointment_date)) {
        $errors[] = "Appointment date is required";
    } elseif (strtotime($appointment_date) < strtotime(date('Y-m-d'))) {
        $errors[] = "Appointment date cannot be in the past";
    }
    
    if (empty($appointment_time)) {
        $errors[] = "Appointment time is required";
    }
    
    if (empty($errors)) {
        global $conn;
        
        // Format date and time values
        $formatted_date = date('Y-m-d', strtotime($appointment_date));
        $formatted_time = date('H:i:s', strtotime($appointment_time));
        
        // Check for dentist availability for the selected date and time
        if (!empty($dentist_id)) {
            $dentist_id_escaped = $conn->real_escape_string($dentist_id);
            $date_escaped = $conn->real_escape_string($formatted_date);
            $time_escaped = $conn->real_escape_string($formatted_time);
            
            $sql = "SELECT id FROM appointments 
                    WHERE dentist_id = '$dentist_id_escaped' 
                    AND appointment_date = '$date_escaped' 
                    AND appointment_time = '$time_escaped'
                    AND status != 'cancelled'";
            
            $conflicting_appointments = $conn->query($sql);
            
            if ($conflicting_appointments->num_rows > 0) {
                $errors[] = "The selected dentist is not available at this time. Please choose another time or dentist.";
            }
        }
        
        if (empty($errors)) {
            // Prepare and execute SQL query
            $user_id = $conn->real_escape_string($user_id);
            $service = $conn->real_escape_string($service);
            $formatted_date = $conn->real_escape_string($formatted_date);
            $formatted_time = $conn->real_escape_string($formatted_time);
            $dentist_id = !empty($dentist_id) ? "'" . $conn->real_escape_string($dentist_id) . "'" : "NULL";
            $notes = $conn->real_escape_string($notes);
            $status = $conn->real_escape_string($status);
            
            $sql = "INSERT INTO appointments (user_id, service, appointment_date, appointment_time, dentist_id, notes, status, created_at, updated_at) 
                    VALUES ('$user_id', '$service', '$formatted_date', '$formatted_time', $dentist_id, '$notes', '$status', NOW(), NOW())";
                    
            if ($conn->query($sql)) {
                // Get the new appointment ID
                $appointment_id = $conn->insert_id;
                
                // Optionally notify patient
                $patient_details = $conn->query("SELECT email, name FROM users WHERE id = '$user_id'")->fetch_assoc();
                
                if ($patient_details) {
                    // You can add email notification code here
                    // Example: send_appointment_confirmation($patient_details['email'], $patient_details['name'], $formatted_date, $formatted_time, $service);
                }
                
                set_flash_message('success', 'Appointment scheduled successfully');
                header('Location: appointments.php');
                exit();
            } else {
                set_flash_message('error', 'Error scheduling appointment: ' . $conn->error);
                header('Location: appointments.php');
                exit();
            }
        } else {
            $error_message = implode("<br>", $errors);
            set_flash_message('error', $error_message);
            header('Location: appointments.php');
            exit();
        }
    } else {
        $error_message = implode("<br>", $errors);
        set_flash_message('error', $error_message);
        header('Location: appointments.php');
        exit();
    }
} else {
    set_flash_message('error', 'Invalid request method');
    header('Location: appointments.php');
    exit();
}
?> 