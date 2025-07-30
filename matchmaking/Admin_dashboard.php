<?php
session_start(); // Start the session

include 'connection.php';

// Initialize message
$popup_message = "";

// Initialize user lists
$activeUsers = [];
$inactiveUsers = [];

// Check if form is submitted for user status check or update
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['user_id'])) {
        $userId = $_POST['user_id'];

        // Query to check user profile status
        $sql = "SELECT profileStatus FROM User WHERE userId = ?";
        $stmt = $connection->prepare($sql);
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows == 1) {
            $row = $result->fetch_assoc();
            $profileStatus = $row['profileStatus'];

            if (isset($_POST['make_active'])) {
                // Update the user to active
                $updateSql = "UPDATE User SET profileStatus = 'active' WHERE userId = ?";
                $updateStmt = $connection->prepare($updateSql);
                $updateStmt->bind_param("i", $userId);
                $updateStmt->execute();
                $updateStmt->close();
                $profileStatus = 'active';
                $popup_message = "User profile status updated to active.";
            } else {
                // Display the user's current status
                $popup_message = "User ID $userId is currently $profileStatus.";
            }
        } else {
            $popup_message = "User ID not found.";
        }

        $stmt->close();
    } elseif (isset($_POST['show_active_users'])) {
        // Fetch active users
        $activeUsersSql = "SELECT userId, email FROM User WHERE profileStatus = 'active'";
        $activeUsersResult = $connection->query($activeUsersSql);
        $activeUsers = $activeUsersResult->fetch_all(MYSQLI_ASSOC);
    } elseif (isset($_POST['show_inactive_users'])) {
        // Fetch inactive users
        $inactiveUsersSql = "SELECT userId, email FROM User WHERE profileStatus = 'inactive'";
        $inactiveUsersResult = $connection->query($inactiveUsersSql);
        $inactiveUsers = $inactiveUsersResult->fetch_all(MYSQLI_ASSOC);
    }
}

// Check if logout is requested
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: home.php"); // Redirect to homepage after logout
    exit();
}

$connection->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body, html {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background-color: #f0f0f0;
            color: #333;
            background-position: center;
            background-repeat: no-repeat;
            background-size: cover;
            background-image: url(redbg.jpg);
        }

        header {
            background-color: #fff;
            padding: 10px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #ddd;
        }

        .logo img {
            height: 50px;
            width: auto;
        }

        .nav-links {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            flex-grow: 1;
        }

        .nav-links a {
            margin: 0 20px;
            text-decoration: none;
            color: #ff4e50;
            font-weight: 900;
            font-size: 1.2em;
        }

        .admin-name {
            font-size: 1.2em;
            color: #ff4e50;
            font-weight: bold;
        }

        .container {
            max-width: 1000px;
            margin: 20px auto;
            padding: 20px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .admin-dashboard header {
            width: 95%;
            text-align: center;
            font-size: 24px;
            font-weight: bold;
            color: #ff4e50;
            margin-bottom: 20px;
            border-bottom: 2px solid #ff4e50;
            padding-bottom: 10px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            font-weight: bold;
            margin-bottom: 5px;
            color: #333;
        }

        .form-group input, .form-group button {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            margin-bottom: 10px;
        }

        .form-group button {
            background-color: #ff4e50;
            color: #fff;
            cursor: pointer;
            font-weight: bold;
            transition: background-color 0.3s ease;
        }

        .form-group button:hover {
            background-color: #d63a3c;
        }

        .user-lists {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
        }

        .user-list {
            width: 48%;
            background-color: #f9f9f9;
            padding: 15px;
            border-radius: 5px;
            box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
        }

        .user-list h3 {
            text-align: center;
            color: #333;
            margin-bottom: 15px;
        }

        .user-list ul {
            list-style-type: none;
            padding: 0;
        }

        .user-list li {
            padding: 8px;
            border-bottom: 1px solid #ddd;
        }

        .user-list li:last-child {
            border-bottom: none;
        }
        
        footer {
            background-color: #ffe4e1;
            padding: 40px 20px;
            color: #000;
        }

        .footer-content {
            display: flex;
            flex-direction: column;
            align-items: center;
            max-width: 1200px;
            margin: 0 auto;
        }

        @media (min-width: 768px) {
            .footer-content {
                flex-direction: row;
                justify-content: space-between;
            }
        }

        .quick-links, .subscribe, .keep-in-touch {
            flex: 1;
            margin: 20px;
            text-align: center;
        }

        .quick-links h3, .subscribe h3, .keep-in-touch h3 {
            font-size: 1.5em;
            margin-bottom: 10px;
            color: #ff69b4;
        }

        .nav-links a.upgrade {
            display: inline-block;
            background-color:  #c6390a; 
            color: #fff; 
            padding: 5px 10px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
        }

        .btn-large {
    display: inline-block;
    width: 150px; /* Set a fixed width for square shape */
    height: 150px; /* Set a fixed height for square shape */
    font-size: 1em;
    color: #fff;
    background-color: #ff4e50;
    border: none;
    border-radius: 10px; /* Rounded corners */
    cursor: pointer;
    text-align: center;
    line-height: 150px; /* Center text vertically */
    margin: 10px;
    text-decoration: none; /* Remove underline */
    font-weight: bold;
    transition: background-color 0.3s ease;
}

.btn-large:hover {
    background-color: #d63a3c;
}

.button-container {
    display: flex;
    justify-content: center; /* Center the buttons horizontally */
    margin-top: 20px;
}

.user-list {
    margin-top: 20px;
}

        .quick-links ul {
            list-style: none;
            padding: 0;
        }

        .quick-links ul li {
            margin-bottom: 10px;
        }

        .quick-links ul li a {
            text-decoration: none;
            color: #000;
            font-size: 1em;
            transition: color 0.3s ease;
        }

        .quick-links ul li a:hover {
            color: #ff69b4;
        }

        .subscribe {
            text-align: center;
        }

        .subscribe-logo {
            width: 200px;
            height: auto;
            margin: 10px auto;
        }

        .keep-in-touch p {
            margin: 0 0 10px;
        }

        .social-icons a {
            text-decoration: none;
            color: #ff69b4;
            font-size: 1.5em;
            margin: 0 5px;
            transition: color 0.3s ease;
        }

        .social-icons a:hover {
            color: #ff1493;
        }

        .copyright {
            text-align: center;
            padding: 10px;
            background-color: #ffc0cb;
            margin-top: 20px;
        }

        .copyright p {
            margin: 0;
            font-size: 0.9em;
        }

        .copyright a {
            text-decoration: none;
            color: #000;
            transition: color 0.3s ease;
        }

        .copyright a:hover {
            color: #ff69b4;
        }

        .popup {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            justify-content: center;
            align-items: center;
        }

        .popup-content {
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .popup-content h2 {
            margin: 0 0 10px;
        }

        .popup-content .close-popup {
            background: #ff4e50;
            color: #fff;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .popup-content .close-popup:hover {
            background: #d63a3c;
        }

    </style>
</head>
<body>
<header>
    <div class="logo">
        <img src="logo.png" alt="Logo">
    </div>
    <nav class="nav-links">
        <a href="home.php">Home</a>
        <div class="admin-name">
            <?php echo isset($_SESSION['admin_username']) ? htmlspecialchars($_SESSION['admin_username']) : 'Admin'; ?>
        </div>
    </nav>
</header>

<div class="container">
    <div class="admin-dashboard">
        <header>Admin Dashboard</header>

        <form id="user-status-form" method="POST" action="">
            <div class="form-group">
                <label for="user_id">Enter User ID</label>
                <input type="number" name="user_id" id="user_id" placeholder="Enter User ID" required>
            </div>
            <div class="form-group">
                <button type="submit" name="check_status">Check Status</button>
            </div>
            <div class="form-group">
                <button type="submit" name="make_active">Activate User</button>
            </div>
        </form>

        <div id="popup" class="popup-message">
            <?php echo htmlspecialchars($popup_message); ?>
        </div>

        <!-- Button Container -->
        <div class="button-container">
            <form method="POST" action="">
                <button type="submit" name="show_active_users" class="btn-large">Show Active Users</button>
            </form>
            <form method="POST" action="">
                <button type="submit" name="show_inactive_users" class="btn-large">Show Inactive Users</button>
            </form>
        </div>

        <div class="user-list">
            <?php if (!empty($activeUsers)): ?>
                <h3>Active Users</h3>
                <ul>
                    <?php foreach ($activeUsers as $user): ?>
                        <li>User ID: <?php echo htmlspecialchars($user['userId']); ?>, Email: <?php echo htmlspecialchars($user['email']); ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <?php if (!empty($inactiveUsers)): ?>
                <h3>Inactive Users</h3>
                <ul>
                    <?php foreach ($inactiveUsers as $user): ?>
                        <li>User ID: <?php echo htmlspecialchars($user['userId']); ?>, Email: <?php echo htmlspecialchars($user['email']); ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>

        <form id="logout-form" method="GET" action="">
            <div class="form-group">
                <button type="submit" name="logout" class="form-group">Logout</button>
            </div>
        </form>
    </div>
</div>

<!-- Popup HTML -->
<div class="popup">
    <div class="popup-content">
        <h2></h2>
        <button class="ok-button" onclick="closePopup()">OK</button>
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
<script>
    function showPopup(message) {
        const popup = document.querySelector('.popup');
        popup.querySelector('h2').textContent = message;
        popup.style.display = 'flex';
    }

    function closePopup() {
        document.querySelector('.popup').style.display = 'none';
    }

    // Check if there is a message to show
    window.onload = function() {
        const message = "<?php echo isset($popup_message) ? htmlspecialchars($popup_message) : ''; ?>";
        if (message) {
            showPopup(message);
        }
    };
</script>
</body>
</html>