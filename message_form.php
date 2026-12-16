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

// Check if patient_id is provided
if (!isset($_GET['patient_id']) || empty($_GET['patient_id'])) {
    set_flash_message('error', 'Invalid patient ID');
    header('Location: appointments.php');
    exit();
}

$patient_id = (int)$_GET['patient_id'];
$appointment_id = isset($_GET['id']) ? (int)$_GET['id'] : null;

// Get patient details
$patient_sql = "SELECT id, name, email, phone FROM users WHERE id = ? AND role = 'customer'";
$stmt = $conn->prepare($patient_sql);
$stmt->bind_param("i", $patient_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    set_flash_message('error', 'Patient not found');
    header('Location: appointments.php');
    exit();
}

$patient = $result->fetch_assoc();

// Get appointment details if appointment_id is provided
$appointment = null;
if ($appointment_id) {
    $appointment_sql = "SELECT a.*, u.name as user_name 
                         FROM appointments a 
                         LEFT JOIN users u ON a.user_id = u.id 
                         WHERE a.id = ? AND a.user_id = ?";
    $stmt = $conn->prepare($appointment_sql);
    $stmt->bind_param("ii", $appointment_id, $patient_id);
    $stmt->execute();
    $appointment_result = $stmt->get_result();
    
    if ($appointment_result->num_rows > 0) {
        $appointment = $appointment_result->fetch_assoc();
    }
}

$page_title = "Send Message to Patient";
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
                    <li class="breadcrumb-item active" aria-current="page">Send Message</li>
                </ol>
            </nav>

            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Send Message to Patient</h1>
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
                    <div class="mb-4">
                        <h5 class="card-title">Patient Information</h5>
                        <p>
                            <strong>To:</strong> <?php echo $patient['name']; ?><br>
                            <strong>Email:</strong> <?php echo $patient['email']; ?><br>
                            <strong>Phone:</strong> <?php echo $patient['phone']; ?>
                        </p>
                        
                        <?php if ($appointment): ?>
                        <div class="alert alert-info mt-3">
                            <i class="fas fa-info-circle me-2"></i>
                            This message is related to the appointment for <strong><?php echo $appointment['service']; ?></strong> 
                            on <strong><?php echo format_date($appointment['appointment_date']); ?></strong> 
                            at <strong><?php echo format_time($appointment['appointment_time']); ?></strong>.
                        </div>
                        <?php endif; ?>
                    </div>

                    <form action="send_message.php" method="POST">
                        <input type="hidden" name="patient_id" value="<?php echo $patient_id; ?>">
                        <input type="hidden" name="patient_name" value="<?php echo $patient['name']; ?>">
                        <input type="hidden" name="patient_email" value="<?php echo $patient['email']; ?>">
                        <?php if ($appointment_id): ?>
                        <input type="hidden" name="appointment_id" value="<?php echo $appointment_id; ?>">
                        <?php endif; ?>
                        
                        <div class="mb-3">
                            <label for="message_template" class="form-label">Select Message Template</label>
                            <select class="form-select" id="message_template" onchange="setMessageTemplate(this.value)">
                                <option value="">Select a template</option>
                                <option value="reminder">Appointment Reminder</option>
                                <option value="reschedule">Reschedule Request</option>
                                <option value="followup">Follow-up Care</option>
                                <option value="payment">Payment Information</option>
                                <option value="documents">Required Documents</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="subject" class="form-label">Subject <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="subject" name="subject" required>
                        </div>

                        <div class="mb-3">
                            <label for="message" class="form-label">Message <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="message" name="message" rows="8" required></textarea>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="appointments.php" class="btn btn-outline-secondary">Cancel</a>
                            <button type="submit" class="btn btn-primary">Send Message</button>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
</div>

<script>
    function setMessageTemplate(template) {
        const subjectInput = document.getElementById('subject');
        const messageInput = document.getElementById('message');
        
        switch(template) {
            case 'reminder':
                subjectInput.value = "Appointment Reminder";
                messageInput.value = "Dear Patient,\n\nThis is a reminder that your appointment is scheduled for today. Please arrive 15 minutes before your scheduled time. If you need to reschedule, kindly give us at least 24 hours notice. Payment is due after your session (cash only).\n\nThank you for choosing our clinic!";
                break;
                
            case 'reschedule':
                subjectInput.value = "Reschedule Request";
                messageInput.value = "Dear Patient,\n\nWe are requesting to reschedule your appointment. Please let us know your preferred new date and time. Payment is due immediately after your session (we currently accept cash only).\n\nThank you for your understanding and cooperation!";
                break;
                
            case 'followup':
                subjectInput.value = "Follow-up Care";
                messageInput.value = "Dear Patient,\n\nWe hope you're doing well! We'd like to schedule your next appointment. Please let us know your preferred date and time. Payment is due immediately after your session (we currently accept cash only).\n\nThank you for choosing our clinic!";
                break;
                
            case 'payment':
                subjectInput.value = "Payment Information";
                messageInput.value = "Dear Patient,\n\nThank you for choosing CM Policarpio Dental Clinic. Payment is due immediately after your session (we currently accept cash only).\n\nPlease let us know if you need to pay in a different way or if you have any questions.\n\nThank you for choosing our clinic!";
                break;
                
            case 'documents':
                subjectInput.value = "Required Documents";
                messageInput.value = "Dear Patient,\n\nWe need to request some additional documents for your appointment. Please provide the following:\n1. Any previous dental records or x-rays\n2. If you're taking any medications, please bring a list of them\n3. Payment method: Cash only after your session\n\nThank you for your cooperation and understanding!";
                break;
                
            default:
                // Do nothing if no template is selected
                break;
        }
    }
</script>

<?php include '../includes/staff_footer.php'; ?> 