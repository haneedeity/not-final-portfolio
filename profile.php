<?php
session_start();
require_once '../includes/functions.php';
require_once '../includes/dentist_functions.php';

// Check if user is logged in and is dentist
require_role('dentist');

$page_title = "My Profile";
$is_dentist = true;
$dentist_id = $_SESSION['user_id'];

// Get dentist details
$sql = "SELECT * FROM users WHERE id = $dentist_id AND role = 'dentist'";
$result = $conn->query($sql);

if (!$result || $result->num_rows == 0) {
    set_flash_message('error', 'Unable to retrieve your profile information');
    header('Location: dashboard.php');
    exit();
}

$dentist = $result->fetch_assoc();

// Process form submission for updating profile
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = isset($_POST['name']) ? sanitize_input($_POST['name']) : '';
    $email = isset($_POST['email']) ? sanitize_input($_POST['email']) : '';
    $phone = isset($_POST['phone']) ? sanitize_input($_POST['phone']) : '';
    $address = isset($_POST['address']) ? sanitize_input($_POST['address']) : '';
    $bio = isset($_POST['bio']) ? sanitize_input($_POST['bio']) : '';
    $current_password = isset($_POST['current_password']) ? $_POST['current_password'] : '';
    $new_password = isset($_POST['new_password']) ? $_POST['new_password'] : '';
    $confirm_password = isset($_POST['confirm_password']) ? $_POST['confirm_password'] : '';
    
    // Validate required fields
    if (empty($name) || empty($email) || empty($phone)) {
        set_flash_message('error', 'Name, email, and phone are required fields');
    } 
    // Validate email format
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        set_flash_message('error', 'Please enter a valid email address');
    }
    // Check if email is already used by another user
    elseif ($email != $dentist['email']) {
        $check_email_sql = "SELECT id FROM users WHERE email = '$email' AND id != $dentist_id";
        $check_result = $conn->query($check_email_sql);
        if ($check_result && $check_result->num_rows > 0) {
            set_flash_message('error', 'Email address is already in use by another user');
        }
    }
    // Update profile information
    else {
        $update_fields = [
            "name = '$name'",
            "email = '$email'",
            "phone = '$phone'",
            "address = '$address'",
            "updated_at = NOW()"
        ];
        
        // Handle password change if requested
        if (!empty($current_password) && !empty($new_password)) {
            // Verify current password
            if (!password_verify($current_password, $dentist['password'])) {
                set_flash_message('error', 'Current password is incorrect');
            }
            // Validate new password
            elseif (strlen($new_password) < 6) {
                set_flash_message('error', 'New password must be at least 6 characters long');
            }
            // Confirm new password
            elseif ($new_password != $confirm_password) {
                set_flash_message('error', 'New password and confirmation do not match');
            }
            // Update password
            else {
                $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                $update_fields[] = "password = '$hashed_password'";
            }
        }
        
        // Only proceed with update if no password errors occurred
        if (!isset($_SESSION['flash']) || $_SESSION['flash']['type'] != 'error') {
            $update_sql = "UPDATE users SET " . implode(", ", $update_fields) . " WHERE id = $dentist_id";
            
            if ($conn->query($update_sql)) {
                set_flash_message('success', 'Profile updated successfully');
                
                // Update session information
                $_SESSION['user_name'] = $name;
                $_SESSION['user_email'] = $email;
                
                // Refresh page to show updated info
                header("Location: profile.php");
                exit();
            } else {
                set_flash_message('error', 'Failed to update profile. Please try again. ' . $conn->error);
            }
        }
    }
}

// Get flash messages
$flash = get_flash_message();

include '../includes/dentist_header.php';
?>

<div class="container-fluid">
    <div class="row">
        <?php include '../includes/dentist_sidebar.php'; ?>

        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">My Profile</h1>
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

            <div class="row">
                <div class="col-md-4">
                    <!-- Profile Information -->
                    <div class="card mb-4">
                        <div class="card-header bg-dentist text-white">
                            <h5 class="card-title mb-0">Profile Information</h5>
                        </div>
                        <div class="card-body">
                            <div class="text-center mb-4">
                                <div class="avatar avatar-xl rounded-circle bg-primary text-white d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 120px; height: 120px;">
                                    <span class="display-4"><?php echo substr($dentist['name'], 0, 1); ?></span>
                                </div>
                                <h4><?php echo $dentist['name']; ?></h4>
                                <p class="text-muted mb-0">Dentist</p>
                            </div>
                            
                            <div class="dentist-details">
                                <div class="mb-3">
                                    <h6 class="text-muted mb-1">Email Address</h6>
                                    <p class="mb-0"><i class="fas fa-envelope me-2 text-dentist"></i> <?php echo $dentist['email']; ?></p>
                                </div>
                                <div class="mb-3">
                                    <h6 class="text-muted mb-1">Phone Number</h6>
                                    <p class="mb-0"><i class="fas fa-phone me-2 text-dentist"></i> <?php echo $dentist['phone']; ?></p>
                                </div>
                                <?php if(!empty($dentist['address'])): ?>
                                <div class="mb-3">
                                    <h6 class="text-muted mb-1">Address</h6>
                                    <p class="mb-0"><i class="fas fa-map-marker-alt me-2 text-dentist"></i> <?php echo $dentist['address']; ?></p>
                                </div>
                                <?php endif; ?>
                                <div class="mb-3">
                                    <h6 class="text-muted mb-1">Member Since</h6>
                                    <p class="mb-0">
                                        <i class="fas fa-calendar-alt me-2 text-dentist"></i> 
                                        <?php echo date('F d, Y', strtotime($dentist['created_at'])); ?>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Account Actions -->
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Account Actions</h5>
                        </div>
                        <div class="card-body">
                            <div class="d-grid gap-2">
                                <a href="#password-tab" class="btn btn-outline-primary" data-bs-toggle="tab" role="tab" aria-controls="password-tab" aria-selected="false" id="password-tab-trigger">
                                    <i class="fas fa-key me-2"></i> Change Password
                                </a>
                                <a href="../logout.php" class="btn btn-outline-danger">
                                    <i class="fas fa-sign-out-alt me-2"></i> Logout
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-8">
                    <!-- Profile Edit Form -->
                    <div class="card">
                        <div class="card-header">
                            <ul class="nav nav-tabs card-header-tabs" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" id="profile-tab" data-bs-toggle="tab" data-bs-target="#profile" type="button" role="tab" aria-controls="profile" aria-selected="true">Edit Profile</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="password-tab" data-bs-toggle="tab" data-bs-target="#password" type="button" role="tab" aria-controls="password" aria-selected="false">Change Password</button>
                                </li>
                            </ul>
                        </div>
                        <div class="card-body">
                            <div class="tab-content">
                                <!-- Profile Tab -->
                                <div class="tab-pane fade show active" id="profile" role="tabpanel" aria-labelledby="profile-tab">
                                    <form action="profile.php" method="POST">
                                        <div class="mb-3">
                                            <label for="name" class="form-label">Full Name <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" id="name" name="name" value="<?php echo $dentist['name']; ?>" required>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label for="email" class="form-label">Email Address <span class="text-danger">*</span></label>
                                            <input type="email" class="form-control" id="email" name="email" value="<?php echo $dentist['email']; ?>" required>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label for="phone" class="form-label">Phone Number <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" id="phone" name="phone" value="<?php echo $dentist['phone']; ?>" required>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label for="address" class="form-label">Address</label>
                                            <textarea class="form-control" id="address" name="address" rows="2"><?php echo $dentist['address']; ?></textarea>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label for="bio" class="form-label">Bio/Professional Summary</label>
                                            <textarea class="form-control" id="bio" name="bio" rows="4"><?php echo $dentist['bio'] ?? ''; ?></textarea>
                                            <div class="form-text">A brief description of your professional background, specialties, and qualifications.</div>
                                        </div>
                                        
                                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                            <button type="reset" class="btn btn-outline-secondary">Reset</button>
                                            <button type="submit" class="btn btn-primary">
                                                <i class="fas fa-save me-2"></i> Update Profile
                                            </button>
                                        </div>
                                    </form>
                                </div>
                                
                                <!-- Password Tab -->
                                <div class="tab-pane fade" id="password" role="tabpanel" aria-labelledby="password-tab">
                                    <form action="profile.php" method="POST">
                                        <!-- Keep the profile data in hidden fields to avoid losing it when switching tabs -->
                                        <input type="hidden" name="name" value="<?php echo $dentist['name']; ?>">
                                        <input type="hidden" name="email" value="<?php echo $dentist['email']; ?>">
                                        <input type="hidden" name="phone" value="<?php echo $dentist['phone']; ?>">
                                        <input type="hidden" name="address" value="<?php echo $dentist['address']; ?>">
                                        <input type="hidden" name="bio" value="<?php echo $dentist['bio'] ?? ''; ?>">
                                        
                                        <div class="mb-3">
                                            <label for="current_password" class="form-label">Current Password <span class="text-danger">*</span></label>
                                            <input type="password" class="form-control" id="current_password" name="current_password" required>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label for="new_password" class="form-label">New Password <span class="text-danger">*</span></label>
                                            <input type="password" class="form-control" id="new_password" name="new_password" minlength="6" required>
                                            <div class="form-text">Password must be at least 6 characters long.</div>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label for="confirm_password" class="form-label">Confirm New Password <span class="text-danger">*</span></label>
                                            <input type="password" class="form-control" id="confirm_password" name="confirm_password" minlength="6" required>
                                        </div>
                                        
                                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                            <button type="reset" class="btn btn-outline-secondary">Reset</button>
                                            <button type="submit" class="btn btn-primary">
                                                <i class="fas fa-key me-2"></i> Change Password
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<script>
    // Handle the tab change from the account actions button
    document.addEventListener('DOMContentLoaded', function() {
        const passwordTabTrigger = document.getElementById('password-tab-trigger');
        if (passwordTabTrigger) {
            passwordTabTrigger.addEventListener('click', function(e) {
                e.preventDefault();
                const passwordTab = document.getElementById('password-tab');
                if (passwordTab) {
                    passwordTab.click();
                }
            });
        }
    });
</script>

<?php include '../includes/dentist_footer.php'; ?> 