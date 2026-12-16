<?php
require_once 'includes/functions.php';

$page_title = "Login";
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
?>

<main>
    <section style="padding: 80px 0;">
        <div class="set-container">
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <h2 class="card-title text-center mb-4">Login</h2>
                            
                            <?php if ($flash): ?>
                                <div class="alert alert-<?php echo $flash['type']; ?>" role="alert">
                                    <?php echo $flash['message']; ?>
                                </div>
                            <?php endif; ?>

                            <form action="process_login.php" method="POST">
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email address</label>
                                    <input type="email" class="form-control" id="email" name="email" required>
                                </div>
                                <div class="mb-3">
                                    <label for="password" class="form-label">Password</label>
                                    <input type="password" class="form-control" id="password" name="password" required>
                                </div>
                                <div class="d-grid gap-2">
                                    <button type="submit" class="btn btn-primary">Login</button>
                                    <a href="register.php" class="btn btn-outline-secondary">Don't have an account? Register</a>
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