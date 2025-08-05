<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password</title>
    <link rel="stylesheet" href="s1.css">
</head>
<body>
    <div class="container">
        <h2>Forgot Password</h2>
        <!-- Form for the user to enter their email -->
        <form action="forgot_password.php" method="POST">
            <label for="email">Enter your registered email:</label>
            <input type="email" id="email" name="email" placeholder="Your email" required>
            <button type="submit">Reset Password</button>
        </form>
        <?php
require 'config.inc.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];

    try {
        // Check if email exists
        $query = "SELECT id FROM users WHERE email = ?";
        $stmt = $db->prepare($query);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            // Generate token and expiration
            $token = bin2hex(random_bytes(32));
            $expires = date("Y-m-d H:i:s", strtotime('+1 hour'));

            // Update database
            $updateQuery = "UPDATE users SET reset_token = ?, token_expires = ? WHERE email = ?";
            $updateStmt = $db->prepare($updateQuery);
            $updateStmt->bind_param("sss", $token, $expires, $email);
            $updateStmt->execute();

            // Send reset email
            $resetLink = "http://localhost/bus/php/resetpassword.php?token=" . $token;
            if (mail($email, "Password Reset Request", "Click here to reset your password: $resetLink")) {
                echo "<p style='color: green;'>If this email exists in our system, you'll receive a reset link shortly.</p>";
            } else {
                error_log("Failed to send email to: $email"); // For debugging
                echo "<p style='color: red;'>Failed to send reset email. Please try again later.</p>";
            }
        } else {
            echo "<p style='color: green;'>If this email exists in our system, you'll receive a reset link shortly.</p>";
        }
    } catch (Exception $e) {
        error_log($e->getMessage());
        echo "<p style='color: red;'>An error occurred. Please try again later.</p>";
    }
}
?>

    </div>
</body>
</html>
