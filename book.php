<?php
include 'includes/db.php';
include 'includes/auth.php';

requireLogin();
$user = getCurrentUser();

if ($user['user_type'] != 'customer') {
    header('Location: dashboard_maid.php');
    exit;
}

$maid_id = $_GET['maid_id'] ?? null;
$success = '';
$error = '';

if (!$maid_id) {
    $error = "No maid selected for booking.";
} else {
    // Fetch maid info
    $stmt = $pdo->prepare("SELECT u.name, m.type, m.availability FROM users u JOIN maids m ON u.id = m.user_id WHERE u.id = ?");
    $stmt->execute([$maid_id]);
    $maid = $stmt->fetch(PDO::FETCH_ASSOC);

    // If maid is rejected/unavailable, block booking.
    if ($maid && isset($maid['availability']) && $maid['availability'] !== 'available') {
        $error = "This maid is currently not approved/available.";
        $maid = null;
    }


    if (!$maid) {
        $error = "Maid not found.";
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['book'])) {
    $booking_date = $_POST['booking_date'];
    $booking_time = $_POST['booking_time'];

    // Check for booking conflict with 2-hour overlap
    $requested_start = new DateTime($booking_date . ' ' . $booking_time);
    $requested_end = clone $requested_start;
    $requested_end->modify('+2 hours');

    $stmt = $pdo->prepare("
        SELECT COUNT(*) FROM bookings 
        WHERE maid_id = ? 
        AND booking_date = ? 
        AND (
            (TIMESTAMP(booking_date, booking_time) BETWEEN ? AND ?)
            OR
            (TIMESTAMP(booking_date, booking_time) + INTERVAL 2 HOUR BETWEEN ? AND ?)
            OR
            (? BETWEEN TIMESTAMP(booking_date, booking_time) AND TIMESTAMP(booking_date, booking_time) + INTERVAL 2 HOUR)
            OR
            (? BETWEEN TIMESTAMP(booking_date, booking_time) AND TIMESTAMP(booking_date, booking_time) + INTERVAL 2 HOUR)
        )
    ");
    $start_str = $requested_start->format('Y-m-d H:i:s');
    $end_str = $requested_end->format('Y-m-d H:i:s');
    $stmt->execute([$maid_id, $booking_date, $start_str, $end_str, $start_str, $end_str, $start_str, $end_str]);
    $count = $stmt->fetchColumn();

    if ($count > 0) {
        $error = "The maid is busy/unavailable for 2 hours for (" . htmlspecialchars($maid['type']) . "). Please choose a different slot.";
    } else {
        // Insert booking
        $stmt = $pdo->prepare("INSERT INTO bookings (customer_id, maid_id, booking_date, booking_time) VALUES (?, ?, ?, ?)");
        $stmt->execute([$user['id'], $maid_id, $booking_date, $booking_time]);
        $success = "Booking successful!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Maid - Maid Finder</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <nav>
            <div class="logo">Maid Finder</div>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="search.php">Search Maids</a></li>
                <li><a href="dashboard_customer.php">Dashboard</a></li>
                <li><a href="?logout=1">Logout</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <section class="booking-section">
            <h1>Book Maid</h1>

            <?php if ($error): ?>
                <p class="error"><?php echo $error; ?></p>
            <?php elseif ($success): ?>
                <p class="success"><?php echo $success; ?></p>
            <?php else: ?>
                <h2><?php echo htmlspecialchars($maid['name']); ?> (<?php echo htmlspecialchars($maid['type']); ?>)</h2>
                <form method="POST">
                    <label for="booking_date">Select Date:</label>
                    <input type="date" name="booking_date" required><br>

                    <label for="booking_time">Select Time:</label>
                    <input type="time" name="booking_time" required><br>

                    <button type="submit" name="book">Book Now</button>
                </form>
            <?php endif; ?>
        </section>
    </main>

    <footer>
        <p>&copy; 2023 Maid Finder. All rights reserved.</p>
    </footer>

    <script src="js/script.js"></script>
</body>
</html>

<?php
if (isset($_GET['logout'])) {
    logout();
}
?>
