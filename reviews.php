<?php
include 'includes/db.php';
include 'includes/auth.php';

$reviews = [];
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_review'])) {
    if (isLoggedIn()) {
        $user = getCurrentUser();
        $maid_id = $_POST['maid_id'];
        $review_text = $_POST['review_text'];
        $rating = $_POST['rating'];

        $stmt = $pdo->prepare("INSERT INTO reviews (user_id, maid_id, review_text, rating) VALUES (?, ?, ?, ?)");
        $stmt->execute([$user['id'], $maid_id, $review_text, $rating]);
        echo "<p>Review submitted successfully!</p>";
    } else {
        echo "<p>Please login to leave a review.</p>";
    }
}

// Fetch all reviews
$stmt = $pdo->query("SELECT r.*, u.name as reviewer_name, m.name as maid_name FROM reviews r JOIN users u ON r.user_id = u.id JOIN users m ON r.maid_id = m.id ORDER BY r.created_at DESC");
$reviews = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch maids for dropdown
$maids = $pdo->query("SELECT u.id, u.name FROM users u JOIN maids m ON u.id = m.user_id")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reviews - Maid Finder</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <nav>
            <div class="logo">Maid Finder</div>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="about.html">About Us</a></li>
                <li><a href="reviews.php" class="active">Reviews</a></li>
                <li><a href="login.php">Login</a></li>
                <li><a href="register.php">Register</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <section class="reviews-section">
            <h1>Customer Reviews</h1>

            <?php if (isLoggedIn()): ?>
            <div class="review-form">
                <h2>Leave a Review</h2>
                <form method="POST">
                    <label for="maid_id">Select Maid:</label>
                    <select name="maid_id" required>
                        <?php foreach ($maids as $maid): ?>
                        <option value="<?php echo $maid['id']; ?>"><?php echo $maid['name']; ?></option>
                        <?php endforeach; ?>
                    </select><br>

                    <label for="rating">Rating (1-5):</label>
                    <input type="number" name="rating" min="1" max="5" required><br>

                    <label for="review_text">Review:</label>
                    <textarea name="review_text" required></textarea><br>

                    <button type="submit" name="submit_review">Submit Review</button>
                </form>
            </div>
            <?php endif; ?>

            <div class="reviews-list">
                <h2>All Reviews</h2>
                <?php if (empty($reviews)): ?>
                <p>No reviews yet.</p>
                <?php else: ?>
                <?php foreach ($reviews as $review): ?>
                <div class="review">
                    <h3><?php echo htmlspecialchars($review['reviewer_name']); ?> about <?php echo htmlspecialchars($review['maid_name']); ?></h3>
                    <p>Rating: <?php echo $review['rating']; ?>/5</p>
                    <p><?php echo htmlspecialchars($review['review_text']); ?></p>
                    <small><?php echo $review['created_at']; ?></small>
                </div>
                <?php endforeach; ?>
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
