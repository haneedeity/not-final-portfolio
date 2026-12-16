<?php
session_start();
require_once '../includes/functions.php';
require_once '../includes/dentist_functions.php';

// Check if user is logged in and is dentist
require_role('dentist');

$page_title = "View Appointment";
$is_dentist = true;
$dentist_id = $_SESSION['user_id'];

// Check if appointment ID is provided
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    set_flash_message('error', 'Invalid appointment ID');
    header('Location: appointments.php');
    exit();
}

$appointment_id = intval($_GET['id']);

// Get the appointment details (filter to ensure the dentist can only view their own appointments)
$sql = "SELECT a.*, u.name as patient_name, u.email as patient_email, u.phone as patient_phone,
               u.address as patient_address
        FROM appointments a 
        LEFT JOIN users u ON a.user_id = u.id 
        WHERE a.id = $appointment_id AND a.dentist_id = $dentist_id";

$result = $conn->query($sql);

if (!$result || $result->num_rows == 0) {
    set_flash_message('error', 'Appointment not found or you do not have permission to view it');
    header('Location: appointments.php');
    exit();
}

$appointment = $result->fetch_assoc();

// Get flash messages
$flash = get_flash_message();

// Get medical records related to this appointment
$medical_records = [];
$records_sql = "SELECT * FROM medical_records WHERE appointment_id = $appointment_id AND dentist_id = $dentist_id ORDER BY created_at DESC";
$records_result = $conn->query($records_sql);
if ($records_result && $records_result->num_rows > 0) {
    while ($row = $records_result->fetch_assoc()) {
        $medical_records[] = $row;
    }
}

include '../includes/dentist_header.php';
?>

<div class="container-fluid">
    <div class="row">
        <?php include '../includes/dentist_sidebar.php'; ?>

        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Appointment Details</h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <a href="appointments.php" class="btn btn-sm btn-outline-secondary">
                        <i class="fas fa-arrow-left"></i> Back to Appointments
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
                <div class="col-md-8">
                    <!-- Appointment Details Card -->
                    <div class="card mb-4">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0">Appointment #<?php echo $appointment['id']; ?></h5>
                            <span class="badge bg-<?php 
                                echo $appointment['status'] == 'pending' ? 'warning' : 
                                    ($appointment['status'] == 'confirmed' ? 'primary' : 
                                    ($appointment['status'] == 'completed' ? 'success' : 'danger')); 
                            ?>">
                                <?php echo ucfirst($appointment['status']); ?>
                            </span>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <h6 class="fw-bold">Date & Time</h6>
                                    <p><?php echo date('F d, Y', strtotime($appointment['appointment_date'])); ?> at <?php echo date('h:i A', strtotime($appointment['appointment_time'])); ?></p>
                                    
                                    <h6 class="fw-bold mt-4">Service</h6>
                                    <p><?php echo $appointment['service']; ?></p>
                                    
                                    <h6 class="fw-bold mt-4">Notes</h6>
                                    <p><?php echo !empty($appointment['notes']) ? nl2br($appointment['notes']) : '<em>No notes provided</em>'; ?></p>
                                </div>
                                <div class="col-md-6">
                                    <h6 class="fw-bold">Created</h6>
                                    <p><?php echo date('F d, Y h:i A', strtotime($appointment['created_at'])); ?></p>
                                    
                                    <h6 class="fw-bold mt-4">Last Updated</h6>
                                    <p><?php echo !empty($appointment['updated_at']) ? date('F d, Y h:i A', strtotime($appointment['updated_at'])) : 'Not updated'; ?></p>
                                    
                                    <?php if($appointment['status'] == 'cancelled'): ?>
                                    <h6 class="fw-bold mt-4">Cancellation Reason</h6>
                                    <p><?php echo !empty($appointment['cancellation_reason']) ? nl2br($appointment['cancellation_reason']) : '<em>No reason provided</em>'; ?></p>
                                    <?php endif; ?>
                                </div>
                            </div>
                            
                            <?php if($appointment['status'] != 'completed' && $appointment['status'] != 'cancelled'): ?>
                            <div class="mt-4 d-flex gap-2">
                                <a href="complete_appointment.php?id=<?php echo $appointment['id']; ?>&return=view_appointment.php" class="btn btn-success">
                                    <i class="fas fa-check me-2"></i> Mark as Completed
                                </a>
                                <a href="add_medical_record.php?appointment_id=<?php echo $appointment['id']; ?>&patient_id=<?php echo $appointment['user_id']; ?>" class="btn btn-primary">
                                    <i class="fas fa-notes-medical me-2"></i> Add Medical Record
                                </a>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Medical Records Related to This Appointment -->
                    <div class="card mb-4">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0">Related Medical Records</h5>
                            <a href="add_medical_record.php?appointment_id=<?php echo $appointment['id']; ?>&patient_id=<?php echo $appointment['user_id']; ?>" class="btn btn-sm btn-primary">
                                <i class="fas fa-plus"></i> Add Record
                            </a>
                        </div>
                        <div class="card-body">
                            <?php if(!empty($medical_records)): ?>
                                <div class="list-group">
                                    <?php foreach($medical_records as $record): ?>
                                    <a href="view_medical_record.php?id=<?php echo $record['id']; ?>" class="list-group-item list-group-item-action">
                                        <div class="d-flex w-100 justify-content-between">
                                            <h6 class="mb-1"><?php echo $record['diagnosis']; ?></h6>
                                            <small><?php echo date('M d, Y', strtotime($record['created_at'])); ?></small>
                                        </div>
                                        <p class="mb-1 text-truncate"><?php echo $record['treatment']; ?></p>
                                    </a>
                                    <?php endforeach; ?>
                                </div>
                            <?php else: ?>
                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle me-2"></i> No medical records associated with this appointment.
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <!-- Patient Information -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Patient Information</h5>
                        </div>
                        <div class="card-body">
                            <div class="d-flex gap-3 mb-3">
                                <div class="avatar avatar-lg rounded-circle bg-primary text-white d-flex align-items-center justify-content-center">
                                    <span class="fs-4"><?php echo substr($appointment['patient_name'], 0, 1); ?></span>
                                </div>
                                <div>
                                    <h5 class="mb-0"><?php echo $appointment['patient_name']; ?></h5>
                                    <p class="text-muted">Patient</p>
                                </div>
                            </div>
                            
                            <div class="mt-3">
                                <div class="mb-3">
                                    <i class="fas fa-envelope text-muted me-2"></i> <?php echo $appointment['patient_email']; ?>
                                </div>
                                <div class="mb-3">
                                    <i class="fas fa-phone text-muted me-2"></i> <?php echo $appointment['patient_phone']; ?>
                                </div>
                                <?php if(!empty($appointment['patient_address'])): ?>
                                <div class="mb-3">
                                    <i class="fas fa-map-marker-alt text-muted me-2"></i> <?php echo $appointment['patient_address']; ?>
                                </div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="mt-4">
                                <a href="view_patient.php?id=<?php echo $appointment['user_id']; ?>" class="btn btn-outline-primary w-100">
                                    <i class="fas fa-user me-2"></i> View Patient Profile
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Quick Actions -->
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Quick Actions</h5>
                        </div>
                        <div class="card-body">
                            <div class="d-grid gap-2">
                                <a href="compose_message.php?recipient_id=<?php echo $appointment['user_id']; ?>" class="btn btn-outline-success">
                                    <i class="fas fa-paper-plane me-2"></i> Message Patient
                                </a>
                                <a href="medical_records.php?patient_id=<?php echo $appointment['user_id']; ?>" class="btn btn-outline-info">
                                    <i class="fas fa-notes-medical me-2"></i> View All Records
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<?php include '../includes/dentist_footer.php'; ?> 