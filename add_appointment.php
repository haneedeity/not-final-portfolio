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

// Get all patients and dentists 
$customers = get_all_users('customer');
$dentists = get_all_users('dentist');
$services = get_services();

$page_title = "Add New Appointment";
$is_staff = true;

include '../includes/staff_header.php';
?>

<div class="container-fluid">
    <div class="row">
        <?php include '../includes/staff_sidebar.php'; ?>

        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="appointments.php">Appointments</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Add Appointment</li>
                </ol>
            </nav>

            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Schedule New Appointment</h1>
                <a href="appointments.php" class="btn btn-sm btn-outline-secondary">
                    <i class="fas fa-arrow-left"></i> Back to Appointments
                </a>
            </div>

            <?php $flash = get_flash_message(); ?>
            <?php if ($flash): ?>
                <div class="alert alert-<?php echo $flash['type']; ?> alert-dismissible fade show" role="alert">
                    <?php echo $flash['message']; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <div class="card mb-4">
                <div class="card-body">
                    <form action="process_add_appointment.php" method="POST">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="customer" class="form-label">Select Patient <span class="text-danger">*</span></label>
                                <select class="form-select" id="customer" name="user_id" required>
                                    <option value="">Select Patient</option>
                                    <?php foreach($customers as $customer): ?>
                                    <option value="<?php echo $customer['id']; ?>">
                                        <?php echo $customer['name']; ?> (<?php echo $customer['email']; ?>)
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="service" class="form-label">Service <span class="text-danger">*</span></label>
                                <select class="form-select" id="service" name="service" required>
                                    <option value="">Select Service</option>
                                    <?php foreach($services as $service): ?>
                                    <option value="<?php echo $service['name']; ?>">
                                        <?php echo $service['name']; ?> - $<?php echo number_format($service['price'], 2); ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="appointment_date" class="form-label">Date <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="appointment_date" name="appointment_date" required>
                            </div>
                            <div class="col-md-6">
                                <label for="appointment_time" class="form-label">Time <span class="text-danger">*</span></label>
                                <input type="time" class="form-control" id="appointment_time" name="appointment_time" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="dentist" class="form-label">Assign to Dentist</label>
                            <select class="form-select" id="dentist" name="dentist_id">
                                <option value="">Select Dentist</option>
                                <?php foreach($dentists as $dentist): ?>
                                <option value="<?php echo $dentist['id']; ?>"><?php echo $dentist['name']; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="notes" class="form-label">Notes</label>
                            <textarea class="form-control" id="notes" name="notes" rows="4"></textarea>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="appointments.php" class="btn btn-outline-secondary">Cancel</a>
                            <button type="submit" class="btn btn-primary">Schedule Appointment</button>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
</div>

<?php include '../includes/staff_footer.php'; ?> 