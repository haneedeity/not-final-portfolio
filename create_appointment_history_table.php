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

// Create the appointment_history table
global $conn;

$sql = "CREATE TABLE IF NOT EXISTS `appointment_history` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `appointment_id` int(11) NOT NULL,
    `action` varchar(50) NOT NULL,
    `performed_by` int(11) NOT NULL,
    `details` text DEFAULT NULL,
    `created_at` datetime NOT NULL,
    PRIMARY KEY (`id`),
    KEY `appointment_id` (`appointment_id`),
    KEY `performed_by` (`performed_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

if ($conn->query($sql)) {
    set_flash_message('success', 'Appointment history table created successfully');
} else {
    set_flash_message('error', 'Error creating appointment history table: ' . $conn->error);
}

// Fix the approve_appointment.php, decline_appointment.php, and mark_completed.php files
// by adding conditional checks before inserting into appointment_history

// For approve_appointment.php
fix_appointment_file('approve_appointment.php');

// For decline_appointment.php
fix_appointment_file('decline_appointment.php');

// For mark_completed.php
fix_appointment_file('mark_completed.php');

function fix_appointment_file($filename) {
    $file_path = __DIR__ . '/' . $filename;
    
    if (file_exists($file_path)) {
        $content = file_get_contents($file_path);
        
        // Check if the content already contains the fix
        if (strpos($content, 'if ($conn->query("SHOW TABLES LIKE \'appointment_history\'")') === false) {
            
            // Find the position to add the check
            $pattern = '/\/\/ Add.+?history_sql.+?INSERT INTO appointment_history/s';
            
            if (preg_match($pattern, $content, $matches, PREG_OFFSET_CAPTURE)) {
                $pos = $matches[0][1];
                
                // Get the content before and after the match
                $before = substr($content, 0, $pos);
                $after = substr($content, $pos);
                
                // Add the check before inserting into appointment_history
                $insert = "// First check if appointment_history table exists
        if (\$conn->query(\"SHOW TABLES LIKE 'appointment_history'\")->num_rows > 0) {
            // Add";
                
                // Replace the original "// Add" with our conditional check
                $after = preg_replace('/\/\/ Add/', $insert, $after, 1);
                
                // Add closing bracket after the query
                $after = preg_replace('/\$conn->query\(\$history_sql\);/', '$conn->query($history_sql);
        }', $after, 1);
                
                // Combine and save the file
                $new_content = $before . $after;
                file_put_contents($file_path, $new_content);
                
                echo "<p>Fixed file: $filename</p>";
            }
        } else {
            echo "<p>File already fixed: $filename</p>";
        }
    } else {
        echo "<p>File not found: $filename</p>";
    }
}

// Redirect back to appointments page
header('Location: appointments.php');
exit();
?> 