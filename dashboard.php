<?php
session_start();
require_once '../includes/functions.php';
require_once '../includes/dentist_functions.php';

// Check if user is logged in and is dentist
require_role('dentist');

$page_title = "Dentist Dashboard";
$is_dentist = true;
$dentist_id = $_SESSION['user_id'];

// Get counts for dashboard using new functions
$today_appointments = count_dentist_appointments($dentist_id, 'today');
$week_appointments = count_dentist_appointments($dentist_id, 'week');
$completed_appointments = count_dentist_appointments($dentist_id, 'all', 'completed');
$total_patients = count_dentist_patients($dentist_id);

// Get today's appointments
$today_appointments_data = get_dentist_appointments($dentist_id, 'today');

// Get recent messages
$recent_messages = get_dentist_messages($dentist_id, false, 5);

include '../includes/dentist_header.php';
?>

<?php include '../includes/dentist_sidebar.php'; ?>

<main>
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Dentist Dashboard</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <div class="btn-group me-2">
                <a href="appointments.php" class="btn btn-sm btn-outline-secondary">
                    <i class="fas fa-calendar-check"></i> All Appointments
                </a>
                <a href="patients.php" class="btn btn-sm btn-outline-secondary">
                    <i class="fas fa-users"></i> Patient Records
                </a>
            </div>
        </div>
    </div>

    <!-- Dashboard Cards -->
    <div class="row">
        <div class="col-md-3 mb-4">
            <div class="card text-white bg-primary">
                <div class="card-body">
                    <h5 class="card-title">Today's Appointments</h5>
                    <p class="card-text display-6"><?php echo $today_appointments; ?></p>
                    <a href="appointments.php?date=today" class="text-white">View All <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card text-white bg-success">
                <div class="card-body">
                    <h5 class="card-title">This Week</h5>
                    <p class="card-text display-6"><?php echo $week_appointments; ?></p>
                    <a href="appointments.php?date=week" class="text-white">View All <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card text-white bg-info">
                <div class="card-body">
                    <h5 class="card-title">Completed</h5>
                    <p class="card-text display-6"><?php echo $completed_appointments; ?></p>
                    <a href="appointments.php?status=completed" class="text-white">View All <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card text-white bg-warning">
                <div class="card-body">
                    <h5 class="card-title">Total Patients</h5>
                    <p class="card-text display-6"><?php echo $total_patients; ?></p>
                    <a href="patients.php" class="text-white">View All <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </div>

    <!-- Today's Appointments -->
    <div class="row mt-4">
        <div class="col-md-8 mb-4">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Today's Appointments</h5>
                    <a href="appointments.php?date=today" class="btn btn-sm btn-primary">View All</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Time</th>
                                    <th>Patient</th>
                                    <th>Service</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(!empty($today_appointments_data)): ?>
                                    <?php foreach($today_appointments_data as $appointment): ?>
                                    <tr>
                                        <td><?php echo date('h:i A', strtotime($appointment['appointment_time'])); ?></td>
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
                                                <a href="view_appointment.php?id=<?php echo $appointment['id']; ?>" class="btn btn-sm btn-outline-primary" data-bs-toggle="tooltip" title="View">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <?php if($appointment['status'] != 'completed' && $appointment['status'] != 'cancelled'): ?>
                                                <a href="complete_appointment.php?id=<?php echo $appointment['id']; ?>" class="btn btn-sm btn-outline-success" data-bs-toggle="tooltip" title="Mark as Completed">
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
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" class="text-center">No appointments scheduled for today</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Messages -->
        <div class="col-md-4 mb-4">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Recent Messages</h5>
                    <a href="messages.php" class="btn btn-sm btn-primary">View All</a>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush">
                        <?php if(!empty($recent_messages)): ?>
                            <?php foreach($recent_messages as $message): ?>
                            <a href="view_message.php?id=<?php echo $message['id']; ?>" class="list-group-item list-group-item-action py-3 <?php echo $message['is_read'] ? '' : 'bg-light'; ?>">
                                <div class="d-flex w-100 justify-content-between">
                                    <h6 class="mb-1"><?php echo $message['subject']; ?></h6>
                                    <small class="text-muted"><?php echo time_elapsed_string($message['created_at']); ?></small>
                                </div>
                                <p class="mb-1 text-truncate"><?php echo $message['message']; ?></p>
                                <small>From: <?php echo $message['sender_name']; ?></small>
                                <?php if(!$message['is_read']): ?>
                                    <span class="badge bg-danger float-end">New</span>
                                <?php endif; ?>
                            </a>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="text-center py-3">
                                <p class="mb-0">No recent messages</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Action Buttons -->
    <div class="row mt-4 mb-5">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex flex-wrap gap-2">
                        <a href="add_medical_record.php" class="btn btn-primary">
                            <i class="fas fa-notes-medical me-2"></i> Add Medical Record
                        </a>
                        <a href="compose_message.php" class="btn btn-success">
                            <i class="fas fa-paper-plane me-2"></i> Send Message
                        </a>
                        <a href="patient_search.php" class="btn btn-info text-white">
                            <i class="fas fa-search me-2"></i> Find Patient
                        </a>
                        <a href="../logout.php" class="btn btn-danger">
                            <i class="fas fa-sign-out-alt me-2"></i> Logout
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include '../includes/dentist_footer.php'; ?> 