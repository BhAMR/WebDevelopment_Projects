<!DOCTYPE html>
<html lang="en">
<head>
    <title>Admin Login</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script>
        function showAlert(message) {
            alert(message);
        }
    </script>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .container {
            display: flex;
            width: 900px;
            background-color: #fff;
            border-radius: 12px;
            border: 2px solid #f0f0f0;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }


        .login-section {
            flex: 1;
            padding: 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }

        .image-section {
            flex: 1;
            height: 70vh; /* Update with your image */
            width: 20vh;/* Update with your image */
        }

        .login-section img {
            width: 200px;
            height: 100px;
            margin-bottom: 20px;
            object-fit: contain;
            border-radius: 3px;
         }

        .login-section h2 {
            color: #333;
            margin-top: 20px;
            margin-bottom: 30px;
            text-decoration: underline;
        }

        .login-section form {
            width: 100%;
        }

        .input-group {
            margin-bottom: 20px;
            width: 100%;
        }

        .input-group label {
            color: #555;
            margin-bottom: 8px;
            display: block;
        }

        .input-group input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
        }

        .login-btn {
            width: 100%;
            padding: 12px;
            background-color: #007BFF;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s;
        }

        .login-btn:hover {
            background-color: #0056b3;
        }

        .login-section .links {
            margin-top: 10px;
            color: #888;
            text-align: center;
        }

        .login-section .links a {
            color: #007BFF;
            text-decoration: none;
        }

        .login-section .links a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<?php
    require_once("config/connection.php");

    $loginError = ""; // Variable to store the error message

    if($_SERVER["REQUEST_METHOD"]=="POST") {
        if(isset($_POST["t1"]) && isset($_POST["pswd"])) {
            $username = $_POST["t1"];
            $password = $_POST["pswd"];

            if($username != "" && $password != "") {
                $query = "SELECT * FROM user WHERE U_Email_id = '".$username."' AND password='".$password."' AND Role_Id = 2";
                $result = mysqli_query($conn, $query);

                if(mysqli_num_rows($result) == 1) {
                    $row = mysqli_fetch_assoc($result);
                    $username = $row['U_Name'];
                    $id = $row['U_Id'];
                    $roleid = $row['Role_Id'];

                    if($roleid == 2) {
                        session_start();
                        $_SESSION['adminname'] = $username;
                        $_SESSION['user_id'] = $id;
                        header("Location: adminhome.php");
                    }
                } else {
                    $loginError = "Incorrect Username or Password"; // Set error message
                }
            } else {
                $loginError = "Both fields are required."; // Set error message for empty fields
            }
        }
    }
?>
<body>
    <?php
        // Show the alert if there's a login error
        if ($loginError != "") {
            echo "<script>showAlert('$loginError');</script>";
        }
    ?>

    <div class="container">
        <div class="image-section"> <!-- Add your side image here -->
        <img src="images/login.jpg" alt="logo" style="height:60vh; width:50vh; margin-left:10vh;margin-top:8vh;">
        </div>
        
        <div class="login-section">
            <img src="images/logo.png" alt="Logo">
            <h2>Admin Login</h2>

            <form method="POST">
                <div class="input-group">
                    <label for="email">Email</label>
                    <input type="text" name="t1" placeholder="Enter Email">
                </div>

                <div class="input-group">
                    <label for="password">Password</label>
                    <input type="password" name="pswd" placeholder="Enter Password">
                </div>

                <button type="submit" class="login-btn">Login</button>
            </form>

            <div class="links">
                <p>Forgot Username/Password? <a href="resetpassword.php">Reset Now</a></p>
               <!-- <p>Don't Have an Account? <a href="Registration.php">Create Now</a></p> -->
            </div>
        </div>
    </div>
</body>
</html>
