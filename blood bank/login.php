<!DOCTYPE html>
<html lang="en">
<head>
    <title>Blood Bank Login</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" href="images/icons/favicon.ico"/>
</head>
<body style="font-family: Arial, sans-serif; margin: 0; padding: 0; background-color: #f4f4f4; display: flex; justify-content: center; align-items: center; height: 100vh;">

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
                    echo "<script>alert('Invalid email or password..')</script>";
                }
            } else {
                echo "<script>alert('Values are null..')</script>";
            }
        } else {
            echo "<script>alert('Values not set..')</script>";
        }
    }
?>

<div style="display: flex; width: 900px; background-color: white; border-radius: 12px; border: 2px solid #f0f0f0; box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1); overflow: hidden;">
    <div style="flex: 1; background-image: url('images/img-01.png'); background-size: cover; background-position: center;"></div>

    <div style="flex: 1; padding: 40px; text-align: center; background-color: #fff;">
        <img src="images/logo.png" alt="Logo" style="width: 200px; height: 100px; margin-bottom: 20px; object-fit: contain;">
        <u><h2>Bloodbank Login</h2></u>

        <form action="" method="post">
            <div style="margin-bottom: 20px; text-align: left;">
                <label for="email" style="display: block; margin-bottom: 5px; font-size: 14px; color: #555;">Email</label>
                <input type="text" id="email" name="t1" placeholder="Enter your email" required style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid #ddd; font-size: 14px;">
            </div>

            <div style="margin-bottom: 20px; text-align: left;">
                <label for="password" style="display: block; margin-bottom: 5px; font-size: 14px; color: #555;">Password</label>
                <input type="password" id="password" name="pswd" placeholder="Enter your password" required style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid #ddd; font-size: 14px;">
            </div>

            <button type="submit" style="background-color: #3498db; color: white; padding: 12px; width: 100%; border: none; border-radius: 8px; font-size: 16px; font-weight: bold; cursor: pointer; transition: background-color 0.3s;">Login</button>
        </form>

        <div style="margin-top: 20px;">
            <a href="resetpassword.php" style="color: #3498db; text-decoration: none; font-size: 14px;">Forgot Password?</a> 
         <!--   <a href="RegistrationClient.php" style="color: #3498db; text-decoration: none; font-size: 14px;">Create Account</a> -->
        </div>
    </div>
</div>

</body>
</html>
