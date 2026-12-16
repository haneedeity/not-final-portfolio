<?php
require_once 'includes/functions.php';
// Only start session if it hasn't been started already
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = sanitize_input($_POST['name']);
    $email = sanitize_input($_POST['email']);
    $phone = sanitize_input($_POST['phone']);
    $address = isset($_POST['address']) ? sanitize_input($_POST['address']) : '';
    $password = sanitize_input($_POST['password']);
    $confirm_password = sanitize_input($_POST['confirm_password']);
    
    // Set default role to 'customer'
    $role = 'customer';
    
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
        $email_check = $conn->real_escape_string($email);
        $check_email = $conn->query("SELECT id FROM users WHERE email = '$email_check'");
        if ($check_email && $check_email->num_rows > 0) {
            $errors[] = "Email already exists. Please use a different email or login.";
        }
    }
    
    if (empty($phone)) {
        $errors[] = "Phone number is required";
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
        // Register the user
        global $conn;
        
        // Ensure connection is valid
        if (!$conn || $conn->connect_error) {
            // Try to reconnect
            require_once 'config/database.php';
            if (!$conn || $conn->connect_error) {
                $errors[] = "Database connection error. Please try again later.";
                $_SESSION['form_errors'] = $errors;
                $_SESSION['form_data'] = $_POST;
                set_flash_message('error', 'Database connection error. Please try again later.');
                header("Location: register.php");
                exit();
            }
        }
        
        $name = $conn->real_escape_string($name);
        $email = $conn->real_escape_string($email);
        $phone = $conn->real_escape_string($phone);
        $address = $conn->real_escape_string($address);
        $role = $conn->real_escape_string($role);
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        // Make sure all fields are properly included
        $sql = "INSERT INTO users (name, email, password, phone, address, role) 
                VALUES ('$name', '$email', '$hashed_password', '$phone', '$address', '$role')";
        
        if ($conn->query($sql)) {
            // Registration successful
            set_flash_message('success', 'Registration successful! You can now login.');
            
            // Use direct header redirection to ensure it works
            header("Location: login.php");
            exit();
        } else {
            // Log the actual MySQL error for debugging
            error_log("MySQL registration error: " . $conn->error);
            set_flash_message('error', 'Registration failed: ' . $conn->error);
            
            // Use direct header redirection to ensure it works
            header("Location: register.php");
            exit();
        }
    } else {
        $_SESSION['form_errors'] = $errors;
        $_SESSION['form_data'] = $_POST;
        
        $error_message = implode("<br>", $errors);
        set_flash_message('error', $error_message);
        
        // Use direct header redirection to ensure it works
        header("Location: register.php");
        exit();
    }
} else {
    // Use direct header redirection to ensure it works
    header("Location: register.php");
    exit();
}
?>