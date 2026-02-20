<?php
require_once '../config/db.php';
require_once 'header.php';

// Fetch Statistics
// 1. Total bookings today
$today = date('Y-m-d');
$todayStmt = $pdo->prepare("SELECT COUNT(*) FROM appointments WHERE appointment_date = ?");
$todayStmt->execute([$today]);
$todayBookings = $todayStmt->fetchColumn();

// 2. Upcoming bookings (today and future)
$upcomingStmt = $pdo->query("SELECT COUNT(*) FROM appointments WHERE appointment_date >= CURDATE() AND status IN ('Pending', 'Confirmed')");
$upcomingBookings = $upcomingStmt->fetchColumn();

// 3. Total services
$servicesCount = $pdo->query("SELECT COUNT(*) FROM services")->fetchColumn();

// 4. Total completed appointments
$completedStmt = $pdo->query("SELECT COUNT(*) FROM appointments WHERE status = 'Completed'");
$completedBookings = $completedStmt->fetchColumn();

// Fetch Recent Appointments
$recentStmt = $pdo->query("
    SELECT a.*, u.name as user_name, s.service_name 
    FROM appointments a 
    JOIN users u ON a.user_id = u.id 
    JOIN services s ON a.service_id = s.id 
    ORDER BY a.created_at DESC 
    LIMIT 5
");
$recentAppointments = $recentStmt->fetchAll();
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom border-secondary">
    <h1 class="h2">Admin Dashboard</h1>
    <div class="text-secondary small">Welcome, <?php echo $_SESSION['name']; ?></div>
</div>

<!-- Stats Cards -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="glass-card stat-card border-start border-primary border-4">
            <div class="d-flex align-items-center">
                <div class="flex-grow-1">
                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Bookings Today</div>
                    <div class="h5 mb-0 font-weight-bold"><?php echo $todayBookings; ?></div>
                </div>
                <div class="ms-2">
                    <i class="fas fa-calendar-day fa-2x text-primary opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="glass-card stat-card border-start border-warning border-4">
            <div class="d-flex align-items-center">
                <div class="flex-grow-1">
                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Upcoming</div>
                    <div class="h5 mb-0 font-weight-bold"><?php echo $upcomingBookings; ?></div>
                </div>
                <div class="ms-2">
                    <i class="fas fa-clock fa-2x text-warning opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="glass-card stat-card border-start border-info border-4">
            <div class="d-flex align-items-center">
                <div class="flex-grow-1">
                    <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Services</div>
                    <div class="h5 mb-0 font-weight-bold"><?php echo $servicesCount; ?></div>
                </div>
                <div class="ms-2">
                    <i class="fas fa-concierge-bell fa-2x text-info opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="glass-card stat-card border-start border-success border-4">
            <div class="d-flex align-items-center">
                <div class="flex-grow-1">
                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Completed</div>
                    <div class="h5 mb-0 font-weight-bold"><?php echo $completedBookings; ?></div>
                </div>
                <div class="ms-2">
                    <i class="fas fa-check-circle fa-2x text-success opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Appointments Table -->
<div class="glass-card mb-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="mb-0">Recent Bookings</h5>
        <a href="manage_appointments.php" class="btn btn-sm btn-outline-info">View All</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover border-secondary">
            <thead>
                <tr>
                    <th>Customer</th>
                    <th>Service</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($recentAppointments as $app): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($app['user_name']); ?></td>
                        <td><?php echo htmlspecialchars($app['service_name']); ?></td>
                        <td><?php echo $app['appointment_date']; ?></td>
                        <td><?php echo date('h:i A', strtotime($app['time_slot'])); ?></td>
                        <td>
                            <?php
                            $badge = 'warning';
                            if ($app['status'] === 'Confirmed') $badge = 'primary';
                            if ($app['status'] === 'Completed') $badge = 'success';
                            if ($app['status'] === 'Cancelled') $badge = 'danger';
                            ?>
                            <span class="badge bg-<?php echo $badge; ?>"><?php echo $app['status']; ?></span>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($recentAppointments)): ?>
                    <tr>
                        <td colspan="5" class="text-center text-muted">No appointments found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'footer.php'; ?>
