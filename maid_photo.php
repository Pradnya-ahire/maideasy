no<?php
include 'includes/auth.php';

requireLogin();
$user = getCurrentUser();
if ($user['user_type'] != 'customer') {
    header('Location: dashboard_maid.php');
    exit;
}

if (!isset($_GET['photo'])) {
    header('Location: dashboard_customer.php');
    exit;
}

$photo = $_GET['photo'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maid Photo - Maid Finder</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .photo-container {
            text-align: center;
            margin-top: 2rem;
        }
        .photo-container img {
            max-width: 90%;
            height: auto;
            border-radius: 15px;
        }
        .back-button {
            display: inline-block;
            margin-top: 1.5rem;
            padding: 0.5rem 1rem;
            background: #6a5acd;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .back-button:hover {
            background: #483d8b;
        }
    </style>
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
        <section class="photo-container">
            <img src="<?php echo htmlspecialchars($photo); ?>" alt="Maid Photo">
            <br>
            <a href="dashboard_customer.php" class="back-button">Go Back</a>
        </section>
    </main>

    <footer>
        <p>&copy; 2023 Maid Finder. All rights reserved.</p>
    </footer>
</body>
</html>
