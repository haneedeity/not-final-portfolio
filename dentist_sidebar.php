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
                <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'appointments.php' || basename($_SERVER['PHP_SELF']) == 'view_appointment.php' || basename($_SERVER['PHP_SELF']) == 'add_appointment.php' || basename($_SERVER['PHP_SELF']) == 'edit_appointment.php' ? 'active' : ''; ?>" href="appointments.php">
                    <i class="fas fa-calendar-check"></i>
                    <span class="ms-2">Appointments</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'calendar.php' ? 'active' : ''; ?>" href="calendar.php">
                    <i class="fas fa-calendar-alt"></i>
                    <span class="ms-2">Calendar</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'patients.php' || basename($_SERVER['PHP_SELF']) == 'view_patient.php' ? 'active' : ''; ?>" href="patients.php">
                    <i class="fas fa-users"></i> Patients
                </a>
            </li>
           
        </ul>

        <div class="sidebar-heading">COMMUNICATION</div>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'messages.php' || basename($_SERVER['PHP_SELF']) == 'view_message.php' ? 'active' : ''; ?>" href="messages.php">
                    <i class="fas fa-envelope"></i> Messages
                    <?php 
                    $unread_count = $conn->query("SELECT COUNT(*) as count FROM messages WHERE receiver_id = {$_SESSION['user_id']} AND is_read = 0")->fetch_assoc()['count'];
                    if ($unread_count > 0):
                    ?>
                    <span class="badge rounded-pill bg-danger ms-2"><?php echo $unread_count; ?></span>
                    <?php endif; ?>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'compose_message.php' ? 'active' : ''; ?>" href="compose_message.php">
                    <i class="fas fa-paper-plane"></i> Send Message
                </a>
            </li>
        </ul>
        
        <div class="sidebar-heading">TOOLS</div>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'schedule.php' ? 'active' : ''; ?>" href="schedule.php">
                    <i class="fas fa-clock"></i> My Schedule
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'patient_search.php' ? 'active' : ''; ?>" href="patient_search.php">
                    <i class="fas fa-search"></i> Patient Search
                </a>
            </li>
        </ul>
        
        <div class="sidebar-heading">SETTINGS</div>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'profile.php' ? 'active' : ''; ?>" href="profile.php">
                    <i class="fas fa-user-cog"></i> Profile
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