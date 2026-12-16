<?php
session_start();
require_once 'includes/functions.php';

// Check if user is logged in and is admin or staff
if (!is_logged_in()) {
    set_flash_message('error', 'Please login to access this page');
    header('Location: login.php');
    exit();
}

$user_role = get_current_user_role();
if (!in_array($user_role, ['admin', 'staff'])) {
    set_flash_message('error', 'You do not have permission to access this page');
    header('Location: index.php');
    exit();
}

// Connect to the database
global $conn;

// Check if the is_archived column already exists
$column_exists = false;
$check_sql = "SHOW COLUMNS FROM appointments LIKE 'is_archived'";
$result = $conn->query($check_sql);
if ($result && $result->num_rows > 0) {
    $column_exists = true;
}

// Add the column if it doesn't exist
if (!$column_exists) {
    $alter_sql = "ALTER TABLE appointments ADD is_archived TINYINT(1) NOT NULL DEFAULT 0";
    if ($conn->query($alter_sql)) {
        echo "Successfully added is_archived column to appointments table.<br>";
        echo "Redirect will happen in 5 seconds...";
        echo "<script>
            setTimeout(function() {
                window.location.href = '{$user_role}/appointments.php';
            }, 5000);
        </script>";
    } else {
        echo "Error adding column: " . $conn->error;
        echo "<br>Please contact the system administrator.";
    }
} else {
    echo "Column is_archived already exists in appointments table.<br>";
    echo "Redirect will happen in 5 seconds...";
    echo "<script>
        setTimeout(function() {
            window.location.href = '{$user_role}/appointments.php';
        }, 5000);
    </script>";
}
?> 