<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment - Bus Booking Website</title>
    <link rel="stylesheet" href="s11.css">
</head>
<body>
    <header>
        <div class="logo">
            <img src="logo.jpg" alt="Website logo">
        </div>
        <nav>
            <div class="links">
                <a href="login.php">Sign In</a>
                <a href="sign-up.php">Sign Up</a>
                <a href="contact.php">Contact Us</a>
                <a href="about.php">About Us</a>
            </div>
        </nav>
    </header>
    <div class="payment-container">
        <div class="payment-form">
            <h1>Payment</h1>
            <form id="payment-form" method="post" action="process_payment.php">
                <div class="form-group">
                    <label for="cardholder-name">Cardholder Name</label>
                    <input type="text" id="cardholder-name" name="cardholder-name" required>
                </div>
                <div class="form-group">
                    <label for="card-number">Card Number</label>
                    <input type="text" id="card-number" name="card-number" required>
                </div>
                <div class="form-group">
                    <label for="expiry-date">Expiry Date</label>
                    <input type="text" id="expiry-date" name="expiry-date" placeholder="MM/YY" required>
                </div>
                <div class="form-group">
                    <label for="cvv">CVV</label>
                    <input type="text" id="cvv" name="cvv" required>
                </div>
                <button type="submit" class="btn">Pay Now</button>
            </form>
        </div>
    </div>
</body>
</html>
