<?php
require_once 'includes/functions.php';

$page_title = "Register";
include 'includes/header.php';

// If user is already logged in, redirect to appropriate dashboard
if (is_logged_in()) {
    $role = get_current_user_role();
    switch ($role) {
        case 'admin':
            redirect('admin/index.php');
            break;
        case 'staff':
            redirect('staff/index.php');
            break;
        case 'dentist':
            redirect('dentist/index.php');
            break;
        case 'customer':
            redirect('customer/index.php');
            break;
        default:
            redirect('index.php');
            break;
    }
}

// Check for flash messages
$flash = get_flash_message();

// Get any previous form data if available
$form_data = isset($_SESSION['form_data']) ? $_SESSION['form_data'] : [];
// Clear saved form data
unset($_SESSION['form_data']);
?>

<main>
    <section style="padding: 80px 0;">
        <div class="set-container">
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <h2 class="card-title text-center mb-4">Create an Account</h2>
                            
                            <?php if ($flash): ?>
                                <div class="alert alert-<?php echo $flash['type']; ?>" role="alert">
                                    <?php echo $flash['message']; ?>
                                </div>
                            <?php endif; ?>

                            <form action="process_register.php" method="POST">
                                <div class="mb-3">
                                    <label for="name" class="form-label">Full Name</label>
                                    <input type="text" class="form-control" id="name" name="name" value="<?php echo isset($form_data['name']) ? htmlspecialchars($form_data['name']) : ''; ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email address</label>
                                    <input type="email" class="form-control" id="email" name="email" value="<?php echo isset($form_data['email']) ? htmlspecialchars($form_data['email']) : ''; ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label for="phone" class="form-label">Phone Number</label>
                                    <input type="tel" class="form-control" id="phone" name="phone" value="<?php echo isset($form_data['phone']) ? htmlspecialchars($form_data['phone']) : ''; ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label for="address" class="form-label">Address</label>
                                    <textarea class="form-control" id="address" name="address" rows="3"><?php echo isset($form_data['address']) ? htmlspecialchars($form_data['address']) : ''; ?></textarea>
                                </div>
                                <div class="mb-3">
                                    <label for="password" class="form-label">Password</label>
                                    <input type="password" class="form-control" id="password" name="password" required>
                                </div>
                                <div class="mb-3">
                                    <label for="confirm_password" class="form-label">Confirm Password</label>
                                    <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                                </div>
                                <div class="d-grid gap-2">
                                    <button type="submit" class="btn btn-primary">Register</button>
                                    <a href="login.php" class="btn btn-outline-secondary">Already have an account? Login</a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>