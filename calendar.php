<?php
session_start();
require_once '../includes/functions.php';
require_once '../includes/dentist_functions.php';

// Check if user is logged in and is dentist
require_role('dentist');

$page_title = "Appointment Calendar";
$is_dentist = true;
$dentist_id = $_SESSION['user_id'];

// Get current month and year from URL, or use current month
$current_month = isset($_GET['month']) ? intval($_GET['month']) : intval(date('m'));
$current_year = isset($_GET['year']) ? intval($_GET['year']) : intval(date('Y'));

// Make sure month is valid (1-12)
if ($current_month < 1) {
    $current_month = 12;
    $current_year--;
} elseif ($current_month > 12) {
    $current_month = 1;
    $current_year++;
}

// Calculate previous and next month for navigation
$prev_month = $current_month - 1;
$prev_year = $current_year;
if ($prev_month < 1) {
    $prev_month = 12;
    $prev_year--;
}

$next_month = $current_month + 1;
$next_year = $current_year;
if ($next_month > 12) {
    $next_month = 1;
    $next_year++;
}

// Get the first day of the month
$first_day_of_month = mktime(0, 0, 0, $current_month, 1, $current_year);
$number_of_days = date('t', $first_day_of_month);
$date_info = getdate($first_day_of_month);
$month_name = $date_info['month'];
$day_of_week = $date_info['wday']; // 0 for Sunday, 6 for Saturday

// Get all appointments for the current month for this dentist
$sql = "SELECT a.*, u.name as patient_name, u.email as patient_email, u.phone as patient_phone 
        FROM appointments a 
        LEFT JOIN users u ON a.user_id = u.id 
        WHERE a.dentist_id = $dentist_id 
        AND MONTH(a.appointment_date) = $current_month 
        AND YEAR(a.appointment_date) = $current_year 
        ORDER BY a.appointment_date, a.appointment_time";
$result = $conn->query($sql);

// Store appointments by date for easier access
$appointments_by_date = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $date = $row['appointment_date'];
        if (!isset($appointments_by_date[$date])) {
            $appointments_by_date[$date] = [];
        }
        $appointments_by_date[$date][] = $row;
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
                <h1 class="h2">Appointment Calendar</h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <div class="btn-group me-2">
                        <a href="appointments.php" class="btn btn-sm btn-outline-secondary">
                            <i class="fas fa-list"></i> List View
                        </a>
                        <a href="add_appointment.php" class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-plus"></i> New Appointment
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

            <!-- Calendar Navigation -->
            <div class="card mb-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <a href="calendar.php?month=<?php echo $prev_month; ?>&year=<?php echo $prev_year; ?>" class="btn btn-outline-secondary">
                            <i class="fas fa-chevron-left"></i> Previous Month
                        </a>
                        <h3 class="mb-0"><?php echo $month_name . ' ' . $current_year; ?></h3>
                        <a href="calendar.php?month=<?php echo $next_month; ?>&year=<?php echo $next_year; ?>" class="btn btn-outline-secondary">
                            Next Month <i class="fas fa-chevron-right"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Monthly Calendar -->
            <div class="card">
                <div class="card-body p-0">
                    <table class="table table-bordered calendar-table mb-0">
                        <thead>
                            <tr>
                                <th>Sunday</th>
                                <th>Monday</th>
                                <th>Tuesday</th>
                                <th>Wednesday</th>
                                <th>Thursday</th>
                                <th>Friday</th>
                                <th>Saturday</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <?php
                                // Fill in blank cells for days of week before the first day of month
                                for ($i = 0; $i < $day_of_week; $i++) {
                                    echo '<td class="bg-light text-muted"></td>';
                                }

                                // Fill in the days of the month
                                $current_day = 1;
                                $today_date = date('Y-m-d');

                                // Loop through days
                                while ($current_day <= $number_of_days) {
                                    // If we've reached the end of a week, start a new row
                                    if ($day_of_week == 7) {
                                        $day_of_week = 0;
                                        echo '</tr><tr>';
                                    }

                                    // Format the current date
                                    $date = sprintf('%04d-%02d-%02d', $current_year, $current_month, $current_day);
                                    
                                    // Determine if this day is today
                                    $is_today = ($date == $today_date);
                                    $day_class = $is_today ? 'bg-light-blue' : '';
                                    
                                    // Start cell with appropriate class
                                    echo '<td class="' . $day_class . '" style="height: 120px; vertical-align: top;">';
                                    
                                    // Display day number
                                    echo '<div class="d-flex justify-content-between">';
                                    echo '<span class="day-number' . ($is_today ? ' text-primary fw-bold' : '') . '">' . $current_day . '</span>';
                                    
                                    // Add appointment button for each day
                                    echo '<a href="add_appointment.php?date=' . $date . '" class="btn btn-sm btn-link text-success p-0" 
                                          data-bs-toggle="tooltip" title="Add Appointment"><i class="fas fa-plus-circle"></i></a>';
                                    echo '</div>';
                                    
                                    // Display appointments for this day
                                    if (isset($appointments_by_date[$date])) {
                                        echo '<div class="appointment-list">';
                                        
                                        foreach ($appointments_by_date[$date] as $appointment) {
                                            // Determine badge color by status
                                            $status_color = '';
                                            switch ($appointment['status']) {
                                                case 'pending':
                                                    $status_color = 'warning';
                                                    break;
                                                case 'confirmed':
                                                    $status_color = 'primary';
                                                    break;
                                                case 'completed':
                                                    $status_color = 'success';
                                                    break;
                                                case 'cancelled':
                                                    $status_color = 'danger';
                                                    break;
                                                default:
                                                    $status_color = 'secondary';
                                            }
                                            
                                            // Format appointment time
                                            $time = date('h:i A', strtotime($appointment['appointment_time']));
                                            
                                            // Create appointment display
                                            echo '<a href="view_appointment.php?id=' . $appointment['id'] . '" class="calendar-appointment bg-' . $status_color . '-subtle mb-1 d-block text-decoration-none p-1 rounded" 
                                                  title="' . htmlspecialchars($appointment['patient_name']) . ' - ' . htmlspecialchars($appointment['service']) . '">';
                                            echo '<div class="small text-dark fw-bold">' . $time . '</div>';
                                            echo '<div class="small text-truncate">' . htmlspecialchars($appointment['patient_name']) . '</div>';
                                            echo '<div class="small text-truncate">' . htmlspecialchars($appointment['service']) . '</div>';
                                            echo '</a>';
                                        }
                                        
                                        echo '</div>';
                                    }
                                    
                                    echo '</td>';
                                    
                                    // Move to the next day
                                    $current_day++;
                                    $day_of_week++;
                                }

                                // Fill in blank cells for days of week after the last day of month
                                while ($day_of_week < 7) {
                                    echo '<td class="bg-light text-muted"></td>';
                                    $day_of_week++;
                                }
                                ?>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Legend -->
            <div class="card mt-3">
                <div class="card-body">
                    <h5 class="card-title">Status Legend</h5>
                    <div class="d-flex flex-wrap gap-3">
                        <div class="d-flex align-items-center">
                            <div class="bg-warning-subtle p-2 me-2 rounded" style="width: 20px; height: 20px;"></div>
                            <span>Pending</span>
                        </div>
                        <div class="d-flex align-items-center">
                            <div class="bg-primary-subtle p-2 me-2 rounded" style="width: 20px; height: 20px;"></div>
                            <span>Confirmed</span>
                        </div>
                        <div class="d-flex align-items-center">
                            <div class="bg-success-subtle p-2 me-2 rounded" style="width: 20px; height: 20px;"></div>
                            <span>Completed</span>
                        </div>
                        <div class="d-flex align-items-center">
                            <div class="bg-danger-subtle p-2 me-2 rounded" style="width: 20px; height: 20px;"></div>
                            <span>Cancelled</span>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<style>
.calendar-table th {
    background-color: #f8f9fa;
    text-align: center;
}

.calendar-table td {
    width: 14.28%;
    position: relative;
    height: 120px;
    vertical-align: top;
}

.day-number {
    font-size: 1.1rem;
    font-weight: 500;
}

.appointment-list {
    max-height: 85px;
    overflow-y: auto;
    scrollbar-width: thin;
}

.calendar-appointment {
    transition: all 0.2s ease;
    font-size: 0.8rem;
}

.calendar-appointment:hover {
    transform: translateY(-2px);
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.bg-light-blue {
    background-color: rgba(13, 110, 253, 0.05);
}

/* Custom scrollbar for appointment list */
.appointment-list::-webkit-scrollbar {
    width: 4px;
}
.appointment-list::-webkit-scrollbar-track {
    background: #f1f1f1;
}
.appointment-list::-webkit-scrollbar-thumb {
    background: #ccc;
}
.appointment-list::-webkit-scrollbar-thumb:hover {
    background: #999;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl)
    });
});
</script>

<?php include '../includes/dentist_footer.php'; ?> 