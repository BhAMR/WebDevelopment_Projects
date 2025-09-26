<!DOCTYPE html>
<html lang="en">
<head>
    <title>Reset Password</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script>
        function showAlert(message) {
            alert(message);
        }
    </script>
</head>
<?php
    require_once("config/connection.php");

    $resetError = ""; // Variable to store the error message
    $successMessage = ""; // Variable to store success message

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        if (isset($_POST["email"]) && isset($_POST["new_password"]) && isset($_POST["confirm_password"])) {
            $email = $_POST["email"];
            $newPassword = $_POST["new_password"];
            $confirmPassword = $_POST["confirm_password"];

            if ($email != "" && $newPassword != "" && $confirmPassword != "") {
                if ($newPassword === $confirmPassword) {
                    $query = "UPDATE user SET password='" . $newPassword . "' WHERE U_Email_id='" . $email . "'";
                    if (mysqli_query($conn, $query)) {
                        $successMessage = "Password reset successfully!";
                        header("Location: login.php");

                    } else {
                        $resetError = "Error resetting password. Please try again.";
                    }
                } else {
                    $resetError = "Passwords do not match."; // Set error message for password mismatch
                }
            } else {
                $resetError = "All fields are required."; // Set error message for empty fields
            }
        }
    }
?>
<body style="font-family: Arial, sans-serif; background-color: #f4f4f9; margin: 0; padding: 0;">
    <?php
        // Show the alert if there's a reset error
        if ($resetError != "") {
            echo "<script>showAlert('$resetError');</script>";
        }

        // Show success message if password is reset
        if ($successMessage != "") {
            echo "<script>showAlert('$successMessage');</script>";
        }
    ?>

    <div style="display: flex; justify-content: center; align-items: center; height: 100vh;">
        <div style="width: 400px; background-color: #fff;border-radius: 12px; border: 2px solid #f0f0f0; padding: 40px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);">
            <div style="text-align: center; margin-bottom: 30px;">
                <img src="images/logo.png" alt="Logo" style="width: 150px; background-color:white; border-radius:3px;">
                <u><h2 style="margin-top: 20px; color: #333;">Reset Password</h2></u>
            </div>

            <form method="POST">
                <div style="margin-bottom: 20px;">
                    <label for="email" style="display: block; color: #555; margin-bottom: 8px;">Email</label>
                    <input type="text" name="email" placeholder="Enter Email" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; font-size: 16px;">
                </div>

                <div style="margin-bottom: 20px;">
                    <label for="new_password" style="display: block; color: #555; margin-bottom: 8px;">New Password</label>
                    <input type="password" name="new_password" placeholder="Enter New Password" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; font-size: 16px;">
                </div>

                <div style="margin-bottom: 20px;">
                    <label for="confirm_password" style="display: block; color: #555; margin-bottom: 8px;">Confirm Password</label>
                    <input type="password" name="confirm_password" placeholder="Confirm New Password" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; font-size: 16px;">
                </div>

                <div style="text-align: center; margin-bottom: 20px;">
                    <button type="submit" style="background-color: #007BFF; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; font-size: 16px;">Reset Password</button>
                </div>

                <div style="text-align: center; color: #888;">Remembered your password?
                    <a href="index.php" style="text-decoration: none; color: #007BFF;"> Login Now.</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
