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
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
        }
        .sidebar {
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            z-index: 100;
            padding: 48px 0 0;
            box-shadow: inset -1px 0 0 rgba(0, 0, 0, .1);
            background-color: #fff;
        }
        .sidebar-heading {
            font-size: .75rem;
            text-transform: uppercase;
            font-weight: 600;
            color: #333;
            padding: 0.5rem 1rem;
            margin-bottom: 0.5rem;
        }
        .sidebar .nav-link {
            color: #495057;
            padding: 0.75rem 1rem;
            margin-bottom: 0.125rem;
            border-left: 4px solid transparent;
        }
        .sidebar .nav-link:hover {
            color: #27ae60;
            background-color: #eefff7;
            border-left-color: #27ae60;
        }
        .sidebar .nav-link.active {
            color: #27ae60;
            background-color: #daf5e9;
            border-left-color: #27ae60;
        }
        .sidebar .nav-link i {
            margin-right: 10px;
        }
        .navbar-brand {
            padding-top: .75rem;
            padding-bottom: .75rem;
            background-color: rgba(0, 0, 0, .25);
            box-shadow: inset -1px 0 0 rgba(0, 0, 0, .25);
            font-weight: 700;
        }
        .navbar .navbar-toggler {
            top: .25rem;
            right: 1rem;
        }
        main {
            padding-top: 1.5rem;
        }
        .card {
            border-radius: 10px;
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
            margin-bottom: 20px;
        }
        .card-header {
            background-color: rgba(0, 0, 0, 0.03);
            border-bottom: 1px solid rgba(0, 0, 0, 0.125);
        }
        .card-title {
            margin-bottom: 0;
            color: #333;
        }
        @media (max-width: 767.98px) {
            .sidebar {
                position: static;
                height: auto;
                padding-top: 0;
            }
            .sidebar-sticky {
                height: auto;
            }
        }
        .navbar-toggler {
            border: none;
            background-color: transparent;
        }
        .navbar-toggler:focus {
            box-shadow: none;
        }
        /* Dentist-specific styling */
        .bg-dentist {
            background-color: #27ae60 !important;
        }
        .btn-dentist {
            background-color: #27ae60;
            color: white;
        }
        .btn-dentist:hover {
            background-color: #219d55;
            color: white;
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
                        <li><a class="dropdown-item" href="appointments.php?date=today">Today's appointments</a></li>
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
                        <li><a class="dropdown-item" href="schedule.php"><i class="fas fa-clock me-2"></i> My Schedule</a></li>
                        <li><a class="dropdown-item" href="../index.php"><i class="fas fa-home me-2"></i> Website</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="../logout.php"><i class="fas fa-sign-out-alt me-2"></i> Logout</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </header>
</body>
</html> 