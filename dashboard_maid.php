<?php
include 'includes/db.php';
include 'includes/auth.php';

requireLogin();
$user = getCurrentUser();
if ($user['user_type'] != 'maid') {
    header('Location: dashboard_customer.php');
    exit;
}

// Fetch maid's bookings
$stmt = $pdo->prepare("SELECT b.*, u.name as customer_name FROM bookings b JOIN users u ON b.customer_id = u.id WHERE b.maid_id = ? ORDER BY b.booking_date DESC");
$stmt->execute([$user['id']]);
$bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch maid profile
$stmt = $pdo->prepare("SELECT * FROM maids WHERE user_id = ?");
$stmt->execute([$user['id']]);
$maid_profile = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maid Dashboard - Maid Finder</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <nav>
            <div class="logo">Maid Finder</div>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="dashboard_maid.php" class="active">Dashboard</a></li>
                <li><a href="?logout=1">Logout</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <section class="dashboard">
            <h1>Welcome, <?php echo htmlspecialchars($user['name']); ?> (Maid)</h1>

            <h2>Your Profile</h2>
            <?php if ($maid_profile): ?>
            <?php if (!empty($maid_profile['photo'])): ?>
            <img src="<?php echo htmlspecialchars($maid_profile['photo']); ?>" alt="Your Photo" style="width: 150px; height: auto; border-radius: 15px; margin-bottom: 1rem;">
            <?php endif; ?>
            <p>Type: <?php echo htmlspecialchars($maid_profile['type']); ?></p>
            <p>Experience: <?php echo $maid_profile['experience']; ?> years</p>
            <p>Location: <?php echo htmlspecialchars($maid_profile['location']); ?></p>
            <p>Availability: <?php echo htmlspecialchars($maid_profile['availability']); ?></p>
            <?php else: ?>
            <p>Profile not complete.</p>
            <?php endif; ?>

            <h2>Your Bookings</h2>
            <?php if (empty($bookings)): ?>
            <p>No bookings yet.</p>
            <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Customer</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($bookings as $booking): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($booking['customer_name']); ?></td>
                        <td><?php echo $booking['booking_date']; ?></td>
                        <td><?php echo $booking['booking_time']; ?></td>
                        <td><?php echo $booking['status']; ?></td>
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
