<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>C.M. POLICARPIO DENTAL CLINIC | <?php echo isset($page_title) ? $page_title : 'Home'; ?></title>
    <link rel="stylesheet" href="<?php echo isset($is_admin) ? '../' : ''; ?>assets/css/styles.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        @media (max-width: 768px) {
            .top-bar {
                display: none;
            }
            header .set-container {
                flex-direction: column;
                align-items: center;
            }
            nav ul {
                padding: 0;
                margin-top: 15px;
                flex-direction: column;
                align-items: center;
            }
            nav ul li {
                margin: 5px 0;
            }
            .social-icons {
                display: none;
            }
            .user-dropdown {
                margin-top: 10px;
            }
        }
        .user-dropdown {
            position: relative;
            display: inline-block;
        }
        .dropdown-content {
            display: none;
            position: absolute;
            right: 0;
            background-color: #f9f9f9;
            min-width: 200px;
            box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
            z-index: 1;
            border-radius: 5px;
        }
        .dropdown-content a {
            color: black;
            padding: 12px 16px;
            text-decoration: none;
            display: block;
            text-align: left;
        }
        .dropdown-content a:hover {
            background-color: #f1f1f1;
        }
        .dropdown-divider {
            border-top: 1px solid #e9ecef;
            margin: 0;
        }
        .user-dropdown:hover .dropdown-content {
            display: block;
        }
        .user-button {
            display: flex;
            align-items: center;
            cursor: pointer;
            padding: 5px 10px;
            border-radius: 20px;
            background-color: var(--primary-color);
            color: white;
        }
        .user-button .user-icon {
            margin-right: 8px;
        }
    </style>
</head>
<body>
    <!-- Top Contact Bar -->
    <div class="top-bar">
        <div class="set-container">
            <div class="contact-info">
                <div>
                    <strong>Contact Us:</strong> <a href="tel:1234567890">(123) 456-7890</a> &nbsp;&nbsp;
                    <strong>Email Us:</strong> <a href="mailto:info@cmpolicarpioentalclinic.com">info@cmpolicarpiodentalclinic</a>
                </div>
                <div class="social-icons">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
        </div>
    </div>

    <header>
        <div class="set-container">
            <a href="<?php echo isset($is_admin) ? '../' : ''; ?>index.php">
                <img src="<?php echo isset($is_admin) ? '../' : ''; ?>assets/images/logo.png" alt="C.M. POLICARPIO DENTAL CLINIC Logo" class="logo-image">
            </a>
            <nav>
                <ul>
                    <li><a class="text-default" href="<?php echo isset($is_admin) ? '../' : ''; ?>index.php">Home</a></li>
                    <li><a class="text-default" href="<?php echo isset($is_admin) ? '../' : ''; ?>about.php">About</a></li>
                    <li>
                        <a class="text-default <?php echo basename($_SERVER['PHP_SELF']) == 'services.php' ? 'active' : ''; ?>" href="<?php echo isset($is_admin) ? '../' : ''; ?>services.php">Services</a>
                    </li>
                    <li><a class="text-default <?php echo basename($_SERVER['PHP_SELF']) == 'gallery.php' ? 'active' : ''; ?>" href="<?php echo isset($is_admin) ? '../' : ''; ?>gallery.php">Smile Gallery</a></li>
                    
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <li class="user-dropdown">
                            <div class="user-button">
                                <i class="fas fa-user user-icon"></i>
                                <?php echo $_SESSION['user_name']; ?>
                                <i class="fas fa-chevron-down ms-2"></i>
                            </div>
                            <div class="dropdown-content">
                                <?php if($_SESSION['user_role'] == 'admin'): ?>
                                    <a href="<?php echo isset($is_admin) ? '' : 'admin/'; ?>index.php"><i class="fas fa-tachometer-alt me-2"></i> Admin Dashboard</a>
                                <?php elseif($_SESSION['user_role'] == 'staff'): ?>
                                    <a href="<?php echo isset($is_admin) ? '' : 'staff/'; ?>index.php"><i class="fas fa-tachometer-alt me-2"></i> Staff Dashboard</a>
                                <?php elseif($_SESSION['user_role'] == 'dentist'): ?>
                                    <a href="<?php echo isset($is_admin) ? '' : 'dentist/'; ?>index.php"><i class="fas fa-tachometer-alt me-2"></i> Dentist Dashboard</a>
                                <?php else: ?>
                                    <a href="<?php echo isset($is_admin) ? '../' : ''; ?>customer/index.php"><i class="fas fa-user me-2"></i> My Profile</a>
                                    <a href="<?php echo isset($is_admin) ? '../' : ''; ?>customer/appointments.php"><i class="fas fa-calendar-check me-2"></i> My Appointments</a>
                                    <a href="<?php echo isset($is_admin) ? '../' : ''; ?>customer/messages.php"><i class="fas fa-envelope me-2"></i> My Messages</a>
                                <?php endif; ?>
                                <div class="dropdown-divider"></div>
                                <a href="<?php echo isset($is_admin) ? '../' : ''; ?>logout.php"><i class="fas fa-sign-out-alt me-2"></i> Logout</a>
                            </div>
                        </li>
                    <?php else: ?>
                        <li><a href="<?php echo isset($is_admin) ? '../' : ''; ?>login.php" class="form-buttons">Login</a></li>
                        <li><a href="<?php echo isset($is_admin) ? '../' : ''; ?>register.php" class="form-buttons">Register</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header> 