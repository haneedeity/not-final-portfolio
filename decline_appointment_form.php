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

// Check if ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    set_flash_message('error', 'Invalid appointment ID');
    header('Location: appointments.php');
    exit();
}

$appointment_id = (int)$_GET['id'];

// Get appointment details with patient info
$sql = "SELECT a.*, u.name as user_name, u.email as user_email, u.phone as user_phone, 
        d.name as dentist_name 
        FROM appointments a 
        LEFT JOIN users u ON a.user_id = u.id 
        LEFT JOIN users d ON a.dentist_id = d.id 
        WHERE a.id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $appointment_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    set_flash_message('error', 'Appointment not found');
    header('Location: appointments.php');
    exit();
}

$appointment = $result->fetch_assoc();

// Check if appointment is already cancelled
if ($appointment['status'] == 'cancelled') {
    set_flash_message('warning', 'This appointment is already cancelled');
    header('Location: appointments.php');
    exit();
}

// Check if appointment is already completed
if ($appointment['status'] == 'completed') {
    set_flash_message('warning', 'This appointment is already completed and cannot be declined');
    header('Location: appointments.php');
    exit();
}

$page_title = "Decline Appointment";
$is_staff = true;

include '../includes/staff_header.php';
?>

<div class="container-fluid">
    <div class="row">
        <?php include '../includes/staff_sidebar.php'; ?>

        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="appointments.php">Appointments</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Decline Appointment</li>
                </ol>
            </nav>

            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Decline Appointment</h1>
                <a href="appointments.php" class="btn btn-sm btn-outline-secondary">
                    <i class="fas fa-arrow-left"></i> Back to Appointments
                </a>
            </div>

            <?php $flash = get_flash_message(); ?>
            <?php if ($flash): ?>
                <div class="alert alert-<?php echo $flash['type']; ?> alert-dismissible fade show" role="alert">
                    <?php echo $flash['message']; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <div class="card mb-4">
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h5 class="card-title">Patient Information</h5>
                            <p><strong>Name:</strong> <?php echo $appointment['user_name']; ?><br>
                            <strong>Email:</strong> <?php echo $appointment['user_email']; ?><br>
                            <strong>Phone:</strong> <?php echo $appointment['user_phone']; ?></p>
                        </div>
                        <div class="col-md-6">
                            <h5 class="card-title">Appointment Details</h5>
                            <p><strong>Service:</strong> <?php echo $appointment['service']; ?><br>
                            <strong>Date:</strong> <?php echo format_date($appointment['appointment_date']); ?><br>
                            <strong>Time:</strong> <?php echo format_time($appointment['appointment_time']); ?><br>
                            <strong>Current Status:</strong>
                            <span class="badge bg-<?php 
                                echo $appointment['status'] == 'pending' ? 'warning' : 
                                    ($appointment['status'] == 'confirmed' ? 'primary' : 'success'); 
                            ?>">
                                <?php echo ucfirst($appointment['status']); ?>
                            </span>
                            </p>
                        </div>
                    </div>

                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i> 
                        Are you sure you want to decline this appointment? This action will cancel the appointment and notify the patient.
                    </div>

                    <form action="decline_appointment.php" method="POST">
                        <input type="hidden" name="appointment_id" value="<?php echo $appointment_id; ?>">
                        
                        <div class="mb-3">
                            <label for="decline_reason_template" class="form-label">Select Reason Template</label>
                            <select class="form-select" id="decline_reason_template" onchange="setDeclineTemplate(this.value)">
                                <option value="">Select a template</option>
                                <option value="unavailable">Dentist Unavailable</option>
                                <option value="schedule">Schedule Conflict</option>
                                <option value="service">Service Not Available</option>
                                <option value="postpone">Temporary Postponement</option>
                                <option value="medical">Medical Reasons</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="reason" class="form-label">Reason for Declining <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="reason" name="reason" rows="5" required></textarea>
                            <div class="form-text">Please provide a reason for declining this appointment. This will be sent to the patient.</div>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="appointments.php" class="btn btn-outline-secondary">Cancel</a>
                            <button type="submit" class="btn btn-danger">Confirm Decline</button>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
</div>

<script>
    function setDeclineTemplate(template) {
        const targetTextarea = document.getElementById('reason');
        
        switch(template) {
            case 'unavailable':
                targetTextarea.value = "We regret to inform you that we need to decline your appointment request because the requested dentist is unavailable on the selected date and time. Please consider booking an appointment with another dentist or selecting a different date. We apologize for any inconvenience this may cause.";
                break;
                
            case 'schedule':
                targetTextarea.value = "Unfortunately, we have a scheduling conflict for the requested date and time. All our dentists are fully booked during your preferred slot. Would you be willing to choose another date or time? We apologize for the inconvenience and appreciate your understanding.";
                break;
                
            case 'service':
                targetTextarea.value = "We regret to inform you that the service you requested is currently not available at our clinic. We recommend contacting us directly to discuss alternative treatment options that may address your dental needs. We apologize for any inconvenience this may cause.";
                break;
                
            case 'postpone':
                targetTextarea.value = "Due to unexpected circumstances, we need to temporarily postpone all appointments on the date you selected. We would be happy to reschedule your appointment for a later date. Please contact our clinic to arrange a new appointment time. We sincerely apologize for any inconvenience.";
                break;
                
            case 'medical':
                targetTextarea.value = "Based on the information provided, we recommend consulting with a specialist before proceeding with the requested dental service. Please consult with your primary care physician or a specialist, and we would be happy to schedule your appointment after receiving medical clearance. Your health and safety are our primary concerns.";
                break;
                
            default:
                // Do nothing if no template is selected
                break;
        }
    }
</script>

<?php include '../includes/staff_footer.php'; ?> 