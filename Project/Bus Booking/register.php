<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'config.inc.php';

// Start the session at the beginning of the script
session_start();

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $lastname = $_POST["lastname"];
    $email = $_POST["email"];
    $password = $_POST["password"];
    
    // Hash the password before storing it
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Insert data into the database using prepared statements
    $stmt = $conn->prepare("INSERT INTO users (username, lastname, email, password) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $username, $lastname, $email, $hashed_password);

    if ($stmt->execute() === TRUE) {
        // Store username in session
        $_SESSION['username'] = $username;

        // Redirect to the index page after successful registration
        header("Location:index.php");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bus Booking Registration</title>
    <link rel="stylesheet" href="s7.css">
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
            <a href="login.php">Sign In</a>
            <a href="sign.php">Sign Up</a>
            <button class="language-btn" id="enBtn">English</button>
            <button class="language-btn" id="hiBtn">हिन्दी</button>
        </nav>
    </header>
    <div class="registration-container">
        <div class="registration-form">
            <h1 id="registerTitle">Register</h1>
            <form id="registration-form" method="post" action="">
                <div class="form-group">
                    <label for="username" id="usernameLabel">Username</label>
                    <input type="text" id="username" name="username" required>
                </div>
                <div class="form-group">
                    <label for="lastname" id="lastnameLabel">Last Name</label>
                    <input type="text" id="lastname" name="lastname" required>
                </div>
                <div class="form-group">
                    <label for="email" id="emailLabel">Email</label>
                    <input type="email" id="email" name="email" required>
                </div>
                <div class="form-group">
                    <label for="password" id="passwordLabel">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>
                <button type="submit" class="btn" id="registerButton">Register</button>
                
            </form>
        </div>
    </div>
    <script src="languageSwitcher.js"></script>
</body>
</html>
