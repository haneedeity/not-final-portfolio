<?php
/**
 * Dentist-specific functions for the dental clinic management system
 */

// Make sure we have access to the database connection
require_once 'functions.php';

/**
 * Get appointments for a specific dentist
 * 
 * @param int $dentist_id The ID of the dentist
 * @param string $date_filter Optional date filter (today, week, month, all)
 * @param string $status_filter Optional status filter (pending, confirmed, completed, cancelled)
 * @return array|false Returns array of appointments or false on failure
 */
function get_dentist_appointments($dentist_id, $date_filter = 'all', $status_filter = 'all') {
    global $conn;
    
    $where_clauses = ["a.dentist_id = $dentist_id"];
    
    // Add date filter
    if ($date_filter == 'today') {
        $where_clauses[] = "a.appointment_date = CURDATE()";
    } elseif ($date_filter == 'week') {
        $where_clauses[] = "a.appointment_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY)";
    } elseif ($date_filter == 'month') {
        $where_clauses[] = "a.appointment_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 30 DAY)";
    }
    
    // Add status filter
    if ($status_filter != 'all') {
        $status_filter = $conn->real_escape_string($status_filter);
        $where_clauses[] = "a.status = '$status_filter'";
    }
    
    // Only include active (non-archived) appointments
    $where_clauses[] = "(a.is_archived = 0 OR a.is_archived IS NULL)";
    
    $where_sql = "WHERE " . implode(" AND ", $where_clauses);
    
    // Get appointments with user details
    $sql = "SELECT a.*, u.name as patient_name, u.email as patient_email, u.phone as patient_phone 
            FROM appointments a 
            LEFT JOIN users u ON a.user_id = u.id 
            $where_sql 
            ORDER BY a.appointment_date ASC, a.appointment_time ASC";
    
    $result = $conn->query($sql);
    
    if ($result && $result->num_rows > 0) {
        $appointments = [];
        while ($row = $result->fetch_assoc()) {
            $appointments[] = $row;
        }
        return $appointments;
    }
    
    return [];
}

/**
 * Count appointments for a dentist with specific filters
 * 
 * @param int $dentist_id The ID of the dentist
 * @param string $date_filter Optional date filter (today, week, month)
 * @param string $status_filter Optional status filter (pending, confirmed, completed, cancelled)
 * @return int Number of appointments matching the criteria
 */
function count_dentist_appointments($dentist_id, $date_filter = 'all', $status_filter = 'all') {
    global $conn;
    
    $where_clauses = ["dentist_id = $dentist_id"];
    
    // Add date filter
    if ($date_filter == 'today') {
        $where_clauses[] = "appointment_date = CURDATE()";
    } elseif ($date_filter == 'week') {
        $where_clauses[] = "appointment_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY)";
    } elseif ($date_filter == 'month') {
        $where_clauses[] = "appointment_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 30 DAY)";
    }
    
    // Add status filter
    if ($status_filter != 'all') {
        $status_filter = $conn->real_escape_string($status_filter);
        $where_clauses[] = "status = '$status_filter'";
    }
    
    // Only include active (non-archived) appointments
    $where_clauses[] = "(is_archived = 0 OR is_archived IS NULL)";
    
    $where_sql = "WHERE " . implode(" AND ", $where_clauses);
    
    $sql = "SELECT COUNT(*) as count FROM appointments $where_sql";
    $result = $conn->query($sql);
    
    if ($result) {
        return $result->fetch_assoc()['count'];
    }
    
    return 0;
}

/**
 * Get total unique patients for a dentist
 * 
 * @param int $dentist_id The ID of the dentist
 * @return int Number of unique patients
 */
function count_dentist_patients($dentist_id) {
    global $conn;
    
    $sql = "SELECT COUNT(DISTINCT user_id) as count FROM appointments 
            WHERE dentist_id = $dentist_id 
            AND (is_archived = 0 OR is_archived IS NULL)";
    
    $result = $conn->query($sql);
    
    if ($result) {
        return $result->fetch_assoc()['count'];
    }
    
    return 0;
}

/**
 * Get patient information for a dentist
 * 
 * @param int $dentist_id The ID of the dentist
 * @param int $patient_id Optional patient ID to filter by specific patient
 * @return array|false Returns array of patients or false on failure
 */
function get_dentist_patients($dentist_id, $patient_id = null) {
    global $conn;
    
    $where_clauses = [];
    
    // Filter by dentist
    $where_clauses[] = "a.dentist_id = $dentist_id";
    
    // Filter by specific patient if requested
    if ($patient_id) {
        $patient_id = $conn->real_escape_string($patient_id);
        $where_clauses[] = "u.id = $patient_id";
    }
    
    $where_sql = "WHERE " . implode(" AND ", $where_clauses);
    
    // Get unique patients with their latest appointment
    $sql = "SELECT DISTINCT u.id, u.name, u.email, u.phone, u.address, 
            (SELECT MAX(appointment_date) FROM appointments 
             WHERE user_id = u.id AND dentist_id = $dentist_id) as last_visit
            FROM users u
            INNER JOIN appointments a ON u.id = a.user_id
            $where_sql
            ORDER BY u.name ASC";
    
    $result = $conn->query($sql);
    
    if ($result && $result->num_rows > 0) {
        $patients = [];
        while ($row = $result->fetch_assoc()) {
            $patients[] = $row;
        }
        return $patients;
    }
    
    return [];
}

/**
 * Get medical records for patients of a dentist
 * 
 * @param int $dentist_id The ID of the dentist
 * @param int $patient_id Optional patient ID to filter records
 * @return array|false Returns array of medical records or false on failure
 */
function get_dentist_medical_records($dentist_id, $patient_id = null) {
    global $conn;
    
    $where_clauses = ["mr.dentist_id = $dentist_id"];
    
    // Filter by specific patient if requested
    if ($patient_id) {
        $patient_id = $conn->real_escape_string($patient_id);
        $where_clauses[] = "mr.patient_id = $patient_id";
    }
    
    $where_sql = "WHERE " . implode(" AND ", $where_clauses);
    
    // Get medical records with user details
    $sql = "SELECT mr.*, u.name as patient_name, u.email as patient_email, u.phone as patient_phone 
            FROM medical_records mr 
            LEFT JOIN users u ON mr.patient_id = u.id 
            $where_sql 
            ORDER BY mr.created_at DESC";
    
    $result = $conn->query($sql);
    
    if ($result && $result->num_rows > 0) {
        $records = [];
        while ($row = $result->fetch_assoc()) {
            $records[] = $row;
        }
        return $records;
    }
    
    return [];
}

/**
 * Create a new medical record for a patient
 * 
 * @param array $data Medical record data
 * @return bool|int Returns the new record ID on success, false on failure
 */
function add_medical_record($data) {
    global $conn;
    
    // Required fields
    $required = ['patient_id', 'dentist_id', 'diagnosis', 'treatment'];
    foreach ($required as $field) {
        if (!isset($data[$field]) || empty($data[$field])) {
            return false;
        }
        // Sanitize inputs
        $data[$field] = $conn->real_escape_string($data[$field]);
    }
    
    // Optional fields with defaults
    $data['notes'] = isset($data['notes']) ? $conn->real_escape_string($data['notes']) : '';
    $data['appointment_id'] = isset($data['appointment_id']) ? intval($data['appointment_id']) : 'NULL';
    
    // Insert the medical record
    $sql = "INSERT INTO medical_records (
                patient_id, dentist_id, appointment_id, diagnosis, treatment, 
                notes, created_at
            ) VALUES (
                {$data['patient_id']}, {$data['dentist_id']}, {$data['appointment_id']}, 
                '{$data['diagnosis']}', '{$data['treatment']}', '{$data['notes']}', 
                NOW()
            )";
    
    if ($conn->query($sql)) {
        return $conn->insert_id;
    }
    
    return false;
}

/**
 * Get messages for a dentist
 * 
 * @param int $dentist_id The ID of the dentist
 * @param bool $unread_only Whether to get only unread messages
 * @param int $limit How many messages to retrieve
 * @return array|false Returns array of messages or false on failure
 */
function get_dentist_messages($dentist_id, $unread_only = false, $limit = 10) {
    global $conn;
    
    $where_clauses = ["m.receiver_id = $dentist_id"];
    
    if ($unread_only) {
        $where_clauses[] = "m.is_read = 0";
    }
    
    $where_sql = "WHERE " . implode(" AND ", $where_clauses);
    $limit_sql = $limit > 0 ? "LIMIT $limit" : "";
    
    // Get messages with sender details
    $sql = "SELECT m.*, u.name as sender_name, u.email as sender_email 
            FROM messages m 
            LEFT JOIN users u ON m.sender_id = u.id 
            $where_sql 
            ORDER BY m.created_at DESC 
            $limit_sql";
    
    $result = $conn->query($sql);
    
    if ($result && $result->num_rows > 0) {
        $messages = [];
        while ($row = $result->fetch_assoc()) {
            $messages[] = $row;
        }
        return $messages;
    }
    
    return [];
}

/**
 * Get dentist's schedule
 * 
 * @param int $dentist_id The ID of the dentist
 * @param string $date_filter Optional date filter (today, week, month)
 * @return array Returns array of scheduled appointments
 */
function get_dentist_schedule($dentist_id, $date_filter = 'week') {
    global $conn;
    
    $where_clauses = ["a.dentist_id = $dentist_id"];
    
    // Add date filter
    if ($date_filter == 'today') {
        $where_clauses[] = "a.appointment_date = CURDATE()";
    } elseif ($date_filter == 'week') {
        $where_clauses[] = "a.appointment_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY)";
    } elseif ($date_filter == 'month') {
        $where_clauses[] = "a.appointment_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 30 DAY)";
    }
    
    // Only include active (non-archived) appointments and those not cancelled
    $where_clauses[] = "(a.is_archived = 0 OR a.is_archived IS NULL)";
    $where_clauses[] = "a.status != 'cancelled'";
    
    $where_sql = "WHERE " . implode(" AND ", $where_clauses);
    
    // Get appointments with user details
    $sql = "SELECT a.id, a.appointment_date, a.appointment_time, a.service, 
                  a.status, u.name as patient_name, u.id as patient_id 
            FROM appointments a 
            LEFT JOIN users u ON a.user_id = u.id 
            $where_sql 
            ORDER BY a.appointment_date ASC, a.appointment_time ASC";
    
    $result = $conn->query($sql);
    
    if ($result && $result->num_rows > 0) {
        $schedule = [];
        while ($row = $result->fetch_assoc()) {
            $schedule[] = $row;
        }
        return $schedule;
    }
    
    return [];
}

/**
 * Get a list of patients by search term
 * 
 * @param int $dentist_id The ID of the dentist
 * @param string $search_term The search term to look for
 * @return array Returns array of matching patients
 */
function search_dentist_patients($dentist_id, $search_term) {
    global $conn;
    
    // Sanitize the search term
    $search_term = $conn->real_escape_string($search_term);
    
    // Get patients who have had appointments with this dentist
    $sql = "SELECT DISTINCT u.id, u.name, u.email, u.phone, 
                  (SELECT MAX(appointment_date) FROM appointments 
                   WHERE user_id = u.id AND dentist_id = $dentist_id) as last_visit
            FROM users u
            INNER JOIN appointments a ON u.id = a.user_id
            WHERE a.dentist_id = $dentist_id
            AND (u.name LIKE '%$search_term%' OR u.email LIKE '%$search_term%' 
                 OR u.phone LIKE '%$search_term%')
            ORDER BY u.name ASC
            LIMIT 20";
    
    $result = $conn->query($sql);
    
    if ($result && $result->num_rows > 0) {
        $patients = [];
        while ($row = $result->fetch_assoc()) {
            $patients[] = $row;
        }
        return $patients;
    }
    
    return [];
}

/**
 * Mark an appointment as completed
 * 
 * @param int $appointment_id The ID of the appointment
 * @param int $dentist_id The ID of the dentist (for validation)
 * @return bool Returns true on success, false on failure
 */
function complete_appointment($appointment_id, $dentist_id) {
    global $conn;
    
    // Sanitize and validate inputs
    $appointment_id = intval($appointment_id);
    $dentist_id = intval($dentist_id);
    
    // Check if the appointment belongs to this dentist
    $check_sql = "SELECT * FROM appointments 
                  WHERE id = $appointment_id AND dentist_id = $dentist_id";
    $check_result = $conn->query($check_sql);
    
    if ($check_result && $check_result->num_rows > 0) {
        // Update the appointment status
        $update_sql = "UPDATE appointments 
                       SET status = 'completed', updated_at = NOW() 
                       WHERE id = $appointment_id";
        
        return $conn->query($update_sql) ? true : false;
    }
    
    return false;
}
?> 