<?php
require_once '../config/db.php';
header('Content-Type: application/json');

if (!isset($_GET['service_id']) || !isset($_GET['date'])) {
    echo json_encode(['status' => 'error', 'message' => 'Missing parameters']);
    exit();
}

$service_id = intval($_GET['service_id']);
$date = $_GET['date'];

// 1. Get service duration
$stmt = $pdo->prepare("SELECT duration FROM services WHERE id = ?");
$stmt->execute([$service_id]);
$service = $stmt->fetch();

if (!$service) {
    echo json_encode(['status' => 'error', 'message' => 'Service not found']);
    exit();
}

$duration = $service['duration'];

// 2. Define working hours (9:00 AM - 6:00 PM)
$start_time = strtotime('09:00:00');
$end_time = strtotime('18:00:00');

// 3. Get existing bookings for this date (Pending or Confirmed)
$stmt = $pdo->prepare("SELECT time_slot FROM appointments WHERE appointment_date = ? AND status IN ('Pending', 'Confirmed')");
$stmt->execute([$date]);
$booked_slots = $stmt->fetchAll(PDO::FETCH_COLUMN);

// 4. Generate slots based on duration
$available_slots = [];
$current_time = $start_time;

while ($current_time + ($duration * 60) <= $end_time) {
    $slot_to_check = date('H:i:00', $current_time);
    
    // Check if slot overlaps with any booked slot
    // For simplicity, we check if the exact start time is booked.
    // In a more complex system, we'd check for overlapping intervals.
    // The requirement says: If same date + time_slot already booked...
    if (!in_index($slot_to_check, $booked_slots)) {
        // Also check if slot is in the past if date is today
        if ($date == date('Y-m-d')) {
            if ($current_time > time()) {
                $available_slots[] = date('H:i', $current_time);
            }
        } else {
            $available_slots[] = date('H:i', $current_time);
        }
    }
    
    // Move to next slot
    $current_time += ($duration * 60);
}

function in_index($val, $arr) {
    foreach ($arr as $item) {
        if (date('H:i', strtotime($item)) == date('H:i', strtotime($val))) return true;
    }
    return false;
}

echo json_encode(['status' => 'success', 'slots' => $available_slots]);
?>
