<?php
/**
 * Staff Functions
 * 
 * This file contains functions specific to staff operations
 */

// Get staff profile
function get_staff_profile($staff_id) {
    global $conn;
    
    $sql = "SELECT * FROM users WHERE id = $staff_id AND role = 'staff'";
    $result = $conn->query($sql);
    
    if ($result && $result->num_rows > 0) {
        return $result->fetch_assoc();
    }
    
    return null;
}

// Get all patients for staff
function get_staff_patients($limit = null) {
    global $conn;
    
    $sql = "SELECT u.*, 
            (SELECT MAX(a.appointment_date) FROM appointments a WHERE a.user_id = u.id) as last_visit
            FROM users u 
            WHERE u.role = 'customer' 
            ORDER BY u.name";
    
    if ($limit) {
        $sql .= " LIMIT $limit";
    }
    
    $result = $conn->query($sql);
    $patients = [];
    
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $patients[] = $row;
        }
    }
    
    return $patients;
}

// Get appointments
function get_staff_appointments($filters = []) {
    global $conn;
    
    $sql = "SELECT a.*, 
            u.name as patient_name, u.email as patient_email, u.phone as patient_phone,
            d.name as dentist_name 
            FROM appointments a 
            LEFT JOIN users u ON a.user_id = u.id 
            LEFT JOIN users d ON a.dentist_id = d.id 
            WHERE 1=1";
    
    // Apply filters
    if (!empty($filters['status'])) {
        $sql .= " AND a.status = '" . $filters['status'] . "'";
    }
    
    if (!empty($filters['date'])) {
        $sql .= " AND a.appointment_date = '" . $filters['date'] . "'";
    }
    
    if (!empty($filters['date_from']) && !empty($filters['date_to'])) {
        $sql .= " AND a.appointment_date BETWEEN '" . $filters['date_from'] . "' AND '" . $filters['date_to'] . "'";
    } elseif (!empty($filters['date_from'])) {
        $sql .= " AND a.appointment_date >= '" . $filters['date_from'] . "'";
    } elseif (!empty($filters['date_to'])) {
        $sql .= " AND a.appointment_date <= '" . $filters['date_to'] . "'";
    }
    
    if (!empty($filters['dentist_id'])) {
        $sql .= " AND a.dentist_id = " . intval($filters['dentist_id']);
    }
    
    if (!empty($filters['patient_id'])) {
        $sql .= " AND a.user_id = " . intval($filters['patient_id']);
    }
    
    if (!empty($filters['search'])) {
        $search = $conn->real_escape_string($filters['search']);
        $sql .= " AND (u.name LIKE '%$search%' OR u.email LIKE '%$search%' OR a.service LIKE '%$search%' OR d.name LIKE '%$search%')";
    }
    
    // Order
    $sql .= " ORDER BY a.appointment_date DESC, a.appointment_time DESC";
    
    // Limit
    if (!empty($filters['limit'])) {
        $sql .= " LIMIT " . intval($filters['limit']);
    }
    
    $result = $conn->query($sql);
    $appointments = [];
    
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $appointments[] = $row;
        }
    }
    
    return $appointments;
}

// Get appointment by ID
function get_staff_appointment($appointment_id) {
    global $conn;
    
    $sql = "SELECT a.*, 
            u.name as patient_name, u.email as patient_email, u.phone as patient_phone,
            d.name as dentist_name 
            FROM appointments a 
            LEFT JOIN users u ON a.user_id = u.id 
            LEFT JOIN users d ON a.dentist_id = d.id 
            WHERE a.id = $appointment_id";
    
    $result = $conn->query($sql);
    
    if ($result && $result->num_rows > 0) {
        return $result->fetch_assoc();
    }
    
    return null;
}

// Update appointment status
function update_appointment_status($appointment_id, $status) {
    global $conn;
    
    $status = $conn->real_escape_string($status);
    
    $sql = "UPDATE appointments SET status = '$status' WHERE id = $appointment_id";
    
    return $conn->query($sql);
}

// Get all dentists
function get_all_dentists() {
    global $conn;
    
    $sql = "SELECT id, name, email, phone, specialization FROM users WHERE role = 'dentist' ORDER BY name";
    
    $result = $conn->query($sql);
    $dentists = [];
    
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $dentists[] = $row;
        }
    }
    
    return $dentists;
}

// Get dashboard stats for staff
function get_staff_dashboard_stats() {
    global $conn;
    
    $stats = [
        'total_patients' => 0,
        'total_appointments' => 0,
        'pending_appointments' => 0,
        'todays_appointments' => 0
    ];
    
    // Total patients
    $sql = "SELECT COUNT(*) as count FROM users WHERE role = 'customer'";
    $result = $conn->query($sql);
    if ($result && $result->num_rows > 0) {
        $stats['total_patients'] = $result->fetch_assoc()['count'];
    }
    
    // Total appointments
    $sql = "SELECT COUNT(*) as count FROM appointments";
    $result = $conn->query($sql);
    if ($result && $result->num_rows > 0) {
        $stats['total_appointments'] = $result->fetch_assoc()['count'];
    }
    
    // Pending appointments
    $sql = "SELECT COUNT(*) as count FROM appointments WHERE status = 'pending'";
    $result = $conn->query($sql);
    if ($result && $result->num_rows > 0) {
        $stats['pending_appointments'] = $result->fetch_assoc()['count'];
    }
    
    // Today's appointments
    $today = date('Y-m-d');
    $sql = "SELECT COUNT(*) as count FROM appointments WHERE appointment_date = '$today'";
    $result = $conn->query($sql);
    if ($result && $result->num_rows > 0) {
        $stats['todays_appointments'] = $result->fetch_assoc()['count'];
    }
    
    return $stats;
}

// Check for overlapping appointments
function check_overlapping_appointments($dentist_id, $date, $time, $duration = 60, $exclude_id = null) {
    global $conn;
    
    // Convert duration to minutes for calculation
    $duration_minutes = intval($duration);
    
    // Calculate end time by adding duration
    $start_time = strtotime($time);
    $end_time = date('H:i:s', strtotime("+{$duration_minutes} minutes", $start_time));
    
    $sql = "SELECT * FROM appointments 
            WHERE dentist_id = $dentist_id 
            AND appointment_date = '$date' 
            AND status != 'cancelled'
            AND (
                (appointment_time <= '$time' AND ADDTIME(appointment_time, duration) > '$time')
                OR
                (appointment_time < '$end_time' AND appointment_time >= '$time')
            )";
    
    if ($exclude_id) {
        $sql .= " AND id != $exclude_id";
    }
    
    $result = $conn->query($sql);
    
    return ($result && $result->num_rows > 0);
}

// Add medical record by staff
function staff_add_medical_record($data) {
    global $conn;
    
    $patient_id = intval($data['patient_id']);
    $dentist_id = intval($data['dentist_id']);
    $appointment_id = $data['appointment_id'] == 'NULL' ? NULL : intval($data['appointment_id']);
    $diagnosis = $conn->real_escape_string($data['diagnosis']);
    $treatment = $conn->real_escape_string($data['treatment']);
    $notes = $conn->real_escape_string($data['notes']);
    
    $appointment_id_sql = $appointment_id ? $appointment_id : "NULL";
    
    $sql = "INSERT INTO medical_records (patient_id, dentist_id, appointment_id, diagnosis, treatment, notes, created_at) 
            VALUES ($patient_id, $dentist_id, $appointment_id_sql, '$diagnosis', '$treatment', '$notes', NOW())";
    
    if ($conn->query($sql)) {
        $record_id = $conn->insert_id;
        
        // If there's an appointment, update its status to completed
        if ($appointment_id) {
            $conn->query("UPDATE appointments SET status = 'completed' WHERE id = $appointment_id");
        }
        
        return $record_id;
    }
    
    return false;
}

// Get dentist schedule
function get_dentist_schedule($dentist_id, $date = null) {
    global $conn;
    
    $sql = "SELECT * FROM dentist_schedule WHERE dentist_id = $dentist_id";
    
    if ($date) {
        $sql .= " AND day_of_week = DAYOFWEEK('$date') - 1"; // Adjust for MySQL's DAYOFWEEK (1=Sunday, 7=Saturday)
    }
    
    $sql .= " ORDER BY day_of_week, start_time";
    
    $result = $conn->query($sql);
    $schedule = [];
    
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $schedule[] = $row;
        }
    }
    
    return $schedule;
}

?> 