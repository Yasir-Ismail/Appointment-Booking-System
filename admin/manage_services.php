<?php
require_once '../config/db.php';
require_once 'header.php';

$success = '';
$error = '';

// Handle Add/Edit Service
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $service_name = trim($_POST['service_name']);
    $duration = intval($_POST['duration']);
    $price = floatval($_POST['price']);
    $service_id = isset($_POST['service_id']) ? intval($_POST['service_id']) : 0;

    if (empty($service_name) || $duration <= 0 || $price <= 0) {
        $error = "All fields are required and must be valid.";
    } else {
        if ($service_id > 0) {
            // Update
            $stmt = $pdo->prepare("UPDATE services SET service_name = ?, duration = ?, price = ? WHERE id = ?");
            if ($stmt->execute([$service_name, $duration, $price, $service_id])) {
                $success = "Service updated successfully!";
            }
        } else {
            // Add
            $stmt = $pdo->prepare("INSERT INTO services (service_name, duration, price) VALUES (?, ?, ?)");
            if ($stmt->execute([$service_name, $duration, $price])) {
                $success = "Service added successfully!";
            }
        }
    }
}

// Handle Delete Service
if (isset($_GET['delete'])) {
    $delete_id = intval($_GET['delete']);
    $stmt = $pdo->prepare("DELETE FROM services WHERE id = ?");
    if ($stmt->execute([$delete_id])) {
        $success = "Service deleted successfully!";
    }
}

// Fetch all services
$services = $pdo->query("SELECT * FROM services ORDER BY created_at DESC")->fetchAll();
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom border-secondary">
    <h1 class="h2">Manage Services</h1>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#serviceModal" onclick="resetForm()">
        <i class="fas fa-plus me-2"></i>Add New Service
    </button>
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
                    <th>Service Name</th>
                    <th>Duration (min)</th>
                    <th>Price ($)</th>
                    <th>Created At</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($services as $service): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($service['service_name']); ?></td>
                        <td><?php echo $service['duration']; ?></td>
                        <td><?php echo number_format($service['price'], 2); ?></td>
                        <td><?php echo date('Y-m-d', strtotime($service['created_at'])); ?></td>
                        <td>
                            <button class="btn btn-sm btn-info text-white me-1" 
                                onclick='editService(<?php echo json_encode($service); ?>)'>
                                <i class="fas fa-edit"></i>
                            </button>
                            <a href="manage_services.php?delete=<?php echo $service['id']; ?>" 
                               class="btn btn-sm btn-danger" 
                               onclick="return confirm('Are you sure you want to delete this service?')">
                                <i class="fas fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($services)): ?>
                    <tr>
                        <td colspan="5" class="text-center text-muted">No services found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Service Modal -->
<div class="modal fade" id="serviceModal" tabindex="-1" aria-labelledby="serviceModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content glass-card p-0" style="background: rgba(15, 23, 42, 0.95);">
            <div class="modal-header border-secondary">
                <h5 class="modal-title" id="serviceModalLabel">Add/Edit Service</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="manage_services.php" method="POST">
                <div class="modal-body">
                    <input type="hidden" name="service_id" id="service_id">
                    <div class="mb-3">
                        <label for="service_name" class="form-label text-light">Service Name</label>
                        <input type="text" class="form-control bg-dark text-light border-secondary" id="service_name" name="service_name" required>
                    </div>
                    <div class="mb-3">
                        <label for="duration" class="form-label text-light">Duration (minutes)</label>
                        <input type="number" class="form-control bg-dark text-light border-secondary" id="duration" name="duration" min="1" required>
                    </div>
                    <div class="mb-3">
                        <label for="price" class="form-label text-light">Price ($)</label>
                        <input type="number" step="0.01" class="form-control bg-dark text-light border-secondary" id="price" name="price" min="0.01" required>
                    </div>
                </div>
                <div class="modal-footer border-secondary">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Service</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function editService(service) {
    document.getElementById('service_id').value = service.id;
    document.getElementById('service_name').value = service.service_name;
    document.getElementById('duration').value = service.duration;
    document.getElementById('price').value = service.price;
    document.getElementById('serviceModalLabel').innerText = 'Edit Service';
    var modal = new bootstrap.Modal(document.getElementById('serviceModal'));
    modal.show();
}

function resetForm() {
    document.getElementById('service_id').value = '';
    document.getElementById('service_name').value = '';
    document.getElementById('duration').value = '';
    document.getElementById('price').value = '';
    document.getElementById('serviceModalLabel').innerText = 'Add New Service';
}
</script>

<?php include 'footer.php'; ?>
