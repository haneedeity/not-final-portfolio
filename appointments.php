<?php
session_start();
require_once '../includes/functions.php';
require_once '../includes/dentist_functions.php';

// Check if user is logged in and is dentist
require_role('dentist');

$page_title = "Manage Appointments";
$is_dentist = true;
$dentist_id = $_SESSION['user_id'];

// Get filter parameters
$date_filter = isset($_GET['date']) ? sanitize_input($_GET['date']) : 'all';
$status_filter = isset($_GET['status']) ? sanitize_input($_GET['status']) : 'all';

// Get appointments based on filters
$appointments = get_dentist_appointments($dentist_id, $date_filter, $status_filter);

// Get flash messages
$flash = get_flash_message();

include '../includes/dentist_header.php';
?>

<div class="container-fluid">
    <div class="row">
        <?php include '../includes/dentist_sidebar.php'; ?>

        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Manage Appointments</h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <a href="dashboard.php" class="btn btn-sm btn-outline-secondary">
                        <i class="fas fa-arrow-left"></i> Back to Dashboard
                    </a>
                </div>
            </div>

            <?php if ($flash): ?>
                <div class="alert alert-<?php echo $flash['type']; ?> alert-dismissible fade show" role="alert">
                    <?php echo $flash['message']; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <!-- Filters -->
            <div class="card mb-4">
                <div class="card-body">
                    <form action="appointments.php" method="GET" class="row g-3">
                        <div class="col-md-5">
                            <label for="date_filter" class="form-label">Date Filter</label>
                            <select name="date" id="date_filter" class="form-select">
                                <option value="all" <?php echo $date_filter == 'all' ? 'selected' : ''; ?>>All Dates</option>
                                <option value="today" <?php echo $date_filter == 'today' ? 'selected' : ''; ?>>Today</option>
                                <option value="week" <?php echo $date_filter == 'week' ? 'selected' : ''; ?>>This Week</option>
                                <option value="month" <?php echo $date_filter == 'month' ? 'selected' : ''; ?>>This Month</option>
                            </select>
                        </div>
                        <div class="col-md-5">
                            <label for="status_filter" class="form-label">Status Filter</label>
                            <select name="status" id="status_filter" class="form-select">
                                <option value="all" <?php echo $status_filter == 'all' ? 'selected' : ''; ?>>All Statuses</option>
                                <option value="pending" <?php echo $status_filter == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                <option value="confirmed" <?php echo $status_filter == 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                                <option value="completed" <?php echo $status_filter == 'completed' ? 'selected' : ''; ?>>Completed</option>
                                <option value="cancelled" <?php echo $status_filter == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                            </select>
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">Apply Filters</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Appointments Table -->
            <div class="card">
                <div class="card-header bg-dentist text-white">
                    <h5 class="card-title mb-0">Appointments</h5>
                </div>
                <div class="card-body">
                    <?php if (count($appointments) > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Date & Time</th>
                                        <th>Patient</th>
                                        <th>Service</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($appointments as $appointment): ?>
                                        <tr>
                                            <td>
                                                <div class="fw-bold"><?php echo date('M d, Y', strtotime($appointment['appointment_date'])); ?></div>
                                                <div class="small text-muted"><?php echo date('h:i A', strtotime($appointment['appointment_time'])); ?></div>
                                            </td>
                                            <td>
                                                <div>
                                                    <div class="fw-bold"><?php echo $appointment['patient_name']; ?></div>
                                                    <div class="small text-muted"><?php echo $appointment['patient_phone']; ?></div>
                                                </div>
                                            </td>
                                            <td><?php echo $appointment['service']; ?></td>
                                            <td>
                                                <span class="badge bg-<?php 
                                                    echo $appointment['status'] == 'pending' ? 'warning' : 
                                                        ($appointment['status'] == 'confirmed' ? 'primary' : 
                                                        ($appointment['status'] == 'completed' ? 'success' : 'danger')); 
                                                ?>">
                                                    <?php echo ucfirst($appointment['status']); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <div class="btn-group">
                                                    <a href="view_appointment.php?id=<?php echo $appointment['id']; ?>" class="btn btn-sm btn-outline-primary" data-bs-toggle="tooltip" title="View Details">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <?php if($appointment['status'] != 'completed' && $appointment['status'] != 'cancelled'): ?>
                                                    <a href="complete_appointment.php?id=<?php echo $appointment['id']; ?>&return=appointments.php" class="btn btn-sm btn-outline-success" data-bs-toggle="tooltip" title="Mark as Completed">
                                                        <i class="fas fa-check"></i>
                                                    </a>
                                                    <?php endif; ?>
                                                    <a href="add_medical_record.php?appointment_id=<?php echo $appointment['id']; ?>&patient_id=<?php echo $appointment['user_id']; ?>" class="btn btn-sm btn-outline-info" data-bs-toggle="tooltip" title="Add Medical Record">
                                                        <i class="fas fa-notes-medical"></i>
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
                            <i class="fas fa-info-circle me-2"></i> No appointments found matching your filters. Try changing your filters or check back later.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>
</div>

<?php include '../includes/dentist_footer.php'; ?> 