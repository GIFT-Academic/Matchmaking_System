<?php
session_start();
require 'connection.php'; // Include your database connection

// Check if user_id is set in session
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php'); // Redirect to login page if not logged in
    exit();
}

$userId = $_SESSION['user_id']; // Assume user_id is stored in session

// Fetch user data from the database
$query = "SELECT name, email, profileStatus, image FROM User WHERE userId = ?";
$stmt = $connection->prepare($query);

if ($stmt === false) {
    die('Prepare failed: ' . htmlspecialchars($connection->error));
}

$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// Check if user data was fetched
if ($user === null) {
    die('User not found.');
}

// Determine if the profileStatus is active
$isProfileActive = ($user['profileStatus'] === 'active');

// Fetch premium status
$paymentQuery = "SELECT status FROM Payment WHERE userId = ? ORDER BY date DESC LIMIT 1";
$paymentStmt = $connection->prepare($paymentQuery);

if ($paymentStmt === false) {
    die('Prepare failed: ' . htmlspecialchars($connection->error));
}

$paymentStmt->bind_param("i", $userId);
$paymentStmt->execute();
$paymentResult = $paymentStmt->get_result();
$payment = $paymentResult->fetch_assoc();

// Assuming $payment is fetched from the database
// Ensure $payment is initialized properly
if (isset($payment) && is_array($payment)) {
    // Determine if user is a premium member
    $isPremium = isset($payment['status']) && $payment['status'] === 'Paid';
    $_SESSION['user_is_premium'] = $isPremium;
} else {
    // Handle the case where $payment is not set or is not an array
    $_SESSION['user_is_premium'] = false; // Default to not premium if data is not available
}

// Check if logout is requested
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: home.php"); // Redirect to homepage after logout
    exit();
}
// Close statements
$stmt->close();
$paymentStmt->close();

// Close connection
$connection->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="profile.css">
</head>
<body>

<header style="background-image: url(redbg.jpg);">
    <div class="logo">
        <img src="logo.png" alt="Logo">
    </div>
    <div class="nav-links">
        <a href="Profilefull.php">Profile</a>
        <!-- Conditionally display the upgrade plan button -->
        <?php if (!$isProfileActive): ?>
            <a href="paymentplans.php" class="upgrade">Upgrade Plan</a>
        <?php endif; ?>
        <form id="logout-form" method="GET" action="">
            <div class="form-group">
                <button type="submit" name="logout" class="logout">Logout</button>
            </div>
        </form>
    </div>
</header>

<div class="container">
    <div class="profile-header">
        <img src="<?= htmlspecialchars($user['image'] ?? 'g1.jpg') ?>" alt="Profile Picture" id="profile-picture">
        <h2><?= htmlspecialchars(ucwords($user['name'] ?? 'Name not available')) ?></h2>
        <p>Status: <?= $isProfileActive ? 'Active Profile' : 'Inactive Profile' ?></p>
    </div>

    <!-- Additional user information -->
    <div class="user-info">
        <p>Email: <?= htmlspecialchars($user['email'] ?? 'Email not available') ?></p>
    </div>

    <div class="matches-section">
        <?php
        $profiles = [
            [
                "name" => "Ayesha",
                "age" => 28,
                "location" => "Lahore, Pakistan",
                "religion" => "Muslim (Hanafi)",
                "profession" => "Software Engineer",
                "education" => "Masters",
                "image" => "p1.jpg",
                "profileLink" => "AyeshaPro.html"
            ],
            [
                "name" => "Ali",
                "age" => 30,
                "location" => "Karachi, Pakistan",
                "religion" => "Muslim (Shafi)",
                "profession" => "Doctor",
                "education" => "Bachelors",
                "image" => "pic3.jpg",
                "profileLink" => "Alipro.html"
            ],
            [
                "name" => "Sara",
                "age" => 25,
                "location" => "Islamabad, Pakistan",
                "religion" => "Muslim (Maliki)",
                "profession" => "Teacher",
                "education" => "Masters",
                "image" => "g2.jpg",
                "profileLink" => "Sarapro.html"
            ],
        ];

        foreach ($profiles as $profile) {
            echo '<div class="match-card">';
            echo '<div class="profile-card">';
            echo '<img src="' . htmlspecialchars($profile['image']) . '" alt="Profile Picture">';
            echo '<h3>' . htmlspecialchars($profile['name']) . '</h3>';
            echo '<p>Single | ' . htmlspecialchars($profile['age']) . ' Years</p>';
            echo '<p>' . htmlspecialchars($profile['location']) . '</p>';
            echo '<p>' . htmlspecialchars($profile['religion']) . ' | ' . htmlspecialchars($profile['profession']) . '</p>';
            echo '<p>' . htmlspecialchars($profile['education']) . '</p>';

            // Show upgrade message if profile is inactive
            if ($isProfileActive) {
                echo '<a href="' . htmlspecialchars($profile['profileLink']) . '" class="contact-btn">Full Profile</a>';
            } else {
                echo '<p class="upgrade-message">To view full profiles, please <a href="paymentplans.php">upgrade your plan</a>.</p>';
            }

            echo '</div>';
            echo '</div>';
        }
        ?>
    </div>
</div>

<footer>
    <div class="footer-content">
        <div class="quick-links">
            <h3>Quick Links</h3>
            <ul>
                <li><a href="home.php">Home</a></li>
                <li><a href="About.html">About</a></li>
                <li><a href="Contact.html">Contact Us</a></li>
            </ul>
        </div>
        <div class="subscribe">
            <img src="logo.png" alt="Logo" class="subscribe-logo">
        </div>
        <div class="keep-in-touch">
            <h3>Keep in Touch</h3>
            <p>cheema8044@gmail.com</p>
            <div class="social-icons">
                <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                <a href="#" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                <a href="#" aria-label="LinkedIn"><i class="fab fa-linkedin"></i></a>
                <a href="#" aria-label="Pinterest"><i class="fab fa-pinterest"></i></a>
            </div>
        </div>
    </div>
    <div class="copyright">
        <p>© 2024 Matchmaking. All Rights Reserved | Developed by <a href="#">Maida Butt</a>, <a href="#">Noman Cheema</a></p>
    </div>
</footer>

</body>
</html>
