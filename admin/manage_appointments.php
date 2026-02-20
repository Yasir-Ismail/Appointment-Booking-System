<?php
require_once '../config/db.php';
require_once 'header.php';

$success = '';
$error = '';

// Handle Status Update
if (isset($_POST['update_status'])) {
    $appointment_id = intval($_POST['appointment_id']);
    $new_status = $_POST['status'];
    $current_status = $_POST['current_status'];

    // Business Logic Rules:
    // 1. Completed cannot be edited
    // 2. Cancelled cannot be confirmed
    if ($current_status === 'Completed') {
        $error = "Completed appointments cannot be modified.";
    } elseif ($current_status === 'Cancelled' && $new_status === 'Confirmed') {
        $error = "Cancelled appointments cannot be confirmed.";
    } else {
        $stmt = $pdo->prepare("UPDATE appointments SET status = ? WHERE id = ?");
        if ($stmt->execute([$new_status, $appointment_id])) {
            $success = "Appointment status updated to $new_status.";
        }
    }
}

// Filtering
$where = [];
$params = [];

if (!empty($_GET['date'])) {
    $where[] = "a.appointment_date = ?";
    $params[] = $_GET['date'];
}
if (!empty($_GET['service'])) {
    $where[] = "a.service_id = ?";
    $params[] = $_GET['service'];
}
if (!empty($_GET['status'])) {
    $where[] = "a.status = ?";
    $params[] = $_GET['status'];
}

$whereSql = !empty($where) ? "WHERE " . implode(" AND ", $where) : "";

// Fetch Appointments
$sql = "
    SELECT a.*, u.name as user_name, u.email as user_email, s.service_name 
    FROM appointments a 
    JOIN users u ON a.user_id = u.id 
    JOIN services s ON a.service_id = s.id 
    $whereSql
    ORDER BY a.appointment_date DESC, a.time_slot ASC
";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$appointments = $stmt->fetchAll();

// Fetch Services for Filter
$services = $pdo->query("SELECT id, service_name FROM services")->fetchAll();
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom border-secondary">
    <h1 class="h2">Manage Appointments</h1>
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

<!-- Filters -->
<div class="glass-card mb-4">
    <form action="manage_appointments.php" method="GET" class="row g-3">
        <div class="col-md-3">
            <label class="form-label text-light">Filter by Date</label>
            <input type="date" name="date" class="form-control bg-dark text-light border-secondary" value="<?php echo $_GET['date'] ?? ''; ?>">
        </div>
        <div class="col-md-3">
            <label class="form-label text-light">Filter by Service</label>
            <select name="service" class="form-select bg-dark text-light border-secondary">
                <option value="">All Services</option>
                <?php foreach ($services as $srv): ?>
                    <option value="<?php echo $srv['id']; ?>" <?php echo (isset($_GET['service']) && $_GET['service'] == $srv['id']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($srv['service_name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label text-light">Filter by Status</label>
            <select name="status" class="form-select bg-dark text-light border-secondary">
                <option value="">All Statuses</option>
                <option value="Pending" <?php echo (isset($_GET['status']) && $_GET['status'] == 'Pending') ? 'selected' : ''; ?>>Pending</option>
                <option value="Confirmed" <?php echo (isset($_GET['status']) && $_GET['status'] == 'Confirmed') ? 'selected' : ''; ?>>Confirmed</option>
                <option value="Completed" <?php echo (isset($_GET['status']) && $_GET['status'] == 'Completed') ? 'selected' : ''; ?>>Completed</option>
                <option value="Cancelled" <?php echo (isset($_GET['status']) && $_GET['status'] == 'Cancelled') ? 'selected' : ''; ?>>Cancelled</option>
            </select>
        </div>
        <div class="col-md-3 d-flex align-items-end">
            <button type="submit" class="btn btn-primary w-100">Filter</button>
            <a href="manage_appointments.php" class="btn btn-secondary ms-2">Reset</a>
        </div>
    </form>
</div>

<!-- Appointments Table -->
<div class="glass-card">
    <div class="table-responsive">
        <table class="table table-hover border-secondary">
            <thead>
                <tr>
                    <th>Customer</th>
                    <th>Service</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Status</th>
                    <th>Update Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($appointments as $app): ?>
                    <tr>
                        <td>
                            <div><?php echo htmlspecialchars($app['user_name']); ?></div>
                            <small class="text-muted"><?php echo htmlspecialchars($app['user_email']); ?></small>
                        </td>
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
                        <td>
                            <form action="manage_appointments.php" method="POST" class="d-flex g-2">
                                <input type="hidden" name="appointment_id" value="<?php echo $app['id']; ?>">
                                <input type="hidden" name="current_status" value="<?php echo $app['status']; ?>">
                                <select name="status" class="form-select form-select-sm bg-dark text-light border-secondary me-2" style="width: auto;">
                                    <option value="Pending" <?php echo $app['status'] == 'Pending' ? 'selected' : ''; ?>>Pending</option>
                                    <option value="Confirmed" <?php echo $app['status'] == 'Confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                                    <option value="Completed" <?php echo $app['status'] == 'Completed' ? 'selected' : ''; ?>>Completed</option>
                                    <option value="Cancelled" <?php echo $app['status'] == 'Cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                </select>
                                <button type="submit" name="update_status" class="btn btn-sm btn-outline-info">
                                    Update
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($appointments)): ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted">No appointments found matching your filters.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'footer.php'; ?>
