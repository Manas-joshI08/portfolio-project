<?php
session_start(); // Start the session

// Check if the user is logged in; if not, redirect to login.php
if (!isset($_SESSION['username'])) {
    header("Location: login.php"); // Redirect to login page
    exit(); // Stop further script execution
}

// Retrieve the logged-in username
$username = $_SESSION['username'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BHARAT Bus Booking</title>
    <link rel="stylesheet" href="s13.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>
<body>
    <!-- Header Section -->
    <header>
        <div class="header-left">
            <div class="hamburger-menu" onclick="toggleSidebar()">
                <i class="fas fa-bars"></i>
            </div>
            <img src="logo.jpg" alt="BHARAT Logo" class="logo">
            <h1>Bharat Bus Booking</h1>
        </div>
    </header>

    <!-- Sidebar -->
    <div id="sidebar" class="sidebar">
        <a href="index.php" class="active"><i class="fas fa-home"></i> Home</a>
        <a href="about.php"><i class="fas fa-info-circle"></i> About</a>
        <a href="contact.php"><i class="fas fa-phone"></i> Contact</a>
        <a href="filter.html"><i class="fas fa-filter"></i> Filter Buses</a>
        <a href="busschedule.php"><i class="fas fa-calendar"></i> Bus Schedule</a>
        <a href="history.html"><i class="fas fa-history"></i> History</a>
        <a href="print.php"><i class="fas fa-print"></i> Print Ticket</a>
        <div class="profile-section">
            <a href="profile.php"><i class="fas fa-user"></i> Profile</a>
            <div class="nested-profile">
                <a href="settings.html"><i class="fas fa-cog"></i> Settings</a>
                <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Log Out</a>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Hero Section -->
        <section class="hero">
            <h1>Welcome, <?php echo htmlspecialchars($username); ?>!</h1>
            <p>Your Journey Starts Here</p>
            <p>Book your tickets now and explore destinations across India.</p>
            <a href="book.php" class="cta-button">Book Now</a>
        </section>

        <!-- Features Section -->
        <section class="features">
            <h2>Why Choose Us?</h2>
            <div class="feature-grid">
                <!-- Feature 1: Easy Booking -->
                <div class="feature-item">
                    <img src="bus1.jpg" alt="Easy Booking" class="feature-image">
                    <h3>Easy Booking</h3>
                    <p>Enjoy a user-friendly booking experience tailored for your convenience.</p>
                </div>

                <!-- Feature 2: Wide Network -->
                <div class="feature-item">
                    <img src="bus3.jpg" alt="Wide Network" class="feature-image">
                    <h3>Wide Network</h3>
                    <p>Travel effortlessly across India with our extensive network of buses.</p>
                </div>

                <!-- Feature 3: Secure Payment -->
                <div class="feature-item">
                    <img src="bus2.jpg" alt="Secure Payment" class="feature-image">
                    <h3>Secure Payment</h3>
                    <p>Make hassle-free and safe payments with our trusted systems.</p>
                </div>
            </div>
        </section>

        <!-- Most Loved Routes Section -->
        <section class="most-loved-routes">
            <h2>Most Loved Routes</h2>
            <div class="routes-grid">
                <div class="route-card">
                    <h3>Delhi to Jaipur</h3>
                    <p>Price: ₹1500</p>
                    <p class="route-rating">Rating: ⭐⭐⭐⭐☆</p>
                    <button class="cta-button">Book Now</button>
                </div>
                <div class="route-card">
                    <h3>Mumbai to Ahmedabad</h3>
                    <p>Price: ₹3000</p>
                    <p class="route-rating">Rating: ⭐⭐⭐⭐⭐</p>
                    <button class="cta-button">Book Now</button>
                </div>
                <div class="route-card">
                    <h3>Bangalore to Chennai</h3>
                    <p>Price: ₹2500</p>
                    <p class="route-rating">Rating: ⭐⭐⭐⭐☆</p>
                    <button class="cta-button">Book Now</button>
                </div>
                <div class="route-card">
                    <h3>Kolkata to Darjeeling</h3>
                    <p>Price: ₹1800</p>
                    <p class="route-rating">Rating: ⭐⭐⭐⭐☆</p>
                    <button class="cta-button">Book Now</button>
                </div>
            </div>
        </section>
    </div>

    <!-- Footer -->
    <footer>
        <div class="footer-container">
            <div class="footer-section company-info">
                <h3>About Us</h3>
                <p>Bharat Bus Booking is your trusted partner for safe, affordable, and comfortable travel across India.</p>
            </div>
            <div class="footer-section quick-links">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="filter.html">Filter Buses</a></li>
                    <li><a href="schedule.html">Bus Schedule</a></li>
                    <li><a href="contact.php">Contact Us</a></li>
                </ul>
            </div>
            <div class="footer-section contact-info">
                <h3>Contact Us</h3>
                <p>Email: <a href="mailto:support@bharatbus.com">support@bharatbus.com</a></p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2025 Bharat Bus Booking. All Rights Reserved.</p>
        </div>
    </footer>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById("sidebar");
            sidebar.classList.toggle("open");
        }
    </script>
</body>
</html>
