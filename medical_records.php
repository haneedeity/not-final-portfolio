<?php
session_start();
require_once '../includes/functions.php';
require_once '../includes/dentist_functions.php';

// Check if user is logged in and is dentist
require_role('dentist');

$page_title = "Medical Records";
$is_dentist = true;
$dentist_id = $_SESSION['user_id'];

// Check if patient_id is provided (for filtering by patient)
$patient_id = isset($_GET['patient_id']) ? intval($_GET['patient_id']) : null;

// Get patient info if patient_id is provided
$patient = null;
if ($patient_id) {
    $patient_result = get_dentist_patients($dentist_id, $patient_id);
    if (!empty($patient_result)) {
        $patient = $patient_result[0];
        $page_title = "Medical Records for " . $patient['name'];
    }
}

// Get medical records
$medical_records = get_dentist_medical_records($dentist_id, $patient_id);

// Get flash messages
$flash = get_flash_message();

include '../includes/dentist_header.php';
?>

<div class="container-fluid">
    <div class="row">
        <?php include '../includes/dentist_sidebar.php'; ?>

        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2"><?php echo $patient ? "Medical Records for " . $patient['name'] : "All Medical Records"; ?></h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <div class="btn-group me-2">
                        <?php if ($patient): ?>
                        <a href="view_patient.php?id=<?php echo $patient_id; ?>" class="btn btn-sm btn-outline-secondary">
                            <i class="fas fa-arrow-left"></i> Back to Patient
                        </a>
                        <?php else: ?>
                        <a href="dashboard.php" class="btn btn-sm btn-outline-secondary">
                            <i class="fas fa-arrow-left"></i> Back to Dashboard
                        </a>
                        <?php endif; ?>
                        <a href="add_medical_record.php<?php echo $patient_id ? "?patient_id=$patient_id" : ""; ?>" class="btn btn-sm btn-primary">
                            <i class="fas fa-plus"></i> Add New Record
                        </a>
                    </div>
                </div>
            </div>

            <?php if ($flash): ?>
                <div class="alert alert-<?php echo $flash['type']; ?> alert-dismissible fade show" role="alert">
                    <?php echo $flash['message']; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <!-- Medical Records List -->
            <div class="card">
                <div class="card-header bg-dentist text-white">
                    <h5 class="card-title mb-0">Medical Records</h5>
                </div>
                <div class="card-body">
                    <?php if (!empty($medical_records)): ?>
                        <div class="table-responsive">
                            <table class="table table-hover" id="medicalRecordsTable">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Patient</th>
                                        <th>Diagnosis</th>
                                        <th>Treatment</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($medical_records as $record): ?>
                                        <?php 
                                        // Get patient name if not already filtered by patient
                                        $record_patient_name = '';
                                        if (!$patient && isset($record['user_id'])) {
                                            $patient_query = "SELECT name FROM users WHERE id = " . $record['user_id'];
                                            $patient_result = $conn->query($patient_query);
                                            if ($patient_result && $patient_result->num_rows > 0) {
                                                $record_patient_name = $patient_result->fetch_assoc()['name'];
                                            }
                                        }
                                        ?>
                                        <tr>
                                            <td><?php echo date('M d, Y', strtotime($record['created_at'])); ?></td>
                                            <td>
                                                <?php if ($patient): ?>
                                                    <?php echo $patient['name']; ?>
                                                <?php else: ?>
                                                    <a href="view_patient.php?id=<?php echo $record['user_id']; ?>">
                                                        <?php echo $record_patient_name ?: 'Unknown'; ?>
                                                    </a>
                                                <?php endif; ?>
                                            </td>
                                            <td><?php echo $record['diagnosis']; ?></td>
                                            <td><?php echo substr($record['treatment'], 0, 50) . (strlen($record['treatment']) > 50 ? '...' : ''); ?></td>
                                            <td>
                                                <div class="btn-group">
                                                    <a href="view_medical_record.php?id=<?php echo $record['id']; ?>" class="btn btn-sm btn-primary">
                                                        <i class="fas fa-eye"></i> View
                                                    </a>
                                                    <?php if (isset($record['appointment_id']) && $record['appointment_id']): ?>
                                                    <a href="view_appointment.php?id=<?php echo $record['appointment_id']; ?>" class="btn btn-sm btn-info text-white">
                                                        <i class="fas fa-calendar-check"></i> Appointment
                                                    </a>
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            <?php if ($patient): ?>
                                No medical records found for this patient.
                            <?php else: ?>
                                You haven't created any medical records yet.
                            <?php endif; ?>
                        </div>
                        <div class="text-center">
                            <a href="add_medical_record.php<?php echo $patient_id ? "?patient_id=$patient_id" : ""; ?>" class="btn btn-primary">
                                <i class="fas fa-plus me-2"></i> Create New Medical Record
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>
</div>

<!-- Add DataTable for better record management -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        if (typeof $.fn.DataTable !== 'undefined') {
            $('#medicalRecordsTable').DataTable({
                "order": [[0, "desc"]],
                "pageLength": 25,
                "language": {
                    "search": "Filter:",
                    "lengthMenu": "Show _MENU_ records per page",
                    "info": "Showing _START_ to _END_ of _TOTAL_ records"
                }
            });
        }
    });
</script>

<?php include '../includes/dentist_footer.php'; ?> 