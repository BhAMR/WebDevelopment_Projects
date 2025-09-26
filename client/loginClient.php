<!DOCTYPE html>
<html lang="en">
<head>
    <title>Login</title>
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

        .wrapper {
            display: flex;
            width: 900px;
            background-color: white;
            border-radius: 12px;
            border: 2px solid #f0f0f0;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .image-section {
            flex: 1;
            background-image: url('images/loginimg.webp'); /* Replace with your image */
            background-size: cover;
            background-position: center;
        }

        .login-container {
            flex: 1;
            padding: 40px;
            text-align: center;
            background-color: #fff;
        }

        .logo {
            width: 200px;
            height: 100px;
            margin-bottom: 20px;
            object-fit: contain;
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
            border-color: #3498db;
            outline: none;
        }

        .login-btn {
            background-color: #3498db;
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

        .login-btn:hover {
            background-color: #2980b9;
        }

        .links {
            margin-top: 20px;
        }

        .links a {
            color: #3498db;
            text-decoration: none;
            margin: 0 5px;
            font-size: 14px;
        }

        .links a:hover {
            text-decoration: underline;
        }

        .error-message {
            color: red;
            margin-top: -90vh;
        }
    </style>
</head>
<body>

<?php
require_once("config/connection.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["t1"]) && isset($_POST["pswd"])) {
        $username = $_POST["t1"];
        $password = $_POST["pswd"];

        if ($username != "" && $password != "") {
            $query = "SELECT * FROM user WHERE U_Email_id = '".$username."' AND password = '".$password."'";
            $result = mysqli_query($conn, $query);

            if (mysqli_num_rows($result) == 1) {
                $row = mysqli_fetch_assoc($result);
                $username = $row['U_Name'];
                $id = $row['U_Id'];
                $roleid = $row['Role_Id'];
                $query1 = "SELECT * FROM `blood_bank` WHERE U_Id = '".$id."'";
                $result1 = mysqli_query($conn, $query1);
                $row1 = mysqli_fetch_assoc($result1);

                $bloodbankid = $row1 ? $row1['B_Id'] : null;

                session_start();
                if ($roleid == 1) {
                    $_SESSION['username'] = $username;
                    $_SESSION['user_id'] = $id;
                    header("Location:index.php");
                } else if ($roleid == 3) {
                    $_SESSION['blood_bank'] = $username;
                    $_SESSION['blood_bank_user'] = $id;
                    $_SESSION['blood_bank_id'] = $bloodbankid;
                    header("Location:../blood bank/home.php");
                }
            } else {
                //echo "<div class='error-message'>Error in Login</div>";
                echo "<script>alert('Invalid email or password..')</script>";
            }
        } else {
            //echo "<div class='error-message'>Value is NULL</div>";
            echo "<script>alert('Values are null..')</script>";

        }
    } else {
        //echo "<div class='error-message'>Value not set</div>";
        echo "<script>alert('Values not set..')</script>";

    }
}
?>

<div class="wrapper">
    <div class="image-section"></div>

    <div class="login-container">
        <img src="images/logo.png" alt="Logo" class="logo">
        <u><h2>User Login</h2></u>

        <form action="" method="post">
            <div class="input-group">
                <label for="email">Email</label>
                <input type="text" id="email" name="t1" placeholder="Enter your email" required>
            </div>

            <div class="input-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="pswd" placeholder="Enter your password" required>
            </div>

            <button type="submit" class="login-btn">Login</button>
        </form>

        <div class="links">
            <a href="resetpassword.php">Forgot Password?</a> |
            <a href="RegistrationClient.php">Create Account</a>
        </div>
    </div>
</div>

</body>
</html>
