<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bus Booking Website</title>
    <link rel="stylesheet" href="s3.css">
</head>
<body>
    <header>
        <div class="logo">
            <img src="logo.jpg" alt="Website logo">
        </div>
        <nav>
            <a href="login.php">Sign In</a>
            <a href="login.php">Login</a>
        </nav>
    </header>

    <div class="login-container">
        <h1>Sign-up</h1>
        <form id="signup-form" action="signup.php" method="POST">
            <label for="email"><h3>Email</h3></label>
            <input type="email" id="email" name="email" required>
            <label for="username"><h3>Username</h3></label>
            <input type="text" id="username" name="username" required>
            <label for="password"><h3>Password</h3></label>
            <input type="password" id="password" name="password" required>
            <br>
            <button type="submit">Sign Up
                <a href="index.php"></a>
            </button>
            <a href="forgot.php">Forgot Password</a>
        </form>
    </div>
    <?php
    ob_start(); // Start output buffering

    // Include the database configuration file
    include 'config.inc.php';

    // Check database connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Handle form submission
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $email = $_POST["email"];
        $username = $_POST["username"];
        $password = $_POST["password"];
        
        // Hash the password before storing it
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Insert data into the database using prepared statements
        $stmt = $conn->prepare("INSERT INTO users (email, username, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $email, $username, $hashed_password);

        if ($stmt->execute() === TRUE) {
            ob_end_clean(); // Clear the output buffer
            header("Location: index.php"); // Redirect to the index page
            exit();
        } else {
            echo "Error: " . $stmt->error;
        }

        $stmt->close();
    }
    $conn->close();
    ob_end_flush(); // End output buffering
    ?>
</body>
</html>