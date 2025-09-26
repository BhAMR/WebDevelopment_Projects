<?php  
require_once("config/connection.php");
$error = "";

// Check if email is passed in the URL
$email = isset($_GET['email']) ? $_GET['email'] : '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["U_Email_id"]) && isset($_POST["new_password"])) {
        $U_Email_id = $_POST["U_Email_id"];
        $new_password = $_POST["new_password"];

        if ($U_Email_id != '' && $new_password != '') {
            $U_Email_id = mysqli_real_escape_string($conn, $U_Email_id);
            $new_password = mysqli_real_escape_string($conn, $new_password);

            // Update the password in the database
            $sql = "UPDATE user SET password = '$new_password' WHERE U_Email_id = '$U_Email_id'";
            $result = mysqli_query($conn, $sql);
            if ($result) {
                header("Location: index.php");
                exit(); // Make sure to stop further script execution after redirection
            } else {
                $error = "Failed to update password. Please try again.";
            }
        } else {
            $error = "Please fill all fields.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Blood Bank - Reset Password</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" href="images1/icons/favicon.ico"/>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .reset-container {
            background-color: #fff;
            border-radius: 12px;
            border: 2px solid #f0f0f0;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            max-width: 400px;
            width: 100%;
            padding: 40px;
            text-align: center;
        }

        .logo {
            width: 200px;
            height: 100px;
            margin-bottom: 20px;
            object-fit: contain;
            margin-bottom: 20px;
        }

        h2 {
            margin-bottom: 20px;
            color: #333;
            font-size: 24px;
        }

        .input-group {
            margin-bottom: 20px;
            text-align: left;
        }

        .input-group label {
            display: block;
            margin-bottom: 5px;
            font-size: 14px;
            color: #555;
        }

        .input-group input {
            width: 100%;
            padding: 10px;
            border-radius: 8px;
            border: 1px solid #ddd;
            font-size: 14px;
        }

        .input-group input:focus {
            border-color: #e74c3c; /* Blood Bank Red */
            outline: none;
        }

        .reset-btn {
            background-color: #3498db; /* Blood Bank Red */
            color: white;
            padding: 12px;
            width: 100%;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .reset-btn:hover {
            background-color: #c0392b;
        }

        .links {
            margin-top: 20px;
        }

        .links a {
            color: #e74c3c; /* Blood Bank Red */
            text-decoration: none;
            margin: 0 5px;
            font-size: 14px;
        }

        .links a:hover {
            text-decoration: underline;
        }

        .error-message {
            color: red;
            text-align: center;
            margin-top: 20px;
        }
    </style>
</head>
<body>

<div class="reset-container">
    <img src="images/logo.png" alt="Logo" class="logo">
    <h2>Reset Password</h2>

    <form method="POST" style="display: flex; flex-direction: column;">
        <div class="input-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="U_Email_id" placeholder="name@example.com" required value="<?php echo htmlspecialchars($email); ?>">
        </div>
        
        <div class="input-group">
            <label for="password">New Password</label>
            <input type="password" id="password" name="new_password" placeholder="New Password" required>
        </div>

        <button type="submit" class="reset-btn">Reset Password</button>

        <span class="error-message"><?php echo $error; ?></span>
    </form>

    <div class="links">
        <a href="login.php">Back to Login</a>
    </div>
</div>

</body>
</html>
