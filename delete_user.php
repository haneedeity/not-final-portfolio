<?php
// Make sure session is started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once '../includes/functions.php';

// Enable error reporting for debugging
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Check if user is logged in
if (!is_logged_in()) {
    set_flash_message('error', 'Please login to access this page');
    header('Location: ../login.php');
    exit();
}

// Check if user has the right role
$user_role = get_current_user_role();
if ($user_role !== 'admin') {
    set_flash_message('error', 'You do not have permission to access this page');
    
    // Redirect based on actual role
    switch ($user_role) {
        case 'staff':
            header('Location: ../staff/index.php');
            exit();
            break;
        case 'dentist':
            header('Location: ../dentist/index.php');
            exit();
            break;
        case 'customer':
            header('Location: ../customer/index.php');
            exit();
            break;
        default:
            header('Location: ../index.php');
            exit();
            break;
    }
}

if (isset($_GET['id'])) {
    $user_id = sanitize_input($_GET['id']);
    
    // Validate input
    if (empty($user_id) || !is_numeric($user_id)) {
        set_flash_message('error', 'Invalid user ID');
        header('Location: users.php');
        exit();
    }
    
    // Convert to integer for safety
    $user_id = intval($user_id);
    
    // Check if trying to delete self
    if ($user_id == $_SESSION['user_id']) {
        set_flash_message('error', 'You cannot delete your own account');
        header('Location: users.php');
        exit();
    }
    
    // Check if trying to delete an admin account
    $user = get_user_by_id($user_id);
    if (!$user) {
        set_flash_message('error', 'User not found');
        header('Location: users.php');
        exit();
    }
    
    if ($user['role'] == 'admin') {
        set_flash_message('error', 'Admin accounts cannot be deleted for security reasons');
        header('Location: users.php');
        exit();
    }
    
    // Delete the user
    global $conn;
    $user_id = $conn->real_escape_string($user_id);
    
    // Start transaction
    $conn->begin_transaction();
    
    try {
        // Log the deletion attempt
        error_log("Attempting to delete user ID: $user_id - Name: {$user['name']} - Role: {$user['role']}");
        
        // Get a list of all tables in the database
        $tables_sql = "SHOW TABLES";
        $tables_result = $conn->query($tables_sql);
        
        if ($tables_result) {
            $tables = array();
            while ($table_row = $tables_result->fetch_row()) {
                $tables[] = $table_row[0];
            }
            
            // First check for known tables and relationships
            
            // Special handling for known tables with relations
            $known_tables = [
                'appointments' => ['user_id', 'dentist_id', 'created_by', 'updated_by'],
                'messages' => ['sender_id', 'receiver_id'],
                'medical_records' => ['patient_id', 'dentist_id']
            ];
            
            foreach ($known_tables as $table => $columns) {
                if (in_array($table, $tables)) {
                    foreach ($columns as $column) {
                        // Check if this column exists in this table
                        $check_column_sql = "SHOW COLUMNS FROM `$table` LIKE '$column'";
                        $column_exists = $conn->query($check_column_sql)->num_rows > 0;
                        
                        if ($column_exists) {
                            $sql = "DELETE FROM `$table` WHERE `$column` = '$user_id'";
                            if (!$conn->query($sql)) {
                                error_log("Warning deleting from $table where $column = $user_id: " . $conn->error);
                            } else {
                                $affected = $conn->affected_rows;
                                if ($affected > 0) {
                                    error_log("Deleted $affected records from $table where $column = $user_id");
                                }
                            }
                        }
                    }
                }
            }
            
            // Now check other tables that might reference users
            foreach ($tables as $table) {
                // Skip tables we've already handled
                if ($table == 'users' || isset($known_tables[$table])) continue;
                
                // First check if this table has foreign keys to users
                $check_fk_sql = "
                    SELECT TABLE_NAME, COLUMN_NAME, CONSTRAINT_NAME, REFERENCED_TABLE_NAME, REFERENCED_COLUMN_NAME
                    FROM information_schema.KEY_COLUMN_USAGE
                    WHERE REFERENCED_TABLE_SCHEMA = DATABASE()
                    AND REFERENCED_TABLE_NAME = 'users'
                    AND TABLE_NAME = '$table'
                ";
                
                $fk_result = $conn->query($check_fk_sql);
                
                if ($fk_result && $fk_result->num_rows > 0) {
                    // We found explicit foreign keys to the users table
                    while ($fk = $fk_result->fetch_assoc()) {
                        $col = $fk['COLUMN_NAME'];
                        $sql = "DELETE FROM `$table` WHERE `$col` = '$user_id'";
                        
                        if (!$conn->query($sql)) {
                            error_log("Warning deleting from $table where $col = $user_id: " . $conn->error);
                        } else {
                            $affected = $conn->affected_rows;
                            if ($affected > 0) {
                                error_log("Deleted $affected records from $table where $col = $user_id (foreign key relationship)");
                            }
                        }
                    }
                } else {
                    // Check columns based on naming patterns for implicit relationships
                    $columns_sql = "SHOW COLUMNS FROM `$table`";
                    $columns_result = $conn->query($columns_sql);
                    
                    if ($columns_result) {
                        $user_id_columns = array();
                        $table_columns = array();
                        
                        // First collect all column names in this table
                        while ($column = $columns_result->fetch_assoc()) {
                            $table_columns[] = $column['Field'];
                            
                            // Look for columns that might reference user_id based on naming conventions
                            if (strpos($column['Field'], 'user_id') !== false || 
                                strpos($column['Field'], 'patient_id') !== false || 
                                strpos($column['Field'], 'dentist_id') !== false || 
                                strpos($column['Field'], 'staff_id') !== false || 
                                strpos($column['Field'], 'created_by') !== false || 
                                strpos($column['Field'], 'updated_by') !== false) {
                                
                                $user_id_columns[] = $column['Field'];
                            }
                        }
                        
                        // Attempt to delete records with potentially related columns
                        foreach ($user_id_columns as $column) {
                            // Only proceed if the column actually exists in this table
                            if (in_array($column, $table_columns)) {
                                $del_sql = "DELETE FROM `$table` WHERE `$column` = '$user_id'";
                                
                                if (!$conn->query($del_sql)) {
                                    error_log("Warning when deleting from $table where $column = $user_id: " . $conn->error);
                                } else {
                                    $affected = $conn->affected_rows;
                                    if ($affected > 0) {
                                        error_log("Deleted $affected records from $table where $column = $user_id");
                                    }
                                }
                            }
                        }
                    }
                }
            }
        }
        
        // Finally delete the user
        $sql = "DELETE FROM users WHERE id = '$user_id'";
        if (!$conn->query($sql)) {
            throw new Exception("Failed to delete user: " . $conn->error);
        }
        error_log("Successfully deleted user $user_id");
        
        // Commit transaction
        $conn->commit();
        
        // User deleted successfully
        set_flash_message('success', 'User deleted successfully');
    } catch (Exception $e) {
        // Rollback transaction on error
        $conn->rollback();
        error_log("Error deleting user $user_id: " . $e->getMessage());
        set_flash_message('error', 'Error deleting user: ' . $e->getMessage());
    }
} else {
    set_flash_message('error', 'Invalid request');
}

header('Location: users.php');
exit();
?> 