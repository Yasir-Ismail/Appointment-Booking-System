<?php
require_once '../config/db.php';
require_once 'header.php';

$services = $pdo->query("SELECT * FROM services")->fetchAll();
$pre_selected_service = isset($_GET['service_id']) ? intval($_GET['service_id']) : '';
?>

<div class="row justify-content-center">
    <div class="col-lg-8 col-xl-6">
        <div class="glass-card shadow-lg p-4 p-md-5">
            <h2 class="text-center mb-4"><i class="fas fa-calendar-alt text-primary me-2"></i>Book an Appointment</h2>
            <p class="text-center text-muted mb-5">Select a service and date to see available time slots.</p>

            <form id="bookingForm">
                <!-- Step 1: Select Service -->
                <div class="mb-4">
                    <label for="service_id" class="form-label text-light fw-bold">1. Choose Service</label>
                    <select name="service_id" id="service_id" class="form-select form-select-lg bg-dark text-light border-secondary" required onchange="fetchSlots()">
                        <option value="">-- Select Service --</option>
                        <?php foreach ($services as $srv): ?>
                            <option value="<?php echo $srv['id']; ?>" <?php echo ($pre_selected_service == $srv['id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($srv['service_name']); ?> (<?php echo $srv['duration']; ?> min - $<?php echo number_format($srv['price'], 2); ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Step 2: Select Date -->
                <div class="mb-4">
                    <label for="appointment_date" class="form-label text-light fw-bold">2. Select Date</label>
                    <input type="date" name="appointment_date" id="appointment_date" class="form-control form-control-lg bg-dark text-light border-secondary" 
                           min="<?php echo date('Y-m-d'); ?>" required onchange="fetchSlots()">
                </div>

                <!-- Step 3: Show Available Time Slots -->
                <div id="slotsContainer" class="mb-4 d-none">
                    <label class="form-label text-light fw-bold mb-3">3. Choose Available Time Slot</label>
                    <div id="slotsList" class="row g-2">
                        <!-- Slots will be injected here via AJAX -->
                    </div>
                </div>

                <!-- Error/Status Message -->
                <div id="formMessage" class="mb-4"></div>

                <!-- Submit Button -->
                <button type="submit" id="bookBtn" class="btn btn-primary btn-lg w-100 py-3 rounded-pill d-none">
                    Confirm Booking <i class="fas fa-arrow-right ms-2"></i>
                </button>
            </form>
        </div>
    </div>
</div>

<script>
function fetchSlots() {
    const serviceId = document.getElementById('service_id').value;
    const date = document.getElementById('appointment_date').value;
    const slotsContainer = document.getElementById('slotsContainer');
    const slotsList = document.getElementById('slotsList');
    const bookBtn = document.getElementById('bookBtn');
    const message = document.getElementById('formMessage');

    if (!serviceId || !date) {
        slotsContainer.classList.add('d-none');
        bookBtn.classList.add('d-none');
        return;
    }

    // Show loading or clear previous
    slotsList.innerHTML = '<div class="col-12 text-center text-info"><div class="spinner-border spinner-border-sm me-2"></div>Fetching available slots...</div>';
    slotsContainer.classList.remove('d-none');
    bookBtn.classList.add('d-none');
    message.innerHTML = '';

    fetch(`../ajax/get_slots.php?service_id=${serviceId}&date=${date}`)
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                if (data.slots.length > 0) {
                    let html = '';
                    data.slots.forEach(slot => {
                        html += `
                            <div class="col-6 col-sm-4 col-md-3">
                                <input type="radio" class="btn-check" name="time_slot" id="slot_${slot}" value="${slot}" required onchange="document.getElementById('bookBtn').classList.remove('d-none')">
                                <label class="btn btn-outline-info w-100 py-2 border-secondary" for="slot_${slot}">${formatTime(slot)}</label>
                            </div>
                        `;
                    });
                    slotsList.innerHTML = html;
                } else {
                    slotsList.innerHTML = '<div class="col-12 text-center text-warning">No available slots for this date. Please try another date.</div>';
                }
            } else {
                slotsList.innerHTML = `<div class="col-12 text-center text-danger">${data.message}</div>`;
            }
        })
        .catch(error => {
            console.error('Error:', error);
            slotsList.innerHTML = '<div class="col-12 text-center text-danger">Error loading slots.</div>';
        });
}

function formatTime(time) {
    const [hours, minutes] = time.split(':');
    let h = parseInt(hours);
    const ampm = h >= 12 ? 'PM' : 'AM';
    h = h % 12;
    h = h ? h : 12;
    return h + ':' + minutes + ' ' + ampm;
}

document.getElementById('bookingForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    const bookBtn = document.getElementById('bookBtn');
    const message = document.getElementById('formMessage');

    bookBtn.disabled = true;
    bookBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Processing...';

    fetch('../ajax/book_appointment.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            message.innerHTML = `<div class="alert alert-success">${data.message} Redirecting to your bookings...</div>`;
            setTimeout(() => {
                window.location.href = 'my_bookings.php';
            }, 2000);
        } else {
            message.innerHTML = `<div class="alert alert-danger">${data.message}</div>`;
            bookBtn.disabled = false;
            bookBtn.innerHTML = 'Confirm Booking <i class="fas fa-arrow-right ms-2"></i>';
        }
    })
    .catch(error => {
        console.error('Error:', error);
        message.innerHTML = '<div class="alert alert-danger">An unexpected error occurred.</div>';
        bookBtn.disabled = false;
        bookBtn.innerHTML = 'Confirm Booking <i class="fas fa-arrow-right ms-2"></i>';
    });
});

// Auto-fetch if service is pre-selected
if (document.getElementById('service_id').value) {
    // Wait for date or default to today if date is already picked (browser autofill)
    if (document.getElementById('appointment_date').value) {
        fetchSlots();
    }
}
</script>

<?php include 'footer.php'; ?>
