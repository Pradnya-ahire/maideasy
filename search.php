<?php
include 'includes/db.php';
include 'includes/auth.php';

requireLogin();
$user = getCurrentUser();
if ($user['user_type'] != 'customer') {
    header('Location: dashboard_maid.php');
    exit;
}

$maids = [];
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $type = $_POST['type'];
    $location = $_POST['location'];

$query = "SELECT u.*, m.type, m.experience, m.location, m.availability, m.photo FROM users u JOIN maids m ON u.id = m.user_id WHERE u.user_type = 'maid' AND m.availability = 'available'";
    $params = [];

    if (!empty($type)) {
        $query .= " AND m.type = ?";
        $params[] = $type;
    }
    if (!empty($location)) {
        // Split location into keywords
        $keywords = preg_split('/\s+/', trim($location));
        foreach ($keywords as $keyword) {
            $query .= " AND m.location LIKE ?";
            $params[] = "%$keyword%";
        }
    }

    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    $maids = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Maids - Maid Finder</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <nav>
            <div class="logo">Maid Finder</div>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="search.php" class="active">Search Maids</a></li>
                <li><a href="dashboard_customer.php">Dashboard</a></li>
                <li><a href="?logout=1">Logout</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <section class="search-section">
            <h1>Search for Maids</h1>
            <form method="POST">
                <label for="type">Service Type:</label>
                <select name="type">
                    <option value="">Any</option>
                    <option value="cook">Cook</option>
                    <option value="cleaner">Cleaner</option>
                    <option value="babysitter">Babysitter</option>
                    <option value="caretaker">Caretaker</option>
                </select><br>

                <label for="location">Location:</label>
                <input type="text" name="location"><br>

                <button type="submit">Search</button>
            </form>

            <?php if (!empty($maids)): ?>
            <h2 style="text-align: center; font-size: 2.5rem;margin-bottom: 1.5rem">Search Results</h2>
            <?php endif; ?>

            <div class="maids-list">
                <?php if (!empty($maids)): ?>
                <?php foreach ($maids as $maid): ?>
                <div class="maid-card">
                    <?php if (!empty($maid['photo'])): ?>
                    <img src="<?php echo htmlspecialchars($maid['photo']); ?>" alt="Maid Photo" style="width: 150px; height: auto; border-radius: 15px; margin-bottom: 1rem;">
                    <?php endif; ?>
                    <h3><?php echo htmlspecialchars($maid['name']); ?></h3>
                    <p>Type: <?php echo htmlspecialchars($maid['type']); ?></p>
                    <p>Experience: <?php echo $maid['experience']; ?> years</p>
                    <p>Location: <?php echo htmlspecialchars($maid['location']); ?></p>
                    <p>Availability: <?php echo htmlspecialchars($maid['availability']); ?></p>
                    <a href="book.php?maid_id=<?php echo $maid['id']; ?>" class="btn">Book Now</a>
                </div>
                <?php endforeach; ?>
                <?php elseif ($_SERVER['REQUEST_METHOD'] == 'POST'): ?>
                <p>No maids found matching your criteria.</p>
                <?php endif; ?>
            </div>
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
