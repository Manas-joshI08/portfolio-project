<?php
// Start session
session_start();

// Redirect to login if not logged in
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// Retrieve session data
$username = $_SESSION['username'];
$profilePhoto = $_SESSION['profile_photo'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <header class="header">
        <div class="header-container">
            <img src="images/logo.jpg" alt="Site Logo" class="logo">
            <h1>Welcome, <?php echo htmlspecialchars($username); ?>!</h1>
        </div>
    </header>
    <main class="profile-main">
        <div class="profile-card">
            <img src="images/<?php echo htmlspecialchars($profilePhoto); ?>" alt="Profile Photo" class="profile-photo">
            <h2 class="profile-name"><?php echo htmlspecialchars($username); ?></h2>
            <p class="profile-role">Logged-In User</p>
            <div class="profile-options">
                <a href="#" class="profile-option">View Bookings</a>
                <a href="#" class="profile-option">Edit Profile</a>
                <a href="logout.php" class="profile-option">Logout</a>
            </div>
        </div>
    </main>
    <footer class="footer">
        <p>&copy; 2025 Bharat Bus Booking. All Rights Reserved.</p>
    </footer>
</body>
</html>
