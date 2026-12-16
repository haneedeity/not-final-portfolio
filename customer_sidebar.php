<?php
// Get unread messages count
$unread_messages_count = 0; // Initialize with default value
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $sql = "SELECT COUNT(*) as unread FROM messages WHERE receiver_id = '$user_id' AND is_read = 0";
    
    // Only run the query if the messages table exists
    if ($conn->query("SHOW TABLES LIKE 'messages'")->num_rows > 0) {
        $result = $conn->query($sql);
        if ($result && $result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $unread_messages_count = $row['unread'];
        }
    }
}
?>

<div class="sidebar">
    <div class="py-2">
        <div class="sidebar-heading">MAIN</div>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>" href="dashboard.php">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'appointments.php' || basename($_SERVER['PHP_SELF']) == 'view_appointment.php' ? 'active' : ''; ?>" href="appointments.php">
                    <i class="fas fa-calendar-check"></i> My Appointments
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'medical_records.php' || basename($_SERVER['PHP_SELF']) == 'view_medical_record.php' ? 'active' : ''; ?>" href="medical_records.php">
                    <i class="fas fa-notes-medical"></i> Medical Records
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'messages.php' || basename($_SERVER['PHP_SELF']) == 'view_message.php' ? 'active' : ''; ?>" href="messages.php">
                    <i class="fas fa-envelope"></i> Messages
                    <?php if ($unread_messages_count > 0): ?>
                    <span class="badge rounded-pill bg-danger ms-2"><?php echo $unread_messages_count; ?></span>
                    <?php endif; ?>
                </a>
            </li>
        </ul>

        <div class="sidebar-heading">SERVICES</div>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'book_appointment.php' ? 'active' : ''; ?>" href="book_appointment.php">
                    <i class="fas fa-calendar-plus"></i> Book Appointment
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'services.php' ? 'active' : ''; ?>" href="services.php">
                    <i class="fas fa-tooth"></i> View Services
                </a>
            </li>
        </ul>
        
        <div class="sidebar-heading">SETTINGS</div>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'profile.php' ? 'active' : ''; ?>" href="profile.php">
                    <i class="fas fa-user"></i> My Profile
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="../index.php">
                    <i class="fas fa-home"></i> Back to Home
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="../logout.php">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </li>
        </ul>
    </div>
</div> 