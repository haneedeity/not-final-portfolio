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

$page_title = "Manage Users";
$is_admin = true;

// Handle search and filter
$search = isset($_GET['search']) ? sanitize_input($_GET['search']) : '';
$role_filter = isset($_GET['role']) ? sanitize_input($_GET['role']) : '';

// Prepare query
$where_clauses = [];
if (!empty($search)) {
    $search = $conn->real_escape_string($search);
    $where_clauses[] = "(name LIKE '%$search%' OR email LIKE '%$search%')";
}

if (!empty($role_filter)) {
    $role_filter = $conn->real_escape_string($role_filter);
    $where_clauses[] = "role = '$role_filter'";
}

$where_sql = empty($where_clauses) ? "" : "WHERE " . implode(" AND ", $where_clauses);

// Get users
$sql = "SELECT * FROM users $where_sql ORDER BY name";
$users = $conn->query($sql);

// Check for flash messages
$flash = get_flash_message();

include '../includes/admin_header.php';
?>

<?php include '../includes/admin_sidebar.php'; ?>

<main>
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Manage Users</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="add_user.php" class="btn btn-sm btn-success">
                <i class="fas fa-user-plus"></i> Add New User
            </a>
        </div>
    </div>

    <?php if ($flash): ?>
        <div class="alert alert-<?php echo $flash['type']; ?> alert-dismissible fade show" role="alert">
            <?php echo $flash['message']; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <!-- Search and Filter -->
    <div class="card mb-4">
        <div class="card-body">
            <form action="" method="GET" class="row g-3">
                <div class="col-md-4">
                    <div class="input-group">
                        <input type="text" class="form-control" placeholder="Search name or email" name="search" value="<?php echo $search; ?>">
                        <button class="btn btn-outline-secondary" type="submit">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>
                <div class="col-md-3">
                    <select name="role" class="form-select" onchange="this.form.submit()">
                        <option value="">All Roles</option>
                        <option value="admin" <?php echo $role_filter == 'admin' ? 'selected' : ''; ?>>Admin</option>
                        <option value="staff" <?php echo $role_filter == 'staff' ? 'selected' : ''; ?>>Staff</option>
                        <option value="dentist" <?php echo $role_filter == 'dentist' ? 'selected' : ''; ?>>Dentist</option>
                        <option value="customer" <?php echo $role_filter == 'customer' ? 'selected' : ''; ?>>Customer</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <a href="users.php" class="btn btn-outline-secondary w-100">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Users Table -->
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Role</th>
                            <th>Joined</th>
                            <th>
                                <span title="Create, Read, Update, Delete operations" data-bs-toggle="tooltip">CRUD Actions</span>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if($users->num_rows > 0): ?>
                            <?php while($user = $users->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $user['name']; ?></td>
                                <td><?php echo $user['email']; ?></td>
                                <td><?php echo $user['phone'] ? $user['phone'] : 'N/A'; ?></td>
                                <td>
                                    <span class="badge bg-<?php 
                                        echo $user['role'] == 'admin' ? 'danger' : 
                                            ($user['role'] == 'staff' ? 'primary' : 
                                            ($user['role'] == 'dentist' ? 'success' : 'info')); 
                                    ?>">
                                        <?php echo ucfirst($user['role']); ?>
                                    </span>
                                </td>
                                <td><?php echo date('M d, Y', strtotime($user['created_at'])); ?></td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <!-- View (Read) Button -->
                                        <a href="view_user.php?id=<?php echo $user['id']; ?>" class="btn btn-sm btn-info text-white" title="View User Details">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        
                                        <!-- Edit (Update) Button -->
                                        <a href="edit_user.php?id=<?php echo $user['id']; ?>" class="btn btn-sm btn-warning text-dark" title="Edit User">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        
                                        <!-- Delete Button - Disabled for admin users -->
                                        <?php if($user['role'] !== 'admin'): ?>
                                        <button type="button" class="btn btn-sm btn-danger" title="Delete User" 
                                            data-bs-toggle="modal" data-bs-target="#deleteModal<?php echo $user['id']; ?>">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                        <?php else: ?>
                                        <button type="button" class="btn btn-sm btn-danger" title="Admin users cannot be deleted" disabled>
                                            <i class="fas fa-trash"></i>
                                        </button>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center">No users found</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Delete Modals - Moved outside the table -->
    <?php if($users->num_rows > 0): ?>
        <?php $users->data_seek(0); // Reset result pointer ?>
        <?php while($user = $users->fetch_assoc()): ?>
            <?php if($user['role'] !== 'admin'): ?>
            <div class="modal fade" id="deleteModal<?php echo $user['id']; ?>" tabindex="-1" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header bg-danger text-white">
                            <h5 class="modal-title">Confirm Delete</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <p>Are you sure you want to delete the user <strong><?php echo $user['name']; ?></strong>?</p>
                            <p class="text-danger"><i class="fas fa-exclamation-triangle me-2"></i> This action cannot be undone.</p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <a href="delete_user.php?id=<?php echo $user['id']; ?>" class="btn btn-danger">Delete User</a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        <?php endwhile; ?>
    <?php endif; ?>
</main>

<?php include '../includes/admin_footer.php'; ?>

<script>
// Initialize tooltips and modal behavior
document.addEventListener('DOMContentLoaded', function() {
    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
    
    // Improve modal behavior
    var deleteModals = document.querySelectorAll('.modal');
    deleteModals.forEach(function(modal) {
        modal.addEventListener('shown.bs.modal', function() {
            // Ensure only one modal is showing
            deleteModals.forEach(function(otherModal) {
                if (otherModal !== modal && bootstrap.Modal.getInstance(otherModal)) {
                    bootstrap.Modal.getInstance(otherModal).hide();
                }
            });
        });
        
        // Properly dispose of modal when hidden to prevent memory leaks
        modal.addEventListener('hidden.bs.modal', function() {
            // Optional: do any cleanup needed
        });
    });
});
</script> 