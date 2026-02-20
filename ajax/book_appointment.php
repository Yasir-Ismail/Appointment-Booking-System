<?php
require_once '../config/db.php';
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized access.']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method.']);
    exit();
}

$user_id = $_SESSION['user_id'];
$service_id = intval($_POST['service_id']);
$date = $_POST['appointment_date'];
$time_slot = $_POST['time_slot'];

if (empty($service_id) || empty($date) || empty($time_slot)) {
    echo json_encode(['status' => 'error', 'message' => 'Please select all fields.']);
    exit();
}

// Double Check Availability again before booking (Prevention of double booking)
$stmt = $pdo->prepare("SELECT id FROM appointments WHERE appointment_date = ? AND time_slot = ? AND status IN ('Pending', 'Confirmed')");
$stmt->execute([$date, $time_slot]);
if ($stmt->fetch()) {
    echo json_encode(['status' => 'error', 'message' => 'Slot Not Available. Someone else might have booked it just now.']);
    exit();
}

// Insert Appointment
$stmt = $pdo->prepare("INSERT INTO appointments (user_id, service_id, appointment_date, time_slot, status) VALUES (?, ?, ?, ?, 'Pending')");
if ($stmt->execute([$user_id, $service_id, $date, $time_slot])) {
    echo json_encode(['status' => 'success', 'message' => 'Appointment booked successfully!']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Could not complete booking. Please try again.']);
}
?>
