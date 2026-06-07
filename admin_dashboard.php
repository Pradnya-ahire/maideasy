
<?php
include 'includes/db.php';
include 'includes/auth.php';

requireAdmin();

// CSRF
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrf_token = $_SESSION['csrf_token'];

function redirect_back($query = '') {
    $url = 'admin_dashboard.php' . ($query ? ('?' . $query) : '');
    header('Location: ' . $url);
    exit;
}

// Handle actions
$action = $_POST['action'] ?? null;
if ($action && ($_POST['csrf_token'] ?? '') === $csrf_token) {
    $booking_id = isset($_POST['booking_id']) ? (int)$_POST['booking_id'] : 0;

    // Booking approve/reject
    if ($action === 'approve_booking' || $action === 'reject_booking') {
        if ($booking_id > 0) {
            $newStatus = $action === 'approve_booking' ? 'confirmed' : 'cancelled';
            $stmt = $pdo->prepare("UPDATE bookings SET status = ? WHERE id = ?");
            $stmt->execute([$newStatus, $booking_id]);
            redirect_back('updated=1');
        }
    }

    // Maid approve/reject (keeps/activates valid maids)
    $maid_user_id = isset($_POST['maid_user_id']) ? (int)$_POST['maid_user_id'] : 0;
    if (($action === 'approve_maid' || $action === 'reject_maid') && $maid_user_id > 0) {
        // Use maids.availability (0/1 or yes/no) as the "validity" switch in UI.
        // Approve -> availability = 'available', Reject -> availability = 'unavailable'
        $newAvailability = $action === 'approve_maid' ? 'available' : 'unavailable';

        // Update maids validity
        $stmt = $pdo->prepare("UPDATE maids SET availability = ? WHERE user_id = ?");
        $stmt->execute([$newAvailability, $maid_user_id]);

        // Also update users.user_status if column exists in your schema (safe: update can fail silently in dev if column absent).
        try {
            $stmt2 = $pdo->prepare("UPDATE users SET user_status = ? WHERE id = ?");
            $stmt2->execute([$action === 'approve_maid' ? 'approved' : 'rejected', $maid_user_id]);
        } catch (Throwable $e) {
            // ignore if user_status column doesn't exist
        }

        redirect_back('updated=1');
    }

    $delete_user_id = isset($_POST['user_id']) ? (int)$_POST['user_id'] : 0;
    $delete_maid_id = isset($_POST['maid_row_id']) ? (int)$_POST['maid_row_id'] : 0;

    if ($action === 'delete_user' && $delete_user_id > 0) {
        // If deleting a maid user, ON DELETE CASCADE should remove maid row.
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$delete_user_id]);
        redirect_back('updated=1');
    }

    if ($action === 'delete_maid' && $delete_maid_id > 0) {
        $stmt = $pdo->prepare("DELETE FROM maids WHERE id = ?");
        $stmt->execute([$delete_maid_id]);
        // Optional: keep user, but usually deleting maid row is enough.
        redirect_back('updated=1');
    }
}

// Fetch data
$users = $pdo->query("SELECT id, name, email, phone, address, user_type, created_at FROM users ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);

$maids = $pdo->query("SELECT m.id AS maid_row_id, u.id AS user_id, u.name, u.email, u.phone, m.type, m.experience, m.location, m.availability, m.photo, m.cost_per_hour, u.created_at
                       FROM maids m JOIN users u ON m.user_id = u.id
                       ORDER BY u.created_at DESC")->fetchAll(PDO::FETCH_ASSOC);

$bookings = $pdo->query("SELECT b.id, b.booking_date, b.booking_time, b.status,
                                 cu.name AS customer_name, cu.email AS customer_email,
                                 muser.name AS maid_name, muser.email AS maid_email,
                                 m.photo AS maid_photo
                          FROM bookings b
                          JOIN users cu ON b.customer_id = cu.id
                          JOIN users muser ON b.maid_id = muser.id
                          LEFT JOIN maids m ON m.user_id = muser.id
                          ORDER BY b.created_at DESC")->fetchAll(PDO::FETCH_ASSOC);

$notice = isset($_GET['updated']) ? "Update successful." : null;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Maid Finder</title>
    <link rel="stylesheet" href="css/style.css">
        <style>
        .notice{padding:10px 14px;background:#e6ffed;border:1px solid #2ecc71;border-radius:8px;margin-bottom:16px;}
        .admin-section{margin: 22px 0;}
        table{width:100%;border-collapse:collapse;margin-top:10px;}
        th,td{border:1px solid #ddd;padding:10px;text-align:left;vertical-align:top;}
        th{background:#f4f4f4;}
        .muted{color:#666;font-size:0.95em;}
        .actions form{display:inline-block;margin-right:8px;}

        /* Remove boxed/rectangle look around Delete cell in Users/Maids */
        td.actions{border:none !important;}

        .danger{background:#e74c3c !important;}
        .warn{background:#f39c12 !important;}
        .actions .btn-small{padding:0 !important; margin:0 !important; line-height:1 !important; display:inline-block; font-size:0.95em;}
        .maid-photo{width:60px;height:60px;border-radius:50%;object-fit:cover;}
    </style>
</head>
<body>
<header>
    <nav>
        <div class="logo">Maid Finder</div>
        <ul>
            <li><a href="index.php">Home</a></li>

            <li><a href="admin_dashboard.php" class="active">Admin Dashboard</a></li>
            <li><a href="?logout=1">Logout</a></li>
        </ul>
    </nav>
</header>

<main>
    <section class="dashboard">
        <h1>Admin Dashboard</h1>
        <p class="muted">Logged in as admin.</p>

        <?php if ($notice): ?>
            <div class="notice"><?php echo htmlspecialchars($notice); ?></div>
        <?php endif; ?>

        <div class="admin-section">
            <h2>View All Users</h2>
            <?php if (empty($users)): ?>
                <p>No users found.</p>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>User Type</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $u): ?>
                            <tr>
                                <td><?php echo (int)$u['id']; ?></td>
                                <td><?php echo htmlspecialchars($u['name']); ?></td>
                                <td><?php echo htmlspecialchars($u['email']); ?></td>
                                <td><?php echo htmlspecialchars($u['user_type']); ?></td>
                                <td><?php echo htmlspecialchars($u['created_at']); ?></td>
                                <td class="actions">
                                    <?php if ($u['user_type'] !== 'admin'): ?>
                                        <form method="POST" onsubmit="return confirm('Delete this user? This will also delete related maid records (if any).');">
                                            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token); ?>">
                                            <input type="hidden" name="action" value="delete_user">
                                            <input type="hidden" name="user_id" value="<?php echo (int)$u['id']; ?>">
                                            <button type="submit" class="btn danger btn-small">Delete</button>
                                        </form>
                                    <?php else: ?>
                                        <span class="muted">Protected</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>

        <div class="admin-section">
            <h2>View All Maids</h2>
            <?php if (empty($maids)): ?>
                <p>No maids found.</p>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Photo</th>
                            <th>Maid</th>
                            <th>Service Type</th>
                            <th>Experience</th>
                            <th>Location</th>
                            <th>Availability</th>
                            <th>Cost/Hour</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($maids as $m): ?>
                            <tr>
                                <td>
                                    <?php if (!empty($m['photo'])): ?>
                                        <img class="maid-photo" src="<?php echo htmlspecialchars($m['photo']); ?>" alt="Maid Photo">
                                    <?php else: ?>
                                        <span class="muted">No Photo</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div><strong><?php echo htmlspecialchars($m['name']); ?></strong></div>
                                    <div class="muted"><?php echo htmlspecialchars($m['email']); ?></div>
                                </td>
                                <td><?php echo htmlspecialchars($m['type']); ?></td>
                                <td><?php echo htmlspecialchars($m['experience']); ?> years</td>
                                <td><?php echo htmlspecialchars($m['location']); ?></td>
                                <td><?php echo htmlspecialchars($m['availability']); ?></td>
                                <td><?php echo htmlspecialchars($m['cost_per_hour']); ?></td>
<td class="actions">
                                    <div class="booking-actions">
                                        <form method="POST" onsubmit="return confirm('Approve this maid?');">
                                            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token); ?>">
                                            <input type="hidden" name="action" value="approve_maid">
                                            <input type="hidden" name="maid_user_id" value="<?php echo (int)$m['user_id']; ?>">
                                            <button type="submit" class="btn btn-small">Approve</button>
                                        </form>
                                        <form method="POST" onsubmit="return confirm('Reject this maid?');">
                                            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token); ?>">
                                            <input type="hidden" name="action" value="reject_maid">
                                            <input type="hidden" name="maid_user_id" value="<?php echo (int)$m['user_id']; ?>">
                                            <button type="submit" class="btn warn btn-small">Reject</button>
                                        </form>
                                    </div>


                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>

        <div class="admin-section">
            <h2>View All Bookings</h2>
            <?php if (empty($bookings)): ?>
                <p>No bookings found.</p>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Customer</th>
                            <th>Maid</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Status</th>
                            <th>Approve / Reject</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($bookings as $b): ?>
                            <tr>
                                <td><?php echo (int)$b['id']; ?></td>
                                <td>
                                    <div><strong><?php echo htmlspecialchars($b['customer_name']); ?></strong></div>
                                    <div class="muted"><?php echo htmlspecialchars($b['customer_email']); ?></div>
                                </td>
                                <td>
                                    <div style="display:flex;gap:10px;align-items:center;">
                                        <?php if (!empty($b['maid_photo'])): ?>
                                            <img class="maid-photo" src="<?php echo htmlspecialchars($b['maid_photo']); ?>" alt="Maid Photo">
                                        <?php else: ?>
                                            <div class="maid-photo" style="display:flex;align-items:center;justify-content:center;background:#f2f2f2;">-</div>
                                        <?php endif; ?>
                                        <div>
                                            <div><strong><?php echo htmlspecialchars($b['maid_name']); ?></strong></div>
                                            <div class="muted"><?php echo htmlspecialchars($b['maid_email']); ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td><?php echo htmlspecialchars($b['booking_date']); ?></td>
                                <td><?php echo htmlspecialchars($b['booking_time']); ?></td>
                                <td>
                                    <strong>
                                        <?php
                                            $status = $b['status'];
                                            $color = $status === 'confirmed' ? '#27ae60' : ($status === 'pending' ? '#f39c12' : ($status === 'cancelled' ? '#e74c3c' : '#2c3e50'));
                                            echo '<span style="color:'.$color.'; font-weight:700">'.htmlspecialchars($status).'</span>';
                                        ?>
                                    </strong>
                                </td>
                                <td class="actions">
                                    <div class="booking-actions">
                                        <form method="POST" onsubmit="return confirm('Approve this booking?');">
                                            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token); ?>">
                                            <input type="hidden" name="action" value="approve_booking">
                                            <input type="hidden" name="booking_id" value="<?php echo (int)$b['id']; ?>">
                                            <button type="submit" class="btn btn-small">Approve</button>
                                        </form>
                                        <form method="POST" onsubmit="return confirm('Reject this booking?');">
                                            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token); ?>">
                                            <input type="hidden" name="action" value="reject_booking">
                                            <input type="hidden" name="booking_id" value="<?php echo (int)$b['id']; ?>">
                                            <button type="submit" class="btn warn btn-small">Reject</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </section>
</main>

<footer id="services">
    <p>&copy; 2026 Maid Finder. All rights reserved.</p>
</footer>


<script src="js/script.js"></script>

</body>
</html>


