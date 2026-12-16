<?php
require_once 'config/database.php';

function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

function save_contact_message($name, $email, $subject, $message) {
    global $conn;
    $name = $conn->real_escape_string($name);
    $email = $conn->real_escape_string($email);
    $subject = $conn->real_escape_string($subject);
    $message = $conn->real_escape_string($message);
    
    $sql = "INSERT INTO contact_messages (name, email, subject, message) 
            VALUES ('$name', '$email', '$subject', '$message')";
    
    return $conn->query($sql);
}

function save_message($sender_id, $receiver_id, $subject, $message, $parent_id = null) {
    global $conn;
    $sender_id = $conn->real_escape_string($sender_id);
    $receiver_id = $conn->real_escape_string($receiver_id);
    $subject = $conn->real_escape_string($subject);
    $message = $conn->real_escape_string($message);
    
    if ($parent_id !== null) {
        $parent_id = $conn->real_escape_string($parent_id);
        $sql = "INSERT INTO messages (sender_id, receiver_id, subject, message, parent_id) 
                VALUES ('$sender_id', '$receiver_id', '$subject', '$message', '$parent_id')";
    } else {
    $sql = "INSERT INTO messages (sender_id, receiver_id, subject, message) 
            VALUES ('$sender_id', '$receiver_id', '$subject', '$message')";
    }
    
    return $conn->query($sql);
}

function save_appointment($user_id, $service, $appointment_date, $appointment_time, $notes = '', $dentist_id = null) {
    global $conn;
    $user_id = $conn->real_escape_string($user_id);
    $service = $conn->real_escape_string($service);
    $appointment_date = $conn->real_escape_string($appointment_date);
    $appointment_time = $conn->real_escape_string($appointment_time);
    $notes = $conn->real_escape_string($notes);
    
    if ($dentist_id) {
        $dentist_id = $conn->real_escape_string($dentist_id);
        $sql = "INSERT INTO appointments (user_id, dentist_id, service, appointment_date, appointment_time, notes) 
                VALUES ('$user_id', '$dentist_id', '$service', '$appointment_date', '$appointment_time', '$notes')";
    } else {
        $sql = "INSERT INTO appointments (user_id, service, appointment_date, appointment_time, notes) 
                VALUES ('$user_id', '$service', '$appointment_date', '$appointment_time', '$notes')";
    }
    
    return $conn->query($sql);
}

function get_user_by_id($user_id) {
    global $conn;
    $user_id = $conn->real_escape_string($user_id);
    $sql = "SELECT * FROM users WHERE id = '$user_id'";
    $result = $conn->query($sql);
    
    if ($result && $result->num_rows > 0) {
        return $result->fetch_assoc();
    }
    
    return null;
}

function get_user_by_email($email) {
    global $conn;
    $email = $conn->real_escape_string($email);
    $sql = "SELECT * FROM users WHERE email = '$email'";
    $result = $conn->query($sql);
    
    if ($result && $result->num_rows > 0) {
        return $result->fetch_assoc();
    }
    
    return null;
}

function get_all_users($role = null) {
    global $conn;
    
    if ($role) {
        $role = $conn->real_escape_string($role);
        $sql = "SELECT * FROM users WHERE role = '$role' ORDER BY name";
    } else {
        $sql = "SELECT * FROM users ORDER BY name";
    }
    
    $result = $conn->query($sql);
    $users = [];
    
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $users[] = $row;
        }
    }
    
    return $users;
}

function is_logged_in() {
    return isset($_SESSION['user_id']);
}

function get_logged_in_user() {
    if (is_logged_in()) {
        return get_user_by_id($_SESSION['user_id']);
    }
    return null;
}

function get_current_user_role() {
    $user = get_logged_in_user();
    return $user ? $user['role'] : null;
}

function has_role($allowed_roles) {
    $current_role = get_current_user_role();
    
    if (!$current_role) {
        return false;
    }
    
    if (is_array($allowed_roles)) {
        return in_array($current_role, $allowed_roles);
    } else {
        return $current_role === $allowed_roles;
    }
}

function require_login() {
    if (!is_logged_in()) {
        set_flash_message('error', 'Please login to access this page');
        redirect('login.php');
    }
}

function require_role($allowed_roles) {
    require_login();
    
    if (!has_role($allowed_roles)) {
        set_flash_message('error', 'You do not have permission to access this page');
        
        // Redirect based on user's actual role
        $user_role = get_current_user_role();
        switch ($user_role) {
            case 'admin':
                redirect('admin/index.php');
                break;
            case 'dentist':
                redirect('dentist/index.php');
                break;
            case 'staff':
                redirect('staff/index.php');
                break;
            case 'customer':
                redirect('customer/index.php');
                break;
            default:
                redirect('index.php');
                break;
        }
    }
}

function redirect($url) {
    // If the URL doesn't start with http or /, assume it's a relative path
    if (!preg_match('/^(http|https):\/\//', $url) && !preg_match('/^\//', $url)) {
        // Determine base path from current script
        $script_path = $_SERVER['SCRIPT_NAME'];
        $base_path = dirname($script_path);
        
        // If we're in the root directory, base_path might be '\'
        if ($base_path == '\\' || $base_path == '/') {
            $base_path = '';
        }
        
        // Construct full URL
        $url = $base_path . '/' . $url;
    }
    
    // Make sure no output has been sent before redirecting
    if (!headers_sent()) {
        header("Location: $url");
        exit();
    } else {
        // If headers were already sent, use JavaScript redirection as a fallback
        echo '<script>window.location.href="' . $url . '";</script>';
        echo '<noscript><meta http-equiv="refresh" content="0;url=' . $url . '"></noscript>';
        echo 'If you are not redirected automatically, please <a href="' . $url . '">click here</a>.';
        exit();
    }
}

function set_flash_message($type, $message) {
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message
    ];
}

function get_flash_message() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

function get_services() {
    global $conn;
    $sql = "SELECT * FROM services ORDER BY name";
    $result = $conn->query($sql);
    $services = [];
    
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $services[] = $row;
        }
    }
    
    return $services;
}

function count_appointments_by_status($status) {
    global $conn;
    $status = $conn->real_escape_string($status);
    
    $sql = "SELECT COUNT(*) as count FROM appointments WHERE status = '$status' AND (is_archived = 0 OR is_archived IS NULL)";
    $result = $conn->query($sql);
    
    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        return $row['count'];
    }
    
    return 0;
}

function count_archived_appointments() {
    global $conn;
    
    $sql = "SELECT COUNT(*) as count FROM appointments WHERE is_archived = 1";
    $result = $conn->query($sql);
    
    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        return $row['count'];
    }
    
    return 0;
}

function get_appointments($user_id = null, $status = null, $include_archived = false) {
    global $conn;
    
    $where_clauses = [];
    
    if ($user_id) {
        $user_id = $conn->real_escape_string($user_id);
        $where_clauses[] = "user_id = '$user_id'";
    }
    
    if ($status) {
        $status = $conn->real_escape_string($status);
        $where_clauses[] = "status = '$status'";
    }
    
    // Exclude archived appointments by default unless specifically requested
    if (!$include_archived) {
        $where_clauses[] = "(is_archived = 0 OR is_archived IS NULL)";
    }
    
    $where_sql = empty($where_clauses) ? "" : "WHERE " . implode(" AND ", $where_clauses);
    
    $sql = "SELECT a.*, u.name as user_name, u.email as user_email, u.phone as user_phone, 
            d.name as dentist_name 
            FROM appointments a 
            LEFT JOIN users u ON a.user_id = u.id 
            LEFT JOIN users d ON a.dentist_id = d.id 
            $where_sql 
            ORDER BY a.appointment_date DESC, a.appointment_time DESC";
    
    $result = $conn->query($sql);
    $appointments = [];
    
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $appointments[] = $row;
        }
    }
    
    return $appointments;
}

function get_user_messages($user_id, $is_sent = false) {
    global $conn;
    $user_id = $conn->real_escape_string($user_id);
    
    if ($is_sent) {
        $sql = "SELECT m.*, u.name as receiver_name,
                p.id as parent_message_id, p.subject as parent_subject
                FROM messages m 
                JOIN users u ON m.receiver_id = u.id 
                LEFT JOIN messages p ON m.parent_id = p.id
                WHERE m.sender_id = '$user_id' 
                ORDER BY m.created_at DESC";
    } else {
        $sql = "SELECT m.*, u.name as sender_name,
                p.id as parent_message_id, p.subject as parent_subject
                FROM messages m 
                JOIN users u ON m.sender_id = u.id 
                LEFT JOIN messages p ON m.parent_id = p.id
                WHERE m.receiver_id = '$user_id' 
                ORDER BY m.created_at DESC";
    }
    
    $result = $conn->query($sql);
    $messages = [];
    
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $messages[] = $row;
        }
    }
    
    return $messages;
}

function get_message_thread($message_id) {
    global $conn;
    $message_id = $conn->real_escape_string($message_id);
    
    // First get the root message (if this is a reply)
    $sql = "SELECT parent_id FROM messages WHERE id = '$message_id'";
    $result = $conn->query($sql);
    $root_id = $message_id;
    
    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if ($row['parent_id']) {
            $root_id = $row['parent_id'];
        }
    }
    
    // Now get all messages in this thread
    $sql = "SELECT m.*, 
            sender.name as sender_name, sender.role as sender_role,
            receiver.name as receiver_name, receiver.role as receiver_role
            FROM messages m
            JOIN users sender ON m.sender_id = sender.id
            JOIN users receiver ON m.receiver_id = receiver.id
            WHERE m.id = '$root_id' OR m.parent_id = '$root_id'
            ORDER BY m.created_at ASC";
            
    $result = $conn->query($sql);
    $thread = [];
    
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $thread[] = $row;
        }
    }
    
    return $thread;
}

function count_unread_messages($user_id) {
    global $conn;
    $user_id = $conn->real_escape_string($user_id);
    
    $sql = "SELECT COUNT(*) as count FROM messages WHERE receiver_id = '$user_id' AND is_read = 0";
    $result = $conn->query($sql);
    
    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        return $row['count'];
    }
    
    return 0;
}

/**
 * Get all potential message recipients for a user based on their role
 * 
 * @param int $user_id The ID of the user
 * @param string $user_role The role of the user (customer, dentist, staff, admin)
 * @return array Array of potential message recipients grouped by role
 */
function get_all_messaging_recipients($user_id, $user_role = null) {
    global $conn;
    $user_id = $conn->real_escape_string($user_id);
    
    // If user_role is not provided, get it from the database
    if (!$user_role) {
        $role_sql = "SELECT role FROM users WHERE id = '$user_id'";
        $role_result = $conn->query($role_sql);
        if ($role_result && $role_result->num_rows > 0) {
            $user_role = $role_result->fetch_assoc()['role'];
        } else {
            return []; // User not found
        }
    }
    
    $recipients = [
        'staff' => [],
        'dentists' => [],
        'patients' => [],
        'admins' => []
    ];
    
    // Admins and Staff can message anyone
    if ($user_role == 'admin' || $user_role == 'staff') {
        // Get all dentists
        $dentist_sql = "SELECT id, name, email, role FROM users WHERE role = 'dentist' ORDER BY name ASC";
        $dentist_result = $conn->query($dentist_sql);
        if ($dentist_result && $dentist_result->num_rows > 0) {
            while ($row = $dentist_result->fetch_assoc()) {
                $recipients['dentists'][] = $row;
            }
        }
        
        // Get all patients
        $patient_sql = "SELECT id, name, email, role FROM users WHERE role = 'customer' ORDER BY name ASC";
        $patient_result = $conn->query($patient_sql);
        if ($patient_result && $patient_result->num_rows > 0) {
            while ($row = $patient_result->fetch_assoc()) {
                $recipients['patients'][] = $row;
            }
        }
        
        // Get all staff (excluding self)
        $staff_sql = "SELECT id, name, email, role FROM users WHERE role = 'staff' AND id != '$user_id' ORDER BY name ASC";
        $staff_result = $conn->query($staff_sql);
        if ($staff_result && $staff_result->num_rows > 0) {
            while ($row = $staff_result->fetch_assoc()) {
                $recipients['staff'][] = $row;
            }
        }
        
        // Get all admins (excluding self if admin)
        $admin_sql = "SELECT id, name, email, role FROM users WHERE role = 'admin' AND id != '$user_id' ORDER BY name ASC";
        $admin_result = $conn->query($admin_sql);
        if ($admin_result && $admin_result->num_rows > 0) {
            while ($row = $admin_result->fetch_assoc()) {
                $recipients['admins'][] = $row;
            }
        }
    }
    
    // Dentists can message their patients, staff, and admins
    else if ($user_role == 'dentist') {
        // Get patients who have appointments with this dentist
        $patient_sql = "SELECT DISTINCT u.id, u.name, u.email, u.role 
                      FROM users u
                      INNER JOIN appointments a ON u.id = a.user_id
                      WHERE a.dentist_id = '$user_id' AND u.role = 'customer'
                      ORDER BY u.name ASC";
        $patient_result = $conn->query($patient_sql);
        if ($patient_result && $patient_result->num_rows > 0) {
            while ($row = $patient_result->fetch_assoc()) {
                $recipients['patients'][] = $row;
            }
        }
        
        // Get all staff
        $staff_sql = "SELECT id, name, email, role FROM users WHERE role = 'staff' ORDER BY name ASC";
        $staff_result = $conn->query($staff_sql);
        if ($staff_result && $staff_result->num_rows > 0) {
            while ($row = $staff_result->fetch_assoc()) {
                $recipients['staff'][] = $row;
            }
        }
        
        // Get all admins
        $admin_sql = "SELECT id, name, email, role FROM users WHERE role = 'admin' ORDER BY name ASC";
        $admin_result = $conn->query($admin_sql);
        if ($admin_result && $admin_result->num_rows > 0) {
            while ($row = $admin_result->fetch_assoc()) {
                $recipients['admins'][] = $row;
            }
        }
    }
    
    // Patients/Customers can message staff, admins, and their dentists
    else if ($user_role == 'customer') {
        // Get dentists who have appointments with this patient
        $dentist_sql = "SELECT DISTINCT u.id, u.name, u.email, u.role 
                       FROM users u
                       INNER JOIN appointments a ON u.id = a.dentist_id
                       WHERE a.user_id = '$user_id' AND u.role = 'dentist'
                       ORDER BY u.name ASC";
        $dentist_result = $conn->query($dentist_sql);
        if ($dentist_result && $dentist_result->num_rows > 0) {
            while ($row = $dentist_result->fetch_assoc()) {
                $recipients['dentists'][] = $row;
            }
        }
        
        // Get all staff
        $staff_sql = "SELECT id, name, email, role FROM users WHERE role = 'staff' ORDER BY name ASC";
        $staff_result = $conn->query($staff_sql);
        if ($staff_result && $staff_result->num_rows > 0) {
            while ($row = $staff_result->fetch_assoc()) {
                $recipients['staff'][] = $row;
            }
        }
        
        // Get all admins
        $admin_sql = "SELECT id, name, email, role FROM users WHERE role = 'admin' ORDER BY name ASC";
        $admin_result = $conn->query($admin_sql);
        if ($admin_result && $admin_result->num_rows > 0) {
            while ($row = $admin_result->fetch_assoc()) {
                $recipients['admins'][] = $row;
            }
        }
    }
    
    return $recipients;
}

function format_date($date) {
    return date('F j, Y', strtotime($date));
}

function format_time($time) {
    return date('g:i A', strtotime($time));
}

function time_elapsed_string($datetime, $full = false) {
    $now = new DateTime;
    $ago = new DateTime($datetime);
    $diff = $now->diff($ago);

    $diff->w = floor($diff->d / 7);
    $diff->d -= $diff->w * 7;

    $string = array(
        'y' => 'year',
        'm' => 'month',
        'w' => 'week',
        'd' => 'day',
        'h' => 'hour',
        'i' => 'minute',
        's' => 'second',
    );
    
    foreach ($string as $k => &$v) {
        if ($diff->$k) {
            $v = $diff->$k . ' ' . $v . ($diff->$k > 1 ? 's' : '');
        } else {
            unset($string[$k]);
        }
    }

    if (!$full) $string = array_slice($string, 0, 1);
    return $string ? implode(', ', $string) . ' ago' : 'just now';
}
?> 