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

if (isset($_GET['id'])) {
    $appointment_id = sanitize_input($_GET['id']);
    
    // Validate input
    if (empty($appointment_id)) {
        die('Invalid appointment ID');
    }
    
    global $conn;
    $appointment_id = $conn->real_escape_string($appointment_id);
    
    // Get appointment details with user and dentist information
    $sql = "SELECT a.*, 
            u.name as patient_name, u.email as patient_email, u.phone as patient_phone, 
            d.name as dentist_name 
            FROM appointments a 
            LEFT JOIN users u ON a.user_id = u.id 
            LEFT JOIN users d ON a.dentist_id = d.id 
            WHERE a.id = '$appointment_id'";
    
    $result = $conn->query($sql);
    
    if ($result->num_rows == 0) {
        die('Appointment not found');
    }
    
    $appointment = $result->fetch_assoc();
} else {
    die('Invalid request');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointment Details - CM Policarpio Dental Clinic</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        .print-header {
            text-align: center;
            margin-bottom: 30px;
        }
        .logo {
            max-width: 200px;
            margin-bottom: 10px;
        }
        .print-section {
            margin-bottom: 20px;
        }
        .print-section h3 {
            border-bottom: 1px solid #ddd;
            padding-bottom: 5px;
            margin-bottom: 15px;
        }
        @media print {
            .no-print {
                display: none;
            }
            body {
                margin: 0;
                padding: 15px;
            }
        }
        .badge {
            padding: 5px 10px;
            border-radius: 4px;
            font-weight: normal;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row mb-4">
            <div class="col-12 no-print text-end">
                <button onclick="window.print()" class="btn btn-primary">
                    <i class="fas fa-print"></i> Print
                </button>
                <a href="appointments.php" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back
                </a>
            </div>
        </div>
        
        <div class="print-header">
            <img src="../assets/images/logo.png" alt="Dental Clinic Logo" class="logo">
            <h2>CM Policarpio Dental Clinic</h2>
            <p>123 Dental Street, City, Country | Phone: (123) 456-7890</p>
        </div>
        
        <div class="row">
            <div class="col-12">
                <div class="print-section">
                    <h3>Appointment Information</h3>
                    <p>
                        <strong>Appointment ID:</strong> #<?php echo $appointment['id']; ?><br>
                        <strong>Service:</strong> <?php echo $appointment['service']; ?><br>
                        <strong>Date:</strong> <?php echo format_date($appointment['appointment_date']); ?><br>
                        <strong>Time:</strong> <?php echo format_time($appointment['appointment_time']); ?><br>
                        <strong>Status:</strong> 
                        <span class="badge bg-<?php 
                            echo $appointment['status'] == 'pending' ? 'warning' : 
                                ($appointment['status'] == 'confirmed' ? 'primary' : 
                                ($appointment['status'] == 'completed' ? 'success' : 'danger')); 
                        ?>">
                            <?php echo ucfirst($appointment['status']); ?>
                        </span>
                    </p>
                </div>
                
                <div class="print-section">
                    <h3>Patient Information</h3>
                    <p>
                        <strong>Name:</strong> <?php echo $appointment['patient_name']; ?><br>
                        <strong>Email:</strong> <?php echo $appointment['patient_email']; ?><br>
                        <strong>Phone:</strong> <?php echo $appointment['patient_phone']; ?>
                    </p>
                </div>
                
                <div class="print-section">
                    <h3>Dentist Information</h3>
                    <p>
                        <strong>Dentist:</strong> <?php echo $appointment['dentist_name'] ? $appointment['dentist_name'] : 'Not Assigned'; ?>
                    </p>
                </div>
                
                <?php if($appointment['notes']): ?>
                <div class="print-section">
                    <h3>Notes</h3>
                    <p><?php echo nl2br($appointment['notes']); ?></p>
                </div>
                <?php endif; ?>
                
                <div class="print-section">
                    <h3>Important Information</h3>
                    <ul>
                        <li>Please arrive 15 minutes before your scheduled appointment time.</li>
                        <li>Bring any previous dental records or x-rays if available.</li>
                        <li>If you need to reschedule, please contact us at least 24 hours in advance.</li>
                        <li>For any inquiries, please call (123) 456-7890.</li>
                    </ul>
                </div>
                
                <div class="print-section text-center mt-5">
                    <p>Thank you for choosing CM Policarpio Dental Clinic!</p>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</body>
</html> 