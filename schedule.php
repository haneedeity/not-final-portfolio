<?php
session_start();
require_once '../includes/functions.php';
require_once '../includes/dentist_functions.php';

// Check if user is logged in and is dentist
require_role('dentist');

$page_title = "My Schedule";
$is_dentist = true;
$dentist_id = $_SESSION['user_id'];

// Get date filter
$date_filter = isset($_GET['date']) ? sanitize_input($_GET['date']) : 'week';
if (!in_array($date_filter, ['today', 'week', 'month'])) {
    $date_filter = 'week';
}

// Get schedule
$schedule = get_dentist_schedule($dentist_id, $date_filter);

// Get filter display text
$filter_text = $date_filter == 'today' ? "Today's" : ($date_filter == 'week' ? "This Week's" : "This Month's");

// Get flash messages
$flash = get_flash_message();

include '../includes/dentist_header.php';
?>

<div class="container-fluid">
    <div class="row">
        <?php include '../includes/dentist_sidebar.php'; ?>

        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">My Schedule</h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <div class="btn-group me-2">
                        <a href="schedule.php?date=today" class="btn btn-sm btn-<?php echo $date_filter == 'today' ? 'primary' : 'outline-secondary'; ?>">
                            Today
                        </a>
                        <a href="schedule.php?date=week" class="btn btn-sm btn-<?php echo $date_filter == 'week' ? 'primary' : 'outline-secondary'; ?>">
                            This Week
                        </a>
                        <a href="schedule.php?date=month" class="btn btn-sm btn-<?php echo $date_filter == 'month' ? 'primary' : 'outline-secondary'; ?>">
                            This Month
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

            <!-- Schedule Calendar -->
            <div class="card">
                <div class="card-header bg-dentist text-white">
                    <h5 class="card-title mb-0"><?php echo $filter_text; ?> Schedule</h5>
                </div>
                <div class="card-body">
                    <?php if (!empty($schedule)): ?>
                        <?php if ($date_filter == 'today'): ?>
                            <!-- Today's Schedule (List View) -->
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
                                        <?php foreach($schedule as $appointment): ?>
                                        <tr>
                                            <td><?php echo date('h:i A', strtotime($appointment['appointment_time'])); ?></td>
                                            <td>
                                                <a href="view_patient.php?id=<?php echo $appointment['patient_id']; ?>"><?php echo $appointment['patient_name']; ?></a>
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
                                                    <a href="view_appointment.php?id=<?php echo $appointment['id']; ?>" class="btn btn-sm btn-outline-primary">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <?php if($appointment['status'] != 'completed' && $appointment['status'] != 'cancelled'): ?>
                                                    <a href="complete_appointment.php?id=<?php echo $appointment['id']; ?>&return=schedule.php?date=today" class="btn btn-sm btn-outline-success">
                                                        <i class="fas fa-check"></i>
                                                    </a>
                                                    <?php endif; ?>
                                                    <a href="add_medical_record.php?appointment_id=<?php echo $appointment['id']; ?>&patient_id=<?php echo $appointment['patient_id']; ?>" class="btn btn-sm btn-outline-info">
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
                            <!-- Week/Month Schedule (Grouped by Date) -->
                            <?php
                            // Group appointments by date
                            $grouped_schedule = [];
                            foreach ($schedule as $appointment) {
                                $date = $appointment['appointment_date'];
                                if (!isset($grouped_schedule[$date])) {
                                    $grouped_schedule[$date] = [];
                                }
                                $grouped_schedule[$date][] = $appointment;
                            }
                            
                            // Sort dates
                            ksort($grouped_schedule);
                            ?>
                            
                            <div class="accordion" id="scheduleAccordion">
                                <?php foreach ($grouped_schedule as $date => $appointments): ?>
                                <?php 
                                $date_formatted = date('l, F d, Y', strtotime($date));
                                $date_id = 'date_' . str_replace('-', '_', $date);
                                $is_today = $date == date('Y-m-d');
                                ?>
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="heading_<?php echo $date_id; ?>">
                                        <button class="accordion-button <?php echo $is_today ? '' : 'collapsed'; ?>" type="button" data-bs-toggle="collapse" data-bs-target="#collapse_<?php echo $date_id; ?>" aria-expanded="<?php echo $is_today ? 'true' : 'false'; ?>" aria-controls="collapse_<?php echo $date_id; ?>">
                                            <div class="d-flex justify-content-between align-items-center w-100">
                                                <span class="<?php echo $is_today ? 'text-primary fw-bold' : ''; ?>">
                                                    <?php echo $date_formatted; ?>
                                                    <?php echo $is_today ? '<span class="badge bg-primary ms-2">Today</span>' : ''; ?>
                                                </span>
                                                <span class="badge bg-info text-white"><?php echo count($appointments); ?> appointments</span>
                                            </div>
                                        </button>
                                    </h2>
                                    <div id="collapse_<?php echo $date_id; ?>" class="accordion-collapse collapse <?php echo $is_today ? 'show' : ''; ?>" aria-labelledby="heading_<?php echo $date_id; ?>" data-bs-parent="#scheduleAccordion">
                                        <div class="accordion-body">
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
                                                        <?php 
                                                        // Sort appointments by time
                                                        usort($appointments, function($a, $b) {
                                                            return strtotime($a['appointment_time']) - strtotime($b['appointment_time']);
                                                        });
                                                        ?>
                                                        <?php foreach($appointments as $appointment): ?>
                                                        <tr>
                                                            <td><?php echo date('h:i A', strtotime($appointment['appointment_time'])); ?></td>
                                                            <td>
                                                                <a href="view_patient.php?id=<?php echo $appointment['patient_id']; ?>"><?php echo $appointment['patient_name']; ?></a>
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
                                                                    <a href="view_appointment.php?id=<?php echo $appointment['id']; ?>" class="btn btn-sm btn-outline-primary">
                                                                        <i class="fas fa-eye"></i>
                                                                    </a>
                                                                    <?php if($appointment['status'] != 'completed' && $appointment['status'] != 'cancelled'): ?>
                                                                    <a href="complete_appointment.php?id=<?php echo $appointment['id']; ?>&return=schedule.php?date=<?php echo $date_filter; ?>" class="btn btn-sm btn-outline-success">
                                                                        <i class="fas fa-check"></i>
                                                                    </a>
                                                                    <?php endif; ?>
                                                                    <a href="add_medical_record.php?appointment_id=<?php echo $appointment['id']; ?>&patient_id=<?php echo $appointment['patient_id']; ?>" class="btn btn-sm btn-outline-info">
                                                                        <i class="fas fa-notes-medical"></i>
                                                                    </a>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <?php endforeach; ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    <?php else: ?>
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i> No appointments scheduled for this time period.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>
</div>

<?php include '../includes/dentist_footer.php'; ?> 