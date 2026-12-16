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

// Check if appointment is already approved
if ($appointment['status'] != 'pending') {
    set_flash_message('warning', 'This appointment is already ' . $appointment['status']);
    header('Location: appointments.php');
    exit();
}

// Get all dentists
$dentists = get_all_users('dentist');

$page_title = "Approve Appointment";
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
                    <li class="breadcrumb-item active" aria-current="page">Approve Appointment</li>
                </ol>
            </nav>

            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Approve Appointment</h1>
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
                            <strong>Time:</strong> <?php echo format_time($appointment['appointment_time']); ?></p>
                        </div>
                    </div>

                    <form action="approve_appointment.php" method="POST">
                        <input type="hidden" name="appointment_id" value="<?php echo $appointment_id; ?>">
                        
                        <div class="mb-3">
                            <label for="dentist_id" class="form-label">Assign to Dentist <span class="text-danger">*</span></label>
                            <select class="form-select" id="dentist_id" name="dentist_id" required>
                                <option value="">Select Dentist</option>
                                <?php foreach($dentists as $dentist): ?>
                                <option value="<?php echo $dentist['id']; ?>" <?php echo $appointment['dentist_id'] == $dentist['id'] ? 'selected' : ''; ?>>
                                    <?php echo $dentist['name']; ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="note_template" class="form-label">Select Note Template</label>
                            <select class="form-select" id="note_template" onchange="setNoteTemplate(this.value)">
                                <option value="">Select a template</option>
                                <option value="welcome">Welcome Message</option>
                                <option value="confirmation">Appointment Confirmation</option>
                                <option value="preparation">Preparation Instructions</option>
                                <option value="full">Complete Information</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="notes" class="form-label">Notes</label>
                            <textarea class="form-control" id="notes" name="notes" rows="6"><?php echo $appointment['notes']; ?></textarea>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="appointments.php" class="btn btn-outline-secondary">Cancel</a>
                            <button type="submit" class="btn btn-success">Approve Appointment</button>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
</div>

<script>
    function setNoteTemplate(template) {
        const targetTextarea = document.getElementById('notes');
        
        switch(template) {
            case 'welcome':
                targetTextarea.value = "Dear Patient,\n\nWelcome to CM Policarpio Dental Clinic! We're delighted to inform you that your appointment has been approved. We look forward to providing you with excellent dental care.\n\nPlease note that payment is due after your session, and we currently accept cash only.\n\nBest regards,\nCM Policarpio Dental Clinic Staff";
                break;
                
            case 'confirmation':
                targetTextarea.value = "Your appointment has been confirmed. Please arrive 15 minutes before your scheduled time. If you need to reschedule, kindly give us at least 24 hours notice. Payment is due after your session (cash only).\n\nThank you for choosing our clinic!";
                break;
                
            case 'preparation':
                targetTextarea.value = "Preparation Instructions:\n- Please bring any previous dental records or x-rays if available\n- Avoid eating 1 hour before your appointment for cleaning procedures\n- If you're taking any medications, please bring a list of them\n- Payment method: Cash only after your session\n- Arrive 15 minutes early to complete any necessary paperwork";
                break;
                
            case 'full':
                targetTextarea.value = "Dear Patient,\n\nThank you for choosing CM Policarpio Dental Clinic. Your appointment has been approved and confirmed.\n\nImportant Information:\n1. Please arrive 15 minutes before your scheduled time\n2. Bring any previous dental records or x-rays\n3. If you need to cancel or reschedule, please provide at least 24 hours notice\n4. Payment is due immediately after your session (we currently accept cash only)\n5. For emergency cancellations, please call our office as soon as possible\n\nWe look forward to seeing you soon!\n\nBest regards,\nCM Policarpio Dental Clinic Team";
                break;
                
            default:
                // Do nothing if no template is selected
                break;
        }
    }
</script>

<?php include '../includes/staff_footer.php'; ?> 