<?php
include 'includes/db.php';

// Get current date and time
$current_date = date('Y-m-d');
$current_time = date('H:i:s');

// Update bookings where date and time have passed and status is 'pending'
$stmt = $pdo->prepare("
    UPDATE bookings
    SET status = 'completed'
    WHERE status = 'pending'
    AND (booking_date < ? OR (booking_date = ? AND booking_time < ?))
");

$stmt->execute([$current_date, $current_date, $current_time]);

echo "Booking statuses updated successfully. " . $stmt->rowCount() . " bookings marked as completed.";
?>
