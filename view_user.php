<?php
// Make sure session is started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once '../includes/functions.php';

// Check if user is logged in
if (!is_logged_in()) {
    set_flash_message('error', 'Please login to access this page');
    header('Location: ../login.php');
    exit();
}

// Check if user has the right role
$user_role = get_current_user_role();
if ($user_role !== 'admin') {
    set_flash_message('error', 'You do not have permission to access this page');
    
    // Redirect based on actual role
    switch ($user_role) {
        case 'staff':
            header('Location: ../staff/index.php');
            exit();
            break;
        case 'dentist':
            header('Location: ../dentist/index.php');
            exit();
            break;
        case 'customer':
            header('Location: ../customer/index.php');
            exit();
            break;
        default:
            header('Location: ../index.php');
            exit();
            break;
    }
}

$page_title = "View User";
$is_admin = true;

// Check if user id is provided
if (!isset($_GET['id'])) {
    set_flash_message('error', 'User ID is required');
    header('Location: users.php');
    exit();
}

$user_id = sanitize_input($_GET['id']);

// Get user details
$user = get_user_by_id($user_id);

if (!$user) {
    set_flash_message('error', 'User not found');
    header('Location: users.php');
    exit();
}

// Get user's appointments
$appointments = get_appointments($user_id);

// Check for flash messages
$flash = get_flash_message();

include '../includes/admin_header.php';
?>

<div class="container-fluid">
    <div class="row">
        <?php include '../includes/admin_sidebar.php'; ?>

        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">User Details</h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <div class="btn-group me-2">
                        <?php if($user['role'] !== 'admin' || $_SESSION['user_id'] == $user['id']): ?>
                        <a href="edit_user.php?id=<?php echo $user['id']; ?>" class="btn btn-sm btn-primary">
                            <i class="fas fa-edit"></i> Edit User
                        </a>
                        <?php endif; ?>
                        
                        <?php if($user['role'] !== 'admin' && $user['id'] != $_SESSION['user_id']): ?>
                        <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal">
                            <i class="fas fa-trash"></i> Delete User
                        </button>
                        <?php endif; ?>
                    </div>
                    <a href="users.php" class="btn btn-sm btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back to Users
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
                <div class="col-md-6 mb-4">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0">User Information</h5>
                            <span class="badge bg-<?php 
                                echo $user['role'] == 'admin' ? 'danger' : 
                                    ($user['role'] == 'staff' ? 'primary' : 
                                    ($user['role'] == 'dentist' ? 'success' : 'info')); 
                            ?>">
                                <?php echo ucfirst($user['role']); ?>
                            </span>
                        </div>
                        <div class="card-body">
                            <div class="mb-3 d-flex justify-content-center">
                                <img src="<?php echo $user['profile_image'] ? '../uploads/profiles/' . $user['profile_image'] : 'https://via.placeholder.com/150'; ?>" 
                                    alt="<?php echo $user['name']; ?>" class="rounded-circle" style="width: 150px; height: 150px; object-fit: cover;">
                            </div>
                            <table class="table">
                                <tr>
                                    <th style="width: 150px;">Name</th>
                                    <td><?php echo $user['name']; ?></td>
                                </tr>
                                <tr>
                                    <th>Email</th>
                                    <td><?php echo $user['email']; ?></td>
                                </tr>
                                <tr>
                                    <th>Phone</th>
                                    <td><?php echo $user['phone'] ? $user['phone'] : 'N/A'; ?></td>
                                </tr>
                                <tr>
                                    <th>Address</th>
                                    <td><?php echo $user['address'] ? $user['address'] : 'N/A'; ?></td>
                                </tr>
                                <tr>
                                    <th>Joined</th>
                                    <td><?php echo format_date($user['created_at']); ?></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 mb-4">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Activity Summary</h5>
                        </div>
                        <div class="card-body">
                            <div class="row mb-4">
                                <div class="col-6">
                                    <div class="border rounded p-3 text-center">
                                        <h3 class="mb-0"><?php echo count($appointments); ?></h3>
                                        <p class="text-muted mb-0">Total Appointments</p>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="border rounded p-3 text-center">
                                        <h3 class="mb-0"><?php 
                                            $completed = 0;
                                            foreach($appointments as $appointment) {
                                                if ($appointment['status'] == 'completed') {
                                                    $completed++;
                                                }
                                            }
                                            echo $completed;
                                        ?></h3>
                                        <p class="text-muted mb-0">Completed Appointments</p>
                                    </div>
                                </div>
                            </div>
                            
                            <?php if($user['role'] == 'customer'): ?>
                            <div class="mb-3">
                                <h6>Actions</h6>
                                <div class="d-flex gap-2">
                                    <a href="process_add_appointment.php?user_id=<?php echo $user['id']; ?>" class="btn btn-primary">
                                        <i class="fas fa-calendar-plus"></i> Schedule Appointment
                                    </a>
                                    <a href="send_message.php?user_id=<?php echo $user['id']; ?>" class="btn btn-info text-white">
                                        <i class="fas fa-envelope"></i> Send Message
                                    </a>
                                </div>
                            </div>
                            <?php endif; ?>

                            <?php if($user['role'] == 'dentist'): ?>
                            <div class="mb-3">
                                <h6>Performance</h6>
                                <p>
                                    <strong>Appointments Handled:</strong> <?php 
                                        $sql = "SELECT COUNT(*) as count FROM appointments WHERE dentist_id = $user_id";
                                        $result = $conn->query($sql);
                                        $handled = $result->fetch_assoc()['count'];
                                        echo $handled;
                                    ?><br>
                                    <strong>Completion Rate:</strong> <?php
                                        $sql = "SELECT COUNT(*) as count FROM appointments WHERE dentist_id = $user_id AND status = 'completed'";
                                        $result = $conn->query($sql);
                                        $completed = $result->fetch_assoc()['count'];
                                        echo $handled > 0 ? round(($completed / $handled) * 100) . '%' : '0%';
                                    ?>
                                </p>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Appointments History -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">Appointment History</h5>
                </div>
                <div class="card-body">
                    <?php if(count($appointments) > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Service</th>
                                    <th>Date & Time</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($appointments as $appointment): ?>
                                <tr>
                                    <td><?php echo $appointment['id']; ?></td>
                                    <td><?php echo $appointment['service']; ?></td>
                                    <td>
                                        <?php echo format_date($appointment['appointment_date']); ?><br>
                                        <span class="badge bg-secondary"><?php echo format_time($appointment['appointment_time']); ?></span>
                                    </td>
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
                                        <a href="appointments.php?id=<?php echo $appointment['id']; ?>" class="btn btn-sm btn-info text-white">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php else: ?>
                    <p class="text-center">No appointments found for this user.</p>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>
</div>

<!-- Delete User Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirm Deletion</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete user <strong><?php echo $user['name']; ?></strong>?</p>
                <p class="text-danger">This action will delete all data associated with this user, including appointments, messages, and medical records. This action cannot be undone.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <a href="delete_user.php?id=<?php echo $user['id']; ?>" class="btn btn-danger">Delete User</a>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/admin_footer.php'; ?> 