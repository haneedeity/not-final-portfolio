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

// Check if the appointment ID is provided
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    set_flash_message('error', 'Invalid appointment ID');
    header('Location: appointments.php');
    exit();
}

$appointment_id = intval($_GET['id']);
$is_permanent = isset($_GET['permanent']) && $_GET['permanent'] === 'true';

// Get the appointment details
global $conn;
$sql = "SELECT * FROM appointments WHERE id = $appointment_id";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    set_flash_message('error', 'Appointment not found');
    header('Location: appointments.php');
    exit();
}

$appointment = $result->fetch_assoc();

// If it's a permanent delete, proceed with actual delete from database
if ($is_permanent) {
    $delete_sql = "DELETE FROM appointments WHERE id = $appointment_id";
    if ($conn->query($delete_sql)) {
        set_flash_message('success', 'Appointment has been permanently deleted');
        header('Location: archived_appointments.php');
        exit();
    } else {
        set_flash_message('error', 'Error deleting appointment: ' . $conn->error);
        header('Location: archived_appointments.php');
        exit();
    }
} else {
    // For normal delete, just archive the appointment
    $update_sql = "UPDATE appointments SET is_archived = 1, updated_at = NOW() WHERE id = $appointment_id";
    
    if ($conn->query($update_sql)) {
        // Try to create a record in the appointment history table if it exists
        // First check if table exists
        $table_exists_sql = "SHOW TABLES LIKE 'appointment_history'";
        $table_result = $conn->query($table_exists_sql);
        
        if ($table_result && $table_result->num_rows > 0) {
            // Table exists, check for required columns
            $columns_sql = "SHOW COLUMNS FROM appointment_history";
            $columns_result = $conn->query($columns_sql);
            $columns = [];
            
            if ($columns_result && $columns_result->num_rows > 0) {
                while ($column = $columns_result->fetch_assoc()) {
                    $columns[] = $column['Field'];
                }
                
                // Create SQL based on available columns
                $fields = [];
                $values = [];
                
                if (in_array('appointment_id', $columns)) {
                    $fields[] = 'appointment_id';
                    $values[] = $appointment_id;
                }
                
                if (in_array('action', $columns)) {
                    $fields[] = 'action';
                    $values[] = "'archived'";
                }
                
                if (in_array('action_by', $columns)) {
                    $fields[] = 'action_by';
                    $values[] = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 'NULL';
                }
                
                if (in_array('user_id', $columns)) {
                    $fields[] = 'user_id';
                    $values[] = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 'NULL';
                }
                
                if (in_array('notes', $columns)) {
                    $fields[] = 'notes';
                    $values[] = "'Appointment archived by staff'";
                }
                
                if (in_array('created_at', $columns)) {
                    $fields[] = 'created_at';
                    $values[] = 'NOW()';
                }
                
                if (!empty($fields) && !empty($values)) {
                    $history_sql = "INSERT INTO appointment_history (" . implode(", ", $fields) . ") VALUES (" . implode(", ", $values) . ")";
                    // Try to execute but don't fail if it doesn't work
                    try {
                        $conn->query($history_sql);
                    } catch (Exception $e) {
                        // Just log the error but don't stop execution
                        error_log("Error creating history record: " . $e->getMessage());
                    }
                }
            }
        }
        
        set_flash_message('success', 'Appointment has been archived successfully');
    } else {
        set_flash_message('error', 'Error archiving appointment: ' . $conn->error);
    }
    
    // Redirect back to appointments page
    header('Location: appointments.php');
    exit();
}
?> 