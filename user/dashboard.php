<?php
require_once '../config/db.php';
require_once 'header.php';

$user_id = $_SESSION['user_id'];

// Fetch User Stats
$totalStmt = $pdo->prepare("SELECT COUNT(*) FROM appointments WHERE user_id = ?");
$totalStmt->execute([$user_id]);
$totalBookings = $totalStmt->fetchColumn();

$upcomingStmt = $pdo->prepare("SELECT COUNT(*) FROM appointments WHERE user_id = ? AND appointment_date >= CURDATE() AND status IN ('Pending', 'Confirmed')");
$upcomingStmt->execute([$user_id]);
$upcomingBookings = $upcomingStmt->fetchColumn();

// Fetch Recent Bookings
$recentStmt = $pdo->prepare("
    SELECT a.*, s.service_name 
    FROM appointments a 
    JOIN services s ON a.service_id = s.id 
    WHERE a.user_id = ? 
    ORDER BY a.created_at DESC 
    LIMIT 3
");
$recentStmt->execute([$user_id]);
$recentBookings = $recentStmt->fetchAll();

// Available Services Preview
$servicesStmt = $pdo->query("SELECT * FROM services LIMIT 4");
$services = $servicesStmt->fetchAll();
?>

<div class="row align-items-center mb-4">
    <div class="col-lg-8">
        <h2 class="mb-1">Dashboard</h2>
        <p class="text-muted">Manage your appointments and bookings here.</p>
    </div>
    <div class="col-lg-4 text-lg-end">
        <a href="book.php" class="btn btn-primary btn-lg px-4 rounded-pill">
            <i class="fas fa-plus me-2"></i>Book Now
        </a>
    </div>
</div>

<div class="row mb-4">
    <!-- User Quick Stats -->
    <div class="col-md-6 mb-4">
        <div class="glass-card h-100 d-flex align-items-center">
            <div class="stat-icon bg-primary text-white p-3 rounded-circle me-3">
                <i class="fas fa-calendar-check fa-2x"></i>
            </div>
            <div>
                <h4 class="mb-0"><?php echo $totalBookings; ?></h4>
                <p class="text-muted mb-0">Total Bookings</p>
            </div>
        </div>
    </div>
    <div class="col-md-6 mb-4">
        <div class="glass-card h-100 d-flex align-items-center">
            <div class="stat-icon bg-info text-white p-3 rounded-circle me-3">
                <i class="fas fa-clock fa-2x"></i>
            </div>
            <div>
                <h4 class="mb-0"><?php echo $upcomingBookings; ?></h4>
                <p class="text-muted mb-0">Upcoming Appointments</p>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Recent Activity -->
    <div class="col-lg-7 mb-4">
        <div class="glass-card h-100">
            <h5 class="mb-4">Recent Bookings</h5>
            <div class="list-group list-group-flush bg-transparent">
                <?php foreach ($recentBookings as $app): ?>
                    <div class="list-group-item bg-transparent border-secondary px-0 py-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1 text-light"><?php echo htmlspecialchars($app['service_name']); ?></h6>
                                <small class="text-muted">
                                    <i class="fas fa-calendar-alt me-1"></i> <?php echo $app['appointment_date']; ?> 
                                    <i class="fas fa-clock ms-2 me-1"></i> <?php echo date('h:i A', strtotime($app['time_slot'])); ?>
                                </small>
                            </div>
                            <?php
                            $badge = 'warning';
                            if ($app['status'] === 'Confirmed') $badge = 'primary';
                            if ($app['status'] === 'Completed') $badge = 'success';
                            if ($app['status'] === 'Cancelled') $badge = 'danger';
                            ?>
                            <span class="badge bg-<?php echo $badge; ?> rounded-pill px-3"><?php echo $app['status']; ?></span>
                        </div>
                    </div>
                <?php endforeach; ?>
                <?php if (empty($recentBookings)): ?>
                    <div class="text-center py-4">
                        <p class="text-muted mb-0">You haven't booked anything yet.</p>
                        <a href="book.php" class="btn btn-sm btn-link text-info">Book your first slot</a>
                    </div>
                <?php endif; ?>
            </div>
            <div class="text-center mt-3">
                <a href="my_bookings.php" class="btn btn-sm btn-outline-secondary">View All My Bookings</a>
            </div>
        </div>
    </div>

    <!-- Available Services -->
    <div class="col-lg-5 mb-4">
        <div class="glass-card h-100">
            <h5 class="mb-4">Our Services</h5>
            <div class="row g-3">
                <?php foreach ($services as $service): ?>
                    <div class="col-12">
                        <div class="p-3 border border-secondary rounded d-flex justify-content-between align-items-center">
                            <div>
                                <div class="text-info fw-bold"><?php echo htmlspecialchars($service['service_name']); ?></div>
                                <small class="text-muted"><?php echo $service['duration']; ?> min | $<?php echo number_format($service['price'], 2); ?></small>
                            </div>
                            <a href="book.php?service_id=<?php echo $service['id']; ?>" class="btn btn-sm btn-outline-info">
                                Book
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
