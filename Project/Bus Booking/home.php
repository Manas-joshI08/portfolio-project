<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - Bus Booking Website</title>
    <link rel="stylesheet" href="s10.css">
    <style>
        .language-btn {
            background-color: #4CAF50;
            color: white;
            border: none;
            cursor: pointer;
            margin: 0 5px;
            padding: 10px;
        }
    </style>
</head>
<body>
    <header>
        <div class="logo">
            <img src="logo.jpg" alt="Website logo">
        </div>
        <nav>
            <div class="links">
                <a href="index.php" id="homeLink">Home</a>
                <button class="language-btn" id="enBtn">English</button>
                <button class="language-btn" id="hiBtn">हिन्दी</button>
            </div>
        </nav>
    </header>
    <section class="hero">
        <div class="hero-content">
            <h1 id="heroTitle">Welcome to BHARAT Bus Booking Website</h1>
            <p id="heroDescription">Book your bus tickets easily and travel to your desired destinations with comfort and convenience.</p>
            <a href="booK.php" class="btn-hero" id="bookNow">Book Now</a>
        </div>
    </section>
    <section class="features">
        <h2 id="featuresTitle">Why Choose Us?</h2>
        <div class="feature-grid">
            <div class="feature-item">
                <img src="bus1.jpg" alt="Feature 1">
                <h3 id="feature1Title">Easy Booking</h3>
                <p id="feature1Description">Our platform offers a seamless booking experience with a user-friendly interface.</p>
            </div>
            <div class="feature-item">
                <img src="bus3.jpg" alt="Feature 2">
                <h3 id="feature2Title">Wide Network</h3>
                <p id="feature2Description">We cover a vast network of bus routes to various destinations across the country.</p>
            </div>
            <div class="feature-item">
                <img src="bus2.jpg" alt="Feature 3">
                <h3 id="feature3Title">Secure Payment</h3>
                <p id="feature3Description">Your payments are secure with our advanced encryption and security measures.</p>
            </div>
        </div>
    </section>
    <footer>
        <p>&copy; 2025 BHARAT Bus Booking Website. All rights reserved.</p>
    </footer>

    <script src="languageSwitcher.js"></script>
</body>
</html>
