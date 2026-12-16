<?php
require_once 'includes/functions.php';
// Only start session if it hasn't been started already
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = sanitize_input($_POST['email']);
    $password = sanitize_input($_POST['password']);
    
    // Validate inputs
    $errors = [];
    
    if (empty($email)) {
        $errors[] = "Email is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format";
    }
    
    if (empty($password)) {
        $errors[] = "Password is required";
    }
    
    if (empty($errors)) {
        // Query the database for the user
        global $conn;
        
        // Ensure connection is valid
        if (!$conn || $conn->connect_error) {
            // Try to reconnect
            require_once 'config/database.php';
            if (!$conn || $conn->connect_error) {
                set_flash_message('error', 'Database connection error. Please try again later.');
                header("Location: login.php");
                exit();
            }
        }
        
        $email = $conn->real_escape_string($email);
        $sql = "SELECT id, name, email, password, role FROM users WHERE email = '$email' LIMIT 1";
        $result = $conn->query($sql);
        
        if ($result && $result->num_rows > 0) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                // Login successful
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_role'] = $user['role'];
                
                set_flash_message('success', 'Welcome back, ' . $user['name'] . '!');
                
                // Redirect based on role using direct header redirect
                switch ($user['role']) {
                    case 'admin':
                        header("Location: admin/index.php");
                        exit();
                        break;
                    case 'staff':
                        header("Location: staff/index.php");
                        exit();
                        break;
                    case 'dentist':
                        header("Location: dentist/index.php");
                        exit();
                        break;
                    case 'customer':
                        header("Location: customer/index.php");
                        exit();
                        break;
                    default:
                        header("Location: index.php");
                        exit();
                        break;
                }
            } else {
                set_flash_message('error', 'Invalid email or password');
                header("Location: login.php");
                exit();
            }
        } else {
            set_flash_message('error', 'Invalid email or password');
            header("Location: login.php");
            exit();
        }
    } else {
        // Set flash message for errors
        $error_message = implode("<br>", $errors);
        set_flash_message('error', $error_message);
        header("Location: login.php");
        exit();
    }
} else {
    header("Location: login.php");
    exit();
}
?> 