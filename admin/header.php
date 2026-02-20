<?php
require_once '../config/auth.php';
checkAuth('admin');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Appointment System</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .sidebar {
            min-height: 100vh;
            background: rgba(0, 0, 0, 0.2);
            backdrop-filter: blur(10px);
            border-right: 1px solid var(--glass-border);
            display: flex;
            flex-direction: column;
        }
        .main-content {
            padding: 2rem;
        }
        .position-sticky {
            flex: 1;
            display: flex;
            flex-direction: column;
        }
        .nav-link.active {
            background: var(--primary-color);
            border-radius: 0.5rem;
            color: white !important;
        }
        .admin-logout-btn {
            background: #e74a3b !important;
            color: white !important;
            font-weight: bold !important;
            border-radius: 50px !important;
            padding: 10px !important;
            margin-top: 20px;
            display: flex !important;
            align-items: center;
            justify-content: center;
            text-decoration: none !important;
        }
        .admin-logout-btn:hover {
            background: #c0392b !important;
            color: white !important;
        }
    </style>
</head>
<body>
    <!-- Mobile Header -->
    <nav class="navbar navbar-dark bg-dark d-md-none border-bottom border-secondary">
        <div class="container-fluid">
            <a class="navbar-brand text-info fw-bold" href="dashboard.php">Admin Panel</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminSidebar">
                <span class="navbar-toggler-icon"></span>
            </button>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav id="adminSidebar" class="col-md-3 col-lg-2 d-md-block sidebar collapse py-4">
                <div class="position-sticky">
                    <h5 class="text-center text-info mb-4 d-none d-md-block">Admin Panel</h5>
                    <ul class="nav flex-column px-3">
                        <li class="nav-item mb-2">
                            <a class="nav-link d-flex align-items-center <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>" href="dashboard.php">
                                <i class="fas fa-home me-2"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item mb-2">
                            <a class="nav-link d-flex align-items-center <?php echo basename($_SERVER['PHP_SELF']) == 'manage_services.php' ? 'active' : ''; ?>" href="manage_services.php">
                                <i class="fas fa-concierge-bell me-2"></i> Services
                            </a>
                        </li>
                        <li class="nav-item mb-2">
                            <a class="nav-link d-flex align-items-center <?php echo basename($_SERVER['PHP_SELF']) == 'manage_appointments.php' ? 'active' : ''; ?>" href="manage_appointments.php">
                                <i class="fas fa-calendar-alt me-2"></i> Appointments
                            </a>
                        </li>
                    </ul>
                    <div class="mt-auto px-3 pb-4">
                        <hr class="border-secondary mb-4">
                        <a href="../logout.php" class="admin-logout-btn shadow-sm">
                            <i class="fas fa-sign-out-alt me-2"></i> Logout
                        </a>
                    </div>
                </div>
            </nav>

            <!-- Main Content Area -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 main-content">
