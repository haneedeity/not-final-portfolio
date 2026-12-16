<?php
// Make sure session is started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once '../includes/functions.php';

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

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = sanitize_input($_POST['user_id']);
    $name = sanitize_input($_POST['name']);
    $email = sanitize_input($_POST['email']);
    $phone = sanitize_input($_POST['phone']);
    $address = sanitize_input($_POST['address']);
    $role = sanitize_input($_POST['role']);
    $password = sanitize_input($_POST['password']);
    $confirm_password = sanitize_input($_POST['confirm_password']);
    
    // Get current user info
    $current_user = get_user_by_id($user_id);
    
    // Security check: prevent editing other admin accounts
    if ($current_user && $current_user['role'] == 'admin' && $user_id != $_SESSION['user_id']) {
        set_flash_message('error', 'You cannot edit other admin accounts for security reasons');
        header('Location: users.php');
        exit();
    }
    
    // Validate inputs
    $errors = [];
    
    if (empty($user_id)) {
        $errors[] = "User ID is required";
    }
    
    if (empty($name)) {
        $errors[] = "Name is required";
    }
    
    if (empty($email)) {
        $errors[] = "Email is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format";
    } else {
        // Check if email already exists for another user
        global $conn;
        $user_id_escaped = $conn->real_escape_string($user_id);
        $email_escaped = $conn->real_escape_string($email);
        $check_email = $conn->query("SELECT id FROM users WHERE email = '$email_escaped' AND id != '$user_id_escaped'");
        if ($check_email->num_rows > 0) {
            $errors[] = "Email already exists. Please use a different email.";
        }
    }
    
    if (empty($role)) {
        $errors[] = "Role is required";
    } elseif (!in_array($role, ['admin', 'staff', 'dentist', 'customer'])) {
        $errors[] = "Invalid role selected";
    }
    
    // If password is provided, validate it
    if (!empty($password)) {
        if (strlen($password) < 6) {
            $errors[] = "Password must be at least 6 characters long";
        }
        
        if ($password !== $confirm_password) {
            $errors[] = "Passwords do not match";
        }
    }
    
    if (empty($errors)) {
        // Update the user
        global $conn;
        $user_id = $conn->real_escape_string($user_id);
        $name = $conn->real_escape_string($name);
        $email = $conn->real_escape_string($email);
        $phone = $conn->real_escape_string($phone);
        $address = $conn->real_escape_string($address);
        $role = $conn->real_escape_string($role);
        
        // Prepare SQL based on whether password is being updated
        if (!empty($password)) {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $sql = "UPDATE users SET 
                    name = '$name', 
                    email = '$email', 
                    phone = '$phone', 
                    address = '$address', 
                    role = '$role', 
                    password = '$hashed_password', 
                    updated_at = NOW() 
                    WHERE id = '$user_id'";
        } else {
            $sql = "UPDATE users SET 
                    name = '$name', 
                    email = '$email', 
                    phone = '$phone', 
                    address = '$address', 
                    role = '$role', 
                    updated_at = NOW() 
                    WHERE id = '$user_id'";
        }
        
        if ($conn->query($sql)) {
            // User updated successfully
            set_flash_message('success', 'User updated successfully');
            
            // If editing current user, update session data
            if ($user_id == $_SESSION['user_id']) {
                $_SESSION['user_name'] = $name;
                $_SESSION['user_email'] = $email;
                $_SESSION['user_role'] = $role;
            }
            
            header('Location: users.php');
            exit();
        } else {
            set_flash_message('error', 'Error updating user: ' . $conn->error);
            header('Location: edit_user.php?id=' . $user_id);
            exit();
        }
    } else {
        $_SESSION['form_errors'] = $errors;
        $_SESSION['form_data'] = $_POST;
        
        $error_message = implode("<br>", $errors);
        set_flash_message('error', $error_message);
        
        header('Location: edit_user.php?id=' . $user_id);
        exit();
    }
} else {
    header('Location: users.php');
    exit();
}
?> 