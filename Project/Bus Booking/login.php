<?php
session_start();
include 'config.inc.php';

$error = ""; // Variable for error messages

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = htmlspecialchars($_POST['username']);
    $password = htmlspecialchars($_POST['password']);

    // Prepare query
    $stmt = $conn->prepare("SELECT password FROM users WHERE username = ?");
    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    // Check if username exists
    if ($result && $result->num_rows === 1) {
        $row = $result->fetch_assoc();
        $hashed_password = $row['password'];

        // Verify the password
        if (password_verify($password, $hashed_password)) {
            $_SESSION['username'] = $username; // Store username in session
            header("Location: index.php"); // Redirect after successful login
            exit();
        } else {
            $error = "Invalid password. Please try again.";
        }
    } else {
        $error = "No user found with that username.";
    }

    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="s1.css">
</head>
<body>
    <!-- Header Section with Language Toggle -->
    <header class="header">
        <div class="header-container">
            <div class="logo-container">
                <img src="logo.jpg" alt="Logo" class="logo">
                <h1 id="headerTitle">Bharat Bus Booking</h1>
            </div>
            <div class="language-buttons">
                <button class="language-btn" onclick="switchLanguage('en')">English</button>
                <button class="language-btn" onclick="switchLanguage('hi')">हिन्दी</button>
            </div>
        </div>
    </header>
    <!-- Login Form -->
    <section class="login-section">
        <div class="login-card">
            <h2 id="loginHeading">Login</h2>
            <?php if (!empty($error)): ?>
                <p class="error"><?php echo $error; ?></p>
            <?php endif; ?>
            <form method="POST" action="">
                <label for="username" id="usernameLabel">Username</label>
                <input type="text" id="username" name="username" required>
                <label for="password" id="passwordLabel">Password</label>
                <input type="password" id="password" name="password" required>
                <button type="submit" class="cta-button" id="loginButton">Login</button>
                <p id="registerPrompt">Don't have an account? <a href="register.php" id="registerLink">Register here</a></p>
                <p id="forgotPasswordPrompt"><a href="forgot.php" id="forgotPasswordLink">Forgot Password?</a></p>
            </form>
        </div>
    </section>

    <script>
        // Language Toggle Script
        const translations = {
            en: {
                headerTitle: "Bharat Bus Booking",
                loginHeading: "Login",
                usernameLabel: "Username",
                passwordLabel: "Password",
                loginButton: "Login",
                registerPrompt: "Don't have an account?",
                registerLink: "Register here",
                forgotPasswordPrompt: "Forgot Password?"
            },
            hi: {
                headerTitle: "भारत बस बुकिंग",
                loginHeading: "लॉगिन करें",
                usernameLabel: "उपयोगकर्ता नाम",
                passwordLabel: "पासवर्ड",
                loginButton: "लॉगिन",
                registerPrompt: "क्या आपके पास खाता नहीं है?",
                registerLink: "यहां रजिस्टर करें",
                forgotPasswordPrompt: "पासवर्ड भूल गए?"
            }
        };

        function switchLanguage(lang) {
            document.getElementById("headerTitle").textContent = translations[lang].headerTitle;
            document.getElementById("loginHeading").textContent = translations[lang].loginHeading;
            document.getElementById("usernameLabel").textContent = translations[lang].usernameLabel;
            document.getElementById("passwordLabel").textContent = translations[lang].passwordLabel;
            document.getElementById("loginButton").textContent = translations[lang].loginButton;
            document.getElementById("registerPrompt").textContent = translations[lang].registerPrompt;
            document.getElementById("registerLink").textContent = translations[lang].registerLink;
            document.getElementById("forgotPasswordPrompt").textContent = translations[lang].forgotPasswordPrompt;
            document.getElementById("forgotPasswordLink").textContent = translations[lang].forgotPasswordPrompt;
        }
    </script>
</body>
</html>
