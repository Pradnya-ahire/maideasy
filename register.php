for
<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include 'includes/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $user_type = $_POST['user_type'];

    // Check if email exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        $error = "Email already registered.";
    } else {
        // Insert user
        $stmt = $pdo->prepare("INSERT INTO users (name, email, phone, address, password, user_type) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$name, $email, $phone, $address, $password, $user_type]);
        $user_id = $pdo->lastInsertId();

        if ($user_type == 'maid') {
            $type = $_POST['type'];
            $experience = $_POST['experience'];
            $location = $_POST['location'];
            $cost_per_hour = $_POST['cost_per_hour'];

            // Handle photo upload
            if (isset($_FILES['photo']) && $_FILES['photo']['error'] == UPLOAD_ERR_OK) {
                $photo_tmp = $_FILES['photo']['tmp_name'];
                $photo_name = basename($_FILES['photo']['name']);
                $photo_ext = strtolower(pathinfo($photo_name, PATHINFO_EXTENSION));
                $allowed_ext = ['jpg', 'jpeg', 'png', 'gif'];

                if (in_array($photo_ext, $allowed_ext)) {
                    $new_photo_name = uniqid('maid_', true) . '.' . $photo_ext;
                    $upload_dir = 'images/maids/';
                    if (!is_dir($upload_dir)) {
                        mkdir($upload_dir, 0755, true);
                    }
                    $upload_path = $upload_dir . $new_photo_name;
                    if (move_uploaded_file($photo_tmp, $upload_path)) {
                        $photo_path = $upload_path;
                    } else {
                        $photo_path = null;
                    }
                } else {
                    $photo_path = null;
                }
            } else {
                $photo_path = null;
            }

            $stmt = $pdo->prepare("INSERT INTO maids (user_id, type, experience, location, cost_per_hour, photo) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$user_id, $type, $experience, $location, $cost_per_hour, $photo_path]);
        }

        $success = "Registration successful! <a href='login.php'>Login here</a>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Maid Finder</title>
<link rel="stylesheet" href="css/style.css">
</head>

<body>
    <header>
        <nav>
            <div class="logo">Maid Finder</div>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="about.html">About Us</a></li>
                <li><a href="reviews.php">Reviews</a></li>
                <li><a href="login.php">Login</a></li>
                <li><a href="register.php" class="active">Register</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <section class="register-section">
            <h1>Register</h1>
            <?php if (isset($error)): ?>
            <p class="error"><?php echo $error; ?></p>
            <?php endif; ?>
            <?php if (isset($success)): ?>
            <div id="notification" class="notification success">
                <?php echo $success; ?>
            </div>
            <?php endif; ?>
<form method="POST" enctype="multipart/form-data">
                <label for="name">Name:</label>
                <input type="text" name="name" required><br>

                <label for="email">Email:</label>
                <input type="email" name="email" required><br>

                <label for="phone">Phone:</label>
                <input type="text" name="phone" required><br>

                <label for="address">Home Address (where you live):</label>
                <textarea name="address" placeholder="Enter your home address" required></textarea><br>

                <label for="password">Password:</label>
                <input type="password" name="password" required><br>

                <label for="user_type">User Type:</label>
                <select name="user_type" id="user_type" required>
                    <option value="customer">Customer</option>
                    <option value="maid">Maid</option>
                </select><br>

                <div id="maid_fields" style="display: none;">
                    <label for="type">Service Type:</label>
                    <select name="type" required>
                        <option value="cook">Cook</option>
                        <option value="cleaner">Cleaner</option>
                        <option value="babysitter">Babysitter</option>
                        <option value="caretaker">Caretaker</option>
                    </select><br>

                    <label for="experience">Experience (years):</label>
                    <input type="number" name="experience" required><br>

                    <label for="location">Service Location (area where you provide services):</label>
                    <input type="text" name="location" placeholder="Enter your service location" required><br>

                    <label for="cost_per_hour">Cost Per Hour (in Rupees):</label>
                    <input type="number" name="cost_per_hour" step="0.01" min="0" required><br>

                    <label for="photo">Photo (for identification):</label>
                    <input type="file" name="photo" accept="image/*" required><br>

            </div>

                <button type="submit">Register</button>
            </form>
        </section>
    </main>

    <footer>
        <p>&copy; 2023 Maid Finder. All rights reserved.</p>
    </footer>

    <script src="js/script.js"></script>
    <script>
        document.getElementById('user_type').addEventListener('change', function() {
            var maidFields = document.getElementById('maid_fields');
            var maidInputs = maidFields.querySelectorAll('input, select');
            if (this.value === 'maid') {
                maidFields.style.display = 'block';
                maidInputs.forEach(function(input) {
                    input.setAttribute('required', 'required');
                });
            } else {
                maidFields.style.display = 'none';
                maidInputs.forEach(function(input) {
                    input.removeAttribute('required');
                });
            }
        });
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var notification = document.getElementById('notification');
            if (notification) {
                notification.style.display = 'block';
                setTimeout(function() {
                    notification.style.display = 'none';
                }, 5000); // Hide after 5 seconds
            }
        });

        // Phone number validation
        document.querySelector('form').addEventListener('submit', function(e) {
            var phone = document.querySelector('input[name="phone"]').value;
            if (phone.length !== 10 || !/^\d{10}$/.test(phone)) {
                alert('Phone number must be exactly 10 digits.');
                e.preventDefault();
            }
        });
    </script>
</body>
</html>
