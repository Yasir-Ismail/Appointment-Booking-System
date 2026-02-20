<?php
require_once '../config/db.php';
require_once 'header.php';

$user_id = $_SESSION['user_id'];
$success = '';
$error = '';

// Handle Cancellation
if (isset($_GET['cancel_id'])) {
    $cancel_id = intval($_GET['cancel_id']);
    
    // Check if appointment belongs to user and is in a cancellable state (Pending/Confirmed)
    $stmt = $pdo->prepare("SELECT status FROM appointments WHERE id = ? AND user_id = ?");
    $stmt->execute([$cancel_id, $user_id]);
    $app = $stmt->fetch();
    
    if ($app) {
        if ($app['status'] === 'Pending' || $app['status'] === 'Confirmed') {
            $update = $pdo->prepare("UPDATE appointments SET status = 'Cancelled' WHERE id = ?");
            if ($update->execute([$cancel_id])) {
                $success = "Appointment cancelled successfully.";
            }
        } else {
            $error = "Only Pending or Confirmed appointments can be cancelled.";
        }
    } else {
        $error = "Appointment not found.";
    }
}

// Fetch All My Bookings
$stmt = $pdo->prepare("
    SELECT a.*, s.service_name, s.duration, s.price 
    FROM appointments a 
    JOIN services s ON a.service_id = s.id 
    WHERE a.user_id = ? 
    ORDER BY a.appointment_date DESC, a.time_slot DESC
");
$stmt->execute([$user_id]);
$bookings = $stmt->fetchAll();
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3">
    <h1 class="h2">My Bookings</h1>
    <a href="book.php" class="btn btn-primary rounded-pill">
        <i class="fas fa-plus me-2"></i>New Booking
    </a>
</div>

<?php if ($success): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?php echo $success; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<?php if ($error): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <?php echo $error; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<div class="glass-card">
    <div class="table-responsive">
        <table class="table table-hover border-secondary">
            <thead>
                <tr>
                    <th>Service</th>
                    <th>Duration</th>
                    <th>Price</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($bookings as $book): ?>
                    <tr>
                        <td class="fw-bold"><?php echo htmlspecialchars($book['service_name']); ?></td>
                        <td><?php echo $book['duration']; ?> min</td>
                        <td>$<?php echo number_format($book['price'], 2); ?></td>
                        <td><?php echo $book['appointment_date']; ?></td>
                        <td><?php echo date('h:i A', strtotime($book['time_slot'])); ?></td>
                        <td>
                            <?php
                            $badge = 'warning';
                            if ($book['status'] === 'Confirmed') $badge = 'primary';
                            if ($book['status'] === 'Completed') $badge = 'success';
                            if ($book['status'] === 'Cancelled') $badge = 'danger';
                            ?>
                            <span class="badge bg-<?php echo $badge; ?> px-3 rounded-pill"><?php echo $book['status']; ?></span>
                        </td>
                        <td>
                            <?php if ($book['status'] === 'Pending' || $book['status'] === 'Confirmed'): ?>
                                <a href="my_bookings.php?cancel_id=<?php echo $book['id']; ?>" 
                                   class="btn btn-sm btn-outline-danger"
                                   onclick="return confirm('Are you sure you want to cancel this booking?')">
                                    Cancel
                                </a>
                            <?php else: ?>
                                <span class="text-muted small">No action</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($bookings)): ?>
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="fas fa-calendar-times fa-3x mb-3 opacity-25"></i>
                            <p>You have no booking history.</p>
                            <a href="book.php" class="btn btn-primary btn-sm">Start Booking</a>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'footer.php'; ?>
