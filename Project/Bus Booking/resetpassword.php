<?php
require 'config.inc.php';

// Get token from URL
$token = $_GET['token'] ?? '';

try {
    // Verify token before showing the form
    $query = "SELECT email FROM users WHERE reset_token = ? AND token_expires > NOW()";
    $stmt = $db->prepare($query);
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        // Redirect if token is invalid or expired
        header("Location: forgot_password.php");
        exit();
    }

    $email = $result->fetch_assoc()['email'];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Process reset password form
        $newPassword = password_hash($_POST['password'], PASSWORD_DEFAULT);

        // Update password and clear token
        $updateQuery = "UPDATE users SET password = ?, reset_token = NULL, token_expires = NULL WHERE email = ?";
        $updateStmt = $db->prepare($updateQuery);
        $updateStmt->bind_param("ss", $newPassword, $email);
        $updateStmt->execute();

        // Redirect to login page
        header("Location: login.php");
        exit();
    } else {
        // Display reset form
        echo '
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Reset Password</title>
            <link rel="stylesheet" href="s1.css">
        </head>
        <body>
            <div class="container">
                <h2>Reset Password</h2>
                <form action="resetpassword.php" method="POST">
                    <input type="hidden" name="token" value="' . htmlspecialchars($token) . '">
                    <label for="password">Enter your new password:</label>
                    <input type="password" id="password" name="password" placeholder="New password" required>
                    <button type="submit">Reset Password</button>
                </form>
            </div>
        </body>
        </html>';
    }
} catch (Exception $e) {
    error_log($e->getMessage());
    echo "<p style='color: red;'>An error occurred. Please try again later.</p>";
}
?>
