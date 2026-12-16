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

$page_title = "Archived Appointments";
$is_staff = true;

// Handle filter and search
$date_filter = isset($_GET['date']) ? sanitize_input($_GET['date']) : '';
$search = isset($_GET['search']) ? sanitize_input($_GET['search']) : '';

// Prepare query for archived appointments only
$where_clauses = ["a.is_archived = 1"];

if (!empty($date_filter)) {
    $date_filter = $conn->real_escape_string($date_filter);
    $where_clauses[] = "a.appointment_date = '$date_filter'";
}

if (!empty($search)) {
    $search = $conn->real_escape_string($search);
    $where_clauses[] = "(u.name LIKE '%$search%' OR u.email LIKE '%$search%' OR a.service LIKE '%$search%')";
}

$where_sql = "WHERE " . implode(" AND ", $where_clauses);

// Get archived appointments with user details
$sql = "SELECT a.*, u.name as user_name, u.email as user_email, u.phone as user_phone, 
        d.name as dentist_name 
        FROM appointments a 
        LEFT JOIN users u ON a.user_id = u.id 
        LEFT JOIN users d ON a.dentist_id = d.id 
        $where_sql 
        ORDER BY a.appointment_date DESC, a.appointment_time DESC";

$appointments = $conn->query($sql);

// Get dentists for reference
$dentists = get_all_users('dentist');

// Check for flash messages
$flash = get_flash_message();

include '../includes/staff_header.php';
?>

<div class="container-fluid">
    <div class="row">
        <?php include '../includes/staff_sidebar.php'; ?>

        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Archived Appointments</h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <a href="appointments.php" class="btn btn-sm btn-outline-secondary me-2">
                        <i class="fas fa-arrow-left"></i> Back to Active Appointments
                    </a>
                    <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteAllModal">
                        <i class="fas fa-trash-alt"></i> Delete All Archives
                    </button>
                </div>
            </div>

            <?php if ($flash): ?>
                <div class="alert alert-<?php echo $flash['type']; ?> alert-dismissible fade show" role="alert">
                    <?php echo $flash['message']; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <!-- Filter and Search -->
            <div class="card mb-4">
                <div class="card-body">
                    <form action="" method="GET" class="row g-3">
                        <div class="col-md-5">
                            <div class="input-group">
                                <input type="text" class="form-control" placeholder="Search patient or service" name="search" value="<?php echo $search; ?>">
                                <button class="btn btn-outline-secondary" type="submit">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <input type="date" class="form-control" name="date" value="<?php echo $date_filter; ?>" onchange="this.form.submit()">
                        </div>
                        <div class="col-md-3">
                            <a href="archived_appointments.php" class="btn btn-outline-secondary w-100">Reset</a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Count -->
            <div class="alert alert-secondary">
                <strong>Total Archived Appointments:</strong> <?php echo count_archived_appointments(); ?>
            </div>

            <!-- Archived Appointments Table -->
            <div class="card">
                <div class="card-header bg-secondary text-white">
                    <h5 class="card-title mb-0">Archived Appointments</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Patient</th>
                                    <th>Service</th>
                                    <th>Date & Time</th>
                                    <th>Dentist</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if($appointments && $appointments->num_rows > 0): ?>
                                    <?php while($appointment = $appointments->fetch_assoc()): ?>
                                    <tr class="bg-light">
                                        <td>
                                            <strong><?php echo $appointment['user_name']; ?></strong>
                                            <div class="small text-muted"><?php echo $appointment['user_email']; ?></div>
                                            <div class="small text-muted"><?php echo $appointment['user_phone']; ?></div>
                                        </td>
                                        <td><?php echo $appointment['service']; ?></td>
                                        <td>
                                            <?php echo format_date($appointment['appointment_date']); ?><br>
                                            <span class="badge bg-secondary"><?php echo format_time($appointment['appointment_time']); ?></span>
                                        </td>
                                        <td><?php echo $appointment['dentist_name'] ? $appointment['dentist_name'] : 'Not Assigned'; ?></td>
                                        <td>
                                            <span class="badge bg-<?php 
                                                echo $appointment['status'] == 'pending' ? 'warning' : 
                                                    ($appointment['status'] == 'confirmed' ? 'primary' : 
                                                    ($appointment['status'] == 'completed' ? 'success' : 'danger')); 
                                            ?>">
                                                <?php echo ucfirst($appointment['status']); ?>
                                            </span>
                                            <span class="badge bg-secondary">Archived</span>
                                        </td>
                                        <td>
                                            <div class="d-flex gap-1">
                                                <button type="button" class="btn btn-sm btn-info text-white" title="View Details" 
                                                    data-bs-toggle="modal" data-bs-target="#viewAppointmentModal<?php echo $appointment['id']; ?>">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                
                                                <a href="restore_appointment.php?id=<?php echo $appointment['id']; ?>" 
                                                   class="btn btn-sm btn-success" title="Restore Appointment" 
                                                   onclick="return confirm('Are you sure you want to restore this appointment to active status?');">
                                                    <i class="fas fa-undo"></i>
                                                </a>
                                                
                                                <button type="button" class="btn btn-sm btn-primary" title="Send Message" 
                                                    data-bs-toggle="modal" data-bs-target="#messageModal<?php echo $appointment['id']; ?>">
                                                    <i class="fas fa-envelope"></i>
                                                </button>
                                                
                                                <button type="button" class="btn btn-sm btn-danger" title="Delete Permanently" 
                                                    data-bs-toggle="modal" data-bs-target="#deleteModal<?php echo $appointment['id']; ?>">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </div>

                                            <!-- View Modal -->
                                            <div class="modal fade" id="viewAppointmentModal<?php echo $appointment['id']; ?>" tabindex="-1" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
                                                <div class="modal-dialog modal-dialog-centered">
                                                    <div class="modal-content">
                                                        <div class="modal-header bg-secondary text-white">
                                                            <h5 class="modal-title">Archived Appointment Details</h5>
                                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <div class="mb-3">
                                                                <h6>Patient Information</h6>
                                                                <p>
                                                                    <strong>Name:</strong> <?php echo $appointment['user_name']; ?><br>
                                                                    <strong>Email:</strong> <?php echo $appointment['user_email']; ?><br>
                                                                    <strong>Phone:</strong> <?php echo $appointment['user_phone']; ?><br>
                                                                </p>
                                                            </div>
                                                            <div class="mb-3">
                                                                <h6>Appointment Details</h6>
                                                                <p>
                                                                    <strong>Service:</strong> <?php echo $appointment['service']; ?><br>
                                                                    <strong>Date:</strong> <?php echo format_date($appointment['appointment_date']); ?><br>
                                                                    <strong>Time:</strong> <?php echo format_time($appointment['appointment_time']); ?><br>
                                                                    <strong>Dentist:</strong> <?php echo $appointment['dentist_name'] ? $appointment['dentist_name'] : 'Not Assigned'; ?><br>
                                                                    <strong>Status:</strong> 
                                                                    <span class="badge bg-<?php 
                                                                        echo $appointment['status'] == 'pending' ? 'warning' : 
                                                                            ($appointment['status'] == 'confirmed' ? 'primary' : 
                                                                            ($appointment['status'] == 'completed' ? 'success' : 'danger')); 
                                                                    ?>">
                                                                        <?php echo ucfirst($appointment['status']); ?>
                                                                    </span>
                                                                    <span class="badge bg-secondary">Archived</span>
                                                                </p>
                                                            </div>
                                                            <?php if($appointment['notes']): ?>
                                                            <div class="mb-3">
                                                                <h6>Notes</h6>
                                                                <p><?php echo $appointment['notes']; ?></p>
                                                            </div>
                                                            <?php endif; ?>
                                                            
                                                            <!-- Action Buttons -->
                                                            <div class="mb-3">
                                                                <h6>Actions</h6>
                                                                <div class="d-flex gap-2">
                                                                    <a href="restore_appointment.php?id=<?php echo $appointment['id']; ?>" 
                                                                       class="btn btn-success" 
                                                                       onclick="return confirm('Are you sure you want to restore this appointment to active status?');">
                                                                        <i class="fas fa-undo me-1"></i> Restore to Active
                                                                    </a>
                                                                    
                                                                    <button type="button" class="btn btn-danger" 
                                                                        data-bs-dismiss="modal"
                                                                        data-bs-toggle="modal" 
                                                                        data-bs-target="#deleteModal<?php echo $appointment['id']; ?>">
                                                                        <i class="fas fa-trash-alt me-1"></i> Delete Permanently
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <!-- Delete Modal -->
                                            <div class="modal fade" id="deleteModal<?php echo $appointment['id']; ?>" tabindex="-1" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
                                                <div class="modal-dialog modal-dialog-centered">
                                                    <div class="modal-content">
                                                        <div class="modal-header bg-danger text-white">
                                                            <h5 class="modal-title">Confirm Permanent Deletion</h5>
                                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <div class="alert alert-warning">
                                                                <i class="fas fa-exclamation-triangle me-2"></i> Warning: This action cannot be undone!
                                                            </div>
                                                            <p>Are you sure you want to <strong>permanently delete</strong> this appointment? This will remove all records of this appointment from the system.</p>
                                                            <p><strong>Appointment details:</strong></p>
                                                            <ul>
                                                                <li>Patient: <?php echo $appointment['user_name']; ?></li>
                                                                <li>Service: <?php echo $appointment['service']; ?></li>
                                                                <li>Date: <?php echo format_date($appointment['appointment_date']); ?></li>
                                                                <li>Time: <?php echo format_time($appointment['appointment_time']); ?></li>
                                                            </ul>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                            <a href="delete_appointment.php?id=<?php echo $appointment['id']; ?>&permanent=true" class="btn btn-danger">Delete Permanently</a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <!-- Message Modal -->
                                            <div class="modal fade" id="messageModal<?php echo $appointment['id']; ?>" tabindex="-1" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
                                                <div class="modal-dialog modal-dialog-centered">
                                                    <div class="modal-content">
                                                        <form action="send_message.php" method="POST">
                                                            <input type="hidden" name="appointment_id" value="<?php echo $appointment['id']; ?>">
                                                            <input type="hidden" name="patient_id" value="<?php echo $appointment['user_id']; ?>">
                                                            <input type="hidden" name="patient_name" value="<?php echo $appointment['user_name']; ?>">
                                                            <input type="hidden" name="patient_email" value="<?php echo $appointment['user_email']; ?>">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title">Send Message to Patient</h5>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <div class="mb-3">
                                                                    <label class="form-label">To: <?php echo $appointment['user_name']; ?> (<?php echo $appointment['user_email']; ?>)</label>
                                                                </div>
                                                                <div class="mb-3">
                                                                    <label for="subject<?php echo $appointment['id']; ?>" class="form-label">Subject <span class="text-danger">*</span></label>
                                                                    <input type="text" class="form-control" id="subject<?php echo $appointment['id']; ?>" name="subject" required>
                                                                </div>
                                                                <div class="mb-3">
                                                                    <label for="message<?php echo $appointment['id']; ?>" class="form-label">Message <span class="text-danger">*</span></label>
                                                                    <textarea class="form-control" id="message<?php echo $appointment['id']; ?>" name="message" rows="6" required></textarea>
                                                                </div>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                                <button type="submit" class="btn btn-primary">Send Message</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6" class="text-center">No archived appointments found</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<!-- Delete All Archives Modal -->
<div class="modal fade" id="deleteAllModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Confirm Delete All Archived Appointments</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle me-2"></i> <strong>WARNING:</strong> This action cannot be undone!
                </div>
                <p>Are you sure you want to <strong>permanently delete ALL archived appointments</strong>? This will remove all records of these appointments from the system.</p>
                <p>Total archived appointments: <strong><?php echo count_archived_appointments(); ?></strong></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <a href="delete_all_archives.php" class="btn btn-danger">Delete All Archives</a>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/staff_footer.php'; ?> 