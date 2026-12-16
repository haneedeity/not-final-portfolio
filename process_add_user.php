<?php
require_once '../includes/functions.php';

// Check if user is logged in and is admin
require_role('admin');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = sanitize_input($_POST['name']);
    $email = sanitize_input($_POST['email']);
    $phone = sanitize_input($_POST['phone']);
    $address = sanitize_input($_POST['address']);
    $role = sanitize_input($_POST['role']);
    $password = sanitize_input($_POST['password']);
    $confirm_password = sanitize_input($_POST['confirm_password']);
    
    // Validate inputs
    $errors = [];
    
    if (empty($name)) {
        $errors[] = "Name is required";
    }
    
    if (empty($email)) {
        $errors[] = "Email is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format";
    } else {
        // Check if email already exists
        global $conn;
        $check_email = $conn->query("SELECT id FROM users WHERE email = '$email'");
        if ($check_email->num_rows > 0) {
            $errors[] = "Email already exists. Please use a different email.";
        }
    }
    
    if (empty($role)) {
        $errors[] = "Role is required";
    } elseif (!in_array($role, ['admin', 'staff', 'dentist', 'customer'])) {
        $errors[] = "Invalid role selected";
    }
    
    if (empty($password)) {
        $errors[] = "Password is required";
    } elseif (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters long";
    }
    
    if ($password !== $confirm_password) {
        $errors[] = "Passwords do not match";
    }
    
    if (empty($errors)) {
        // Add the user
        global $conn;
        $name = $conn->real_escape_string($name);
        $email = $conn->real_escape_string($email);
        $phone = $conn->real_escape_string($phone);
        $address = $conn->real_escape_string($address);
        $role = $conn->real_escape_string($role);
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        $sql = "INSERT INTO users (name, email, password, phone, address, role) 
                VALUES ('$name', '$email', '$hashed_password', '$phone', '$address', '$role')";
        
        if ($conn->query($sql)) {
            // User added successfully
            set_flash_message('success', 'User added successfully');
            redirect('users.php');
        } else {
            set_flash_message('error', 'Error adding user: ' . $conn->error);
            redirect('add_user.php');
        }
    } else {
        $_SESSION['form_errors'] = $errors;
        $_SESSION['form_data'] = $_POST;
        
        $error_message = implode("<br>", $errors);
        set_flash_message('error', $error_message);
        
        redirect('add_user.php');
    }
} else {
    redirect('add_user.php');
}
?> 