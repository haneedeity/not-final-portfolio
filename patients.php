<?php
session_start();
require_once '../includes/functions.php';
require_once '../includes/dentist_functions.php';

// Check if user is logged in and is dentist
require_role('dentist');

$page_title = "Manage Patients";
$is_dentist = true;
$dentist_id = $_SESSION['user_id'];

// Get patients for this dentist
$patients = get_dentist_patients($dentist_id);

// Get flash messages
$flash = get_flash_message();

include '../includes/dentist_header.php';
?>

<div class="container-fluid">
    <div class="row">
        <?php include '../includes/dentist_sidebar.php'; ?>

        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Manage Patients</h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <div class="btn-group me-2">
                        <a href="dashboard.php" class="btn btn-sm btn-outline-secondary">
                            <i class="fas fa-arrow-left"></i> Back to Dashboard
                        </a>
                        <a href="patient_search.php" class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-search"></i> Search Patients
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

            <!-- Patients Table -->
            <div class="card">
                <div class="card-header bg-dentist text-white">
                    <h5 class="card-title mb-0">Your Patients</h5>
                </div>
                <div class="card-body">
                    <?php if (count($patients) > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-hover" id="patientsTable">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Contact Information</th>
                                        <th>Last Visit</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($patients as $patient): ?>
                                        <tr>
                                            <td><?php echo $patient['name']; ?></td>
                                            <td>
                                                <div><?php echo $patient['email']; ?></div>
                                                <div><?php echo $patient['phone']; ?></div>
                                            </td>
                                            <td>
                                                <?php if ($patient['last_visit']): ?>
                                                    <?php echo date('M d, Y', strtotime($patient['last_visit'])); ?>
                                                <?php else: ?>
                                                    <span class="text-muted">No previous visits</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <div class="btn-group">
                                                    <a href="view_patient.php?id=<?php echo $patient['id']; ?>" class="btn btn-sm btn-primary" title="View Patient Details">
                                                        <i class="fas fa-user"></i> View
                                                    </a>
                                                    <a href="medical_records.php?patient_id=<?php echo $patient['id']; ?>" class="btn btn-sm btn-info text-white" title="View Medical Records">
                                                        <i class="fas fa-notes-medical"></i> Records
                                                    </a>
                                                    <a href="add_medical_record.php?patient_id=<?php echo $patient['id']; ?>" class="btn btn-sm btn-success" title="Add New Medical Record">
                                                        <i class="fas fa-plus"></i> Add Record
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i> You don't have any patients yet. Patients will appear here after they book appointments with you.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>
</div>

<!-- Add DataTable for better patient management -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        if (typeof $.fn.DataTable !== 'undefined') {
            $('#patientsTable').DataTable({
                "order": [[0, "asc"]],
                "pageLength": 25,
                "language": {
                    "search": "Filter:",
                    "lengthMenu": "Show _MENU_ patients per page",
                    "info": "Showing _START_ to _END_ of _TOTAL_ patients"
                }
            });
        }
    });
</script>

<?php include '../includes/dentist_footer.php'; ?> 