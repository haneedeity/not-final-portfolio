<?php
session_start();
require_once '../includes/functions.php';

// Check if user is logged in and is staff
require_role('staff');

$page_title = "Cancel Appointment";
$is_staff = true;

// Check if appointment ID is provided for GET requests
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
        set_flash_message('error', 'Invalid appointment ID');
        header('Location: appointments.php');
        exit();
    }
    
    $appointment_id = intval($_GET['id']);
    
    // Get the appointment to ensure it exists and is not completed or already cancelled
    $sql = "SELECT a.*, u.name as patient_name FROM appointments a 
            LEFT JOIN users u ON a.user_id = u.id 
            WHERE a.id = $appointment_id AND a.status NOT IN ('completed', 'cancelled')";
    $result = $conn->query($sql);
    
    if (!$result || $result->num_rows == 0) {
        set_flash_message('error', 'Appointment not found or cannot be cancelled');
        header('Location: appointments.php');
        exit();
    }
    
    $appointment = $result->fetch_assoc();
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Process form submission
    if (!isset($_POST['appointment_id']) || !is_numeric($_POST['appointment_id'])) {
        set_flash_message('error', 'Invalid appointment ID');
        header('Location: appointments.php');
        exit();
    }
    
    $appointment_id = intval($_POST['appointment_id']);
    $cancellation_reason = isset($_POST['cancellation_reason']) ? sanitize_input($_POST['cancellation_reason']) : '';
    $return_to = isset($_POST['return_to']) ? $_POST['return_to'] : 'appointments.php';
    
    // Update the appointment status to cancelled
    $update_sql = "UPDATE appointments SET 
                  status = 'cancelled', 
                  cancellation_reason = '$cancellation_reason', 
                  updated_at = NOW() 
                  WHERE id = $appointment_id";
    
    if ($conn->query($update_sql)) {
        set_flash_message('success', 'Appointment has been cancelled successfully');
        
        // Get patient info for notification
        $patient_sql = "SELECT a.*, u.email as patient_email, u.name as patient_name,
                      d.id as dentist_id, d.name as dentist_name
                       FROM appointments a 
                       JOIN users u ON a.user_id = u.id
                       LEFT JOIN users d ON a.dentist_id = d.id
                       WHERE a.id = $appointment_id";
        $patient_result = $conn->query($patient_sql);
        
        if ($patient_result && $patient_result->num_rows > 0) {
            $appointment = $patient_result->fetch_assoc();
            
            // Send cancellation message to patient
            $staff_id = $_SESSION['user_id'];
            $patient_id = $appointment['user_id'];
            $subject = "Appointment Cancellation";
            $message = "Dear {$appointment['patient_name']},\n\n";
            $message .= "Your appointment scheduled for " . date('F d, Y', strtotime($appointment['appointment_date'])) . " at " . date('h:i A', strtotime($appointment['appointment_time'])) . " has been cancelled.\n\n";
            
            if (!empty($cancellation_reason)) {
                $message .= "Reason for cancellation: $cancellation_reason\n\n";
            }
            
            $message .= "Please contact us if you would like to reschedule your appointment.\n\n";
            $message .= "Thank you,\nC.M. Policarpio Dental Clinic Staff";
            
            save_message($staff_id, $patient_id, $subject, $message);
            
            // Notify assigned dentist (if any)
            if (!empty($appointment['dentist_id'])) {
                $dentist_message = "Dear Dr. {$appointment['dentist_name']},\n\n";
                $dentist_message .= "The appointment with patient {$appointment['patient_name']} scheduled for " . date('F d, Y', strtotime($appointment['appointment_date'])) . " at " . date('h:i A', strtotime($appointment['appointment_time'])) . " has been cancelled.\n\n";
                
                if (!empty($cancellation_reason)) {
                    $dentist_message .= "Reason for cancellation: $cancellation_reason\n\n";
                }
                
                $dentist_message .= "This is an automatic notification. Your schedule has been updated accordingly.\n\n";
                $dentist_message .= "Thank you,\nC.M. Policarpio Dental Clinic Staff";
                
                save_message($staff_id, $appointment['dentist_id'], "Cancelled Appointment: {$appointment['patient_name']}", $dentist_message);
            }
            
            // Notify all staff members
            $all_staff_sql = "SELECT id, name FROM users WHERE role = 'staff' AND id != $staff_id";
            $all_staff_result = $conn->query($all_staff_sql);
            
            if ($all_staff_result && $all_staff_result->num_rows > 0) {
                $staff_message = "Attention Staff,\n\n";
                $staff_message .= "An appointment has been cancelled with the following details:\n\n";
                $staff_message .= "Patient: {$appointment['patient_name']}\n";
                $staff_message .= "Date: " . date('F d, Y', strtotime($appointment['appointment_date'])) . "\n";
                $staff_message .= "Time: " . date('h:i A', strtotime($appointment['appointment_time'])) . "\n";
                $staff_message .= "Service: {$appointment['service']}\n\n";
                
                if (!empty($appointment['dentist_name'])) {
                    $staff_message .= "Assigned Dentist: Dr. {$appointment['dentist_name']}\n\n";
                }
                
                if (!empty($cancellation_reason)) {
                    $staff_message .= "Reason for cancellation: $cancellation_reason\n\n";
                }
                
                $staff_message .= "This is an automatic notification for your information.\n\n";
                $staff_message .= "Thank you,\nSystem Notification";
                
                while ($staff = $all_staff_result->fetch_assoc()) {
                    save_message($staff_id, $staff['id'], "Appointment Cancelled: {$appointment['patient_name']}", $staff_message);
                }
            }
        }
        
        header("Location: $return_to");
        exit();
    } else {
        set_flash_message('error', 'Failed to cancel appointment. Please try again.');
        header("Location: cancel_appointment.php?id=$appointment_id");
        exit();
    }
}

// Get flash messages
$flash = get_flash_message();

include '../includes/staff_header.php';
?>

<div class="container-fluid">
    <div class="row">
        <?php include '../includes/staff_sidebar.php'; ?>

        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Cancel Appointment</h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <a href="view_appointment.php?id=<?php echo $appointment_id; ?>" class="btn btn-sm btn-outline-secondary">
                        <i class="fas fa-arrow-left"></i> Back to Appointment Details
                    </a>
                </div>
            </div>

            <?php if ($flash): ?>
                <div class="alert alert-<?php echo $flash['type']; ?> alert-dismissible fade show" role="alert">
                    <?php echo $flash['message']; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <div class="row">
                <div class="col-md-8 mx-auto">
                    <div class="card">
                        <div class="card-header bg-danger text-white">
                            <h5 class="card-title mb-0">Cancel Appointment</h5>
                        </div>
                        <div class="card-body">
                            <div class="alert alert-warning">
                                <i class="fas fa-exclamation-triangle me-2"></i> You are about to cancel the following appointment:
                                <div class="mt-2">
                                    <ul class="list-unstyled">
                                        <li><strong>Patient:</strong> <?php echo $appointment['patient_name']; ?></li>
                                        <li><strong>Date:</strong> <?php echo date('F d, Y', strtotime($appointment['appointment_date'])); ?></li>
                                        <li><strong>Time:</strong> <?php echo date('h:i A', strtotime($appointment['appointment_time'])); ?></li>
                                        <li><strong>Service:</strong> <?php echo $appointment['service']; ?></li>
                                    </ul>
                                </div>
                            </div>
                            
                            <form action="cancel_appointment.php" method="POST">
                                <input type="hidden" name="appointment_id" value="<?php echo $appointment_id; ?>">
                                <input type="hidden" name="return_to" value="appointments.php">
                                
                                <div class="mb-3">
                                    <label for="cancellation_reason" class="form-label">Cancellation Reason</label>
                                    <textarea class="form-control" id="cancellation_reason" name="cancellation_reason" rows="4" required></textarea>
                                    <div class="form-text">Please provide a reason for cancelling this appointment. This will be included in the notification to the patient.</div>
                                </div>
                                
                                <div class="d-grid gap-2 d-md-flex justify-content-md-between">
                                    <a href="view_appointment.php?id=<?php echo $appointment_id; ?>" class="btn btn-outline-secondary">
                                        <i class="fas fa-times me-2"></i> Nevermind, Go Back
                                    </a>
                                    <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to cancel this appointment?');">
                                        <i class="fas fa-times-circle me-2"></i> Cancel Appointment
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<?php include '../includes/staff_footer.php'; ?> 