<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// We don't need to check login here since it's already done in the individual pages
// The variable $unread_messages should be passed from the page that includes this header

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> | C.M. POLICARPIO DENTAL CLINIC</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/styles.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
    <style>
        /* Patient-specific styling overrides */
        .sidebar {
            background-color: #fff;
        }
        .sidebar .nav-link.active {
            background-color: #e3f1ff;
            color: #0d6efd;
        }
        .sidebar .nav-link:hover {
            background-color: #f0f7ff;
            color: #0d6efd;
        }
        .sidebar-heading {
            font-size: .75rem;
            text-transform: uppercase;
            font-weight: 600;
            color: #333;
            padding: 0.5rem 1rem;
            margin-bottom: 0.5rem;
        }
        /* Fix for navbar background */
        .navbar.navbar-top {
            background-color: transparent !important;
            box-shadow: none !important;
        }
    </style>
</head>
<body>
    <header class="navbar navbar-top navbar-expand-md">
        <div class="container-fluid">
            <a class="navbar-brand d-flex align-items-center" href="../index.php">
                <img src="../assets/images/logo.png" alt="C.M. POLICARPIO DENTAL CLINIC Logo" height="40">
                <span class="ms-2 d-none d-lg-inline">C.M. POLICARPIO DENTAL CLINIC</span>
            </a>
            <div class="d-flex align-items-center">
                <div class="dropdown me-3">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-bell"></i>
                        <?php 
                        $unread_count = $conn->query("SELECT COUNT(*) as count FROM messages WHERE receiver_id = {$_SESSION['user_id']} AND is_read = 0")->fetch_assoc()['count'];
                        if ($unread_count > 0):
                        ?>
                        <span class="badge bg-danger rounded-circle position-absolute top-0 start-100 translate-middle"><?php echo $unread_count; ?></span>
                        <?php else: ?>
                        <span class="badge bg-danger rounded-circle position-absolute top-0 start-100 translate-middle">0</span>
                        <?php endif; ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li class="dropdown-header">Notifications</li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="appointments.php">My appointments</a></li>
                        <li><a class="dropdown-item" href="messages.php">New messages</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-center" href="messages.php">See all messages</a></li>
                    </ul>
                </div>
                <div class="dropdown">
                    <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <img src="https://via.placeholder.com/40" class="rounded-circle me-2" width="32" height="32" alt="User">
                        <span><?php echo $_SESSION['user_name']; ?></span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="profile.php"><i class="fas fa-user me-2"></i> Profile</a></li>
                        <li><a class="dropdown-item" href="book_appointment.php"><i class="fas fa-calendar-plus me-2"></i> Book Appointment</a></li>
                        <li><a class="dropdown-item" href="../index.php"><i class="fas fa-home me-2"></i> Website</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="../logout.php"><i class="fas fa-sign-out-alt me-2"></i> Logout</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </header> 