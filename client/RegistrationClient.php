<?php 
require_once("config/connection.php");
$error = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["U_Name"], $_POST["U_Contactno"], $_POST["U_Email_id"], $_POST["U_Address"], $_POST["U_Age"], $_POST["Area_Id"], $_POST["Group_Id"], $_POST["Role_Id"], $_POST["password"])) {
        
        $U_Name = $_POST["U_Name"];
        $U_Contactno = $_POST["U_Contactno"];
        $U_Email_id = $_POST["U_Email_id"];
        $U_Address = $_POST["U_Address"];
        $U_Age = $_POST["U_Age"];
        $Area_Id = $_POST["Area_Id"];
        $Group_Id = $_POST["Group_Id"];        
        $Role_Id = $_POST["Role_Id"];
        $password = $_POST["password"];

        if ($U_Name && $U_Contactno && $U_Email_id && $U_Address && $U_Age && $Area_Id && $Group_Id && $Role_Id && $password) {
            $u_Name = mysqli_real_escape_string($conn, $U_Name);
            $U_Cntactno = mysqli_real_escape_string($conn, $U_Contactno);
            $U_Email = mysqli_real_escape_string($conn, $U_Email_id);
            $U_Address = mysqli_real_escape_string($conn, $U_Address);
            $U_Age = mysqli_real_escape_string($conn, $U_Age);
            $Area_Id = mysqli_real_escape_string($conn, $Area_Id);
            $Group_Id = mysqli_real_escape_string($conn, $Group_Id);
            $Role_Id = mysqli_real_escape_string($conn, $Role_Id);
            $password = mysqli_real_escape_string($conn, $password);

            if ($U_Age >= 18) {
                $check_query = "SELECT * FROM user WHERE U_Email_id = '$U_Email' AND Role_Id = '$Role_Id'";
                $check_result = mysqli_query($conn, $check_query);
                
                if (mysqli_num_rows($check_result) > 0) {
                    $error = "Email is already registered with the User role.";
                } else {
                    $sql = "INSERT INTO user (U_Name, U_Contactno, U_Email_id, U_Address, U_Age, Area_Id, Group_Id, Role_Id, password) 
                            VALUES ('$u_Name', '$U_Cntactno', '$U_Email', '$U_Address', '$U_Age', '$Area_Id', '$Group_Id', '$Role_Id', '$password')";
                    $result = mysqli_query($conn, $sql);
                    if ($result) {
                        header("Location: loginClient.php");
                        exit(); 
                    } else {
                        $error = "Failed to register. Please try again.";
                    }
                }
            } else {
                $error = "Age should be greater than 18.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Register</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" href="images1/icons/favicon.ico"/>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f0f0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 10px;
            margin-top: 20vh;
            margin-bottom: 20vh;
        }
        .wrapper {
            display: flex;
            height: 135vh;
            width: 900px;
            background-color: white;
            border-radius: 10px;
            border: 2px solid #f0f0f0;

            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            margin-top: 10vh;
            margin-bottom: 10vh;
        }
        .image-section {
            flex: 1;
            background-image: url('images/signup.webp');
            background-size: cover;
            background-position: center;
            margin-top: 20vh;
            height: 60vh;
            width: 50vh;
        }
        .form-section {
            flex: 1;
            padding: 40px;
            background-color: #ebcce1;
        }
        .form-section h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }
        .form-section input, .form-section select {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            width: 100%;
            margin-bottom: 15px;
        }
        .form-section button {
            background-color: #3498db;
            width: 100%;
            border: none;
            border-radius: 5px;
            padding: 10px;
            color: white;
            cursor: pointer;
            font-size: 18px;
            font-weight: 600;
            transition: background-color 0.5s;
        }
        .form-section button:hover {
            background-color: #2980b9;
        }
        .form-section .error {
            color: red;
            text-align: center;
            margin-bottom: 15px;
        }
        .form-section .login-link {
            text-align: center;
            margin-top: 10px;
        }
        .form-section .login-link a {
            color: #007bff;
            text-decoration: none;
        }
    </style>
</head>
<body>

<div class="wrapper">
    <div class="image-section"></div>

    <div class="form-section">
        
        <u><h2>Registration Form</h2></u>
        <form method="POST">
            <div>
                <label>Name</label>
                <input type="text" name="U_Name" placeholder="Name"  style="width: 65vh;" required>
            </div>
            <div>
                <label>Contact No</label>
                <input type="number" name="U_Contactno" pattern="\d{10}" maxlength="10"  placeholder="Contact No" style="width: 65vh;" required>
            </div>
            <div>
                <label>Email</label>
                <input type="email" name="U_Email_id" placeholder="name@example.com" style="width: 65vh;" required>
            </div>
            <div>
                <label>Address</label>
                <input type="text" name="U_Address" placeholder="Address" style="width: 65vh;" required>
            </div>
            <div>
                <label>Age</label>
                <input type="number" name="U_Age" placeholder="Age" style="width: 65vh;" required>
                <span class="error"><?php echo $error; ?></span>
            </div>
            <div>
                <label>Blood Group</label>
                <select name="Group_Id" required>
                    <?php
                        $sql = "SELECT * FROM blood_group";
                        $result = mysqli_query($conn, $sql);
                        while ($row = mysqli_fetch_array($result)) {
                            echo "<option value='{$row['Group_Id']}'>{$row['Group_Name']}</option>";
                        }
                    ?>
                </select>
            </div>
            <div>
                <label>Area</label>
                <select name="Area_Id" required>
                    <?php
                        $sql = "SELECT * FROM area";
                        $result = mysqli_query($conn, $sql);
                        while ($row = mysqli_fetch_array($result)) {
                            echo "<option value='{$row['Area_Id']}'>{$row['Area_Name']}</option>";
                        }
                    ?>
                </select>
            </div>
            <div>
                <label>Role</label>
                <select name="Role_Id" required>
                    <?php
                        $sql = "SELECT * FROM role WHERE Role_Name = 'User'";
                        $result = mysqli_query($conn, $sql);
                        while ($row = mysqli_fetch_array($result)) {
                            echo "<option value='{$row['Role_Id']}'>{$row['Role_Name']}</option>";
                        }
                    ?>
                </select>
            </div>
            <div>
                <label>Password</label>
                <input type="password" name="password" placeholder="Password" style="width: 65vh;" required>
            </div>
            <br/>
            <button type="submit">Register</button>
            
            <div class="login-link"> 
                Already Have An Account? 
                <a href="loginClient.php">Login Now</a>
            </div>
        </form> 
    </div>
</div>

<script>
    <?php if ($error) { ?>
        alert("<?php echo $error; ?>");
    <?php } ?>
</script>

</body>
</html>
