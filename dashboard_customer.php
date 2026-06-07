<?php
include 'includes/db.php';
include 'includes/auth.php';

requireLogin();
$user = getCurrentUser();
if ($user['user_type'] != 'customer') {
    header('Location: dashboard_maid.php');
    exit;
}

// Fetch user's bookings
$stmt = $pdo->prepare("SELECT b.*, u.name as maid_name, m.photo as maid_photo FROM bookings b JOIN users u ON b.maid_id = u.id LEFT JOIN maids m ON m.user_id = u.id WHERE b.customer_id = ? ORDER BY b.booking_date DESC");
$stmt->execute([$user['id']]);
$bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Dashboard - Maid Finder</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <nav>
            <div class="logo">Maid Finder</div>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="search.php">Search Maids</a></li>
                <li><a href="dashboard_customer.php" class="active">Dashboard</a></li>
                <li><a href="?logout=1">Logout</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <section class="dashboard">
            <h1>Welcome, <?php echo htmlspecialchars($user['name']); ?> (Customer)</h1>

            <div class="dashboard-links">
                <a href="search.php" class="btn">Search for Maids</a>
            </div>

            <h2>Your Bookings</h2>
            <?php if (empty($bookings)): ?>
            <p>No bookings yet.</p>
            <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Photo</th>
                        <th>Maid</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($bookings as $booking): ?>
                    <tr>
                        <td>
                            <?php if (!empty($booking['maid_photo'])): ?>
                                <img src="<?php echo htmlspecialchars($booking['maid_photo']); ?>" alt="Maid Photo" style="width: 50px; height: 50px; border-radius: 50%; object-fit: cover; cursor: pointer;" onclick="window.location.href='maid_photo.php?photo=<?php echo urlencode($booking['maid_photo']); ?>'">
                            <?php else: ?>
                                <span>No Photo</span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo htmlspecialchars($booking['maid_name']); ?></td>
                        <td><?php echo $booking['booking_date']; ?></td>
                        <td><?php echo $booking['booking_time']; ?></td>
                        <td>
                            <?php
                            // Show status as Complete or Incomplete based on booking date and time
                            $bookingDateTime = strtotime($booking['booking_date'] . ' ' . $booking['booking_time']);
                            $currentDateTime = time();

                            // If admin rejected/cancelled, show it.
                            if (isset($booking['status']) && $booking['status'] === 'cancelled') {
                                echo '<span style="color: #e74c3c; font-weight: bold;">Cancelled</span>';
                            } elseif (isset($booking['status']) && $booking['status'] === 'confirmed') {
                                echo '<span style="color: green; font-weight: bold;">confirmed</span>';
                            } elseif (isset($booking['status']) && $booking['status'] === 'pending') {
                                echo '<span style="color: orange; font-weight: bold;">Pending Approval</span>';
                            } else {
                                // Fallback: show Complete/Incomplete based on time
                                if ($bookingDateTime <= $currentDateTime) {
                                    echo '<span style="color: green; font-weight: bold;">Complete</span>';
                                } else {
                                    echo '<span style="color: red; font-weight: bold;">Incomplete</span>';
                                }
                            }
                            ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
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
