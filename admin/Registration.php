<!DOCTYPE html>
<html lang="en">
<head>
    <title>Admin Registration</title> <!-- The title should display in the browser tab -->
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
    $error = "";

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Check if all the required fields are set
        if (isset($_POST["U_Name"]) && isset($_POST["U_Contactno"]) && isset($_POST["U_Email_id"]) && 
            isset($_POST["U_Address"]) && isset($_POST["U_Age"]) && isset($_POST["Area_Id"]) && 
            isset($_POST["Group_Id"]) && isset($_POST["Role_Id"]) && isset($_POST["password"])) {

            // Retrieve and sanitize user inputs
            $U_Name = mysqli_real_escape_string($conn, $_POST["U_Name"]);
            $U_Contactno = mysqli_real_escape_string($conn, $_POST["U_Contactno"]);
            $U_Email_id = mysqli_real_escape_string($conn, $_POST["U_Email_id"]);
            $U_Address = mysqli_real_escape_string($conn, $_POST["U_Address"]);
            $U_Age = mysqli_real_escape_string($conn, $_POST["U_Age"]);
            $Area_Id = mysqli_real_escape_string($conn, $_POST["Area_Id"]);
            $Group_Id = mysqli_real_escape_string($conn, $_POST["Group_Id"]);
            $Role_Id = mysqli_real_escape_string($conn, $_POST["Role_Id"]);
            $password = mysqli_real_escape_string($conn, $_POST["password"]);

            // Check if age is greater than or equal to 18
            if ($U_Age >= 18) {
                // Check if U_Email_id already exists with the Admin role
                $check_query = "SELECT * FROM user WHERE U_Email_id = '$U_Email_id' AND Role_Id = (SELECT Role_Id FROM role WHERE Role_Name = 'Admin')";
                $check_result = mysqli_query($conn, $check_query);
                
                // If records exist, set an error message
                if (mysqli_num_rows($check_result) > 0) {
                    $error = "Email is already registered with Admin role.";
                } else {
                    // If no record found, insert new user data
                    $sql = "INSERT INTO user (U_Name, U_Contactno, U_Email_id, U_Address, U_Age, Area_Id, Group_Id, Role_Id, password)
                            VALUES('$U_Name', '$U_Contactno', '$U_Email_id', '$U_Address', '$U_Age', '$Area_Id', '$Group_Id', '$Role_Id', '$password')";
                    
                    // Execute the query
                    if (mysqli_query($conn, $sql)) {
                        // Redirect to loginAdmin.php after successful registration
                        header("Location: adminhome.php");
                        exit(); // Ensure the script stops after the redirect
                    } else {
                        // Set error if the query fails
                        $error = "Failed to register. Please try again.";
                    }
                }
            } else {
                // Set error message if age is less than 18
                $error = "Age should be greater than or equal to 18";
            }
        }
    }

    // If there is an error, echo a script to show the alert
    if ($error) {
        echo "<script>showAlert('$error');</script>";
    }
?>


<body style="font-family: Arial, sans-serif; background-color: #f4f4f9; margin: 0; padding: 0;">

    <div style="display: flex; justify-content: center; align-items: center; height: 130vh;  margin-top:5vh; ">
        <div style="width: 400px; background-color: #fff; margin-top:15vh; padding: 40px; border-radius: 28px; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);">
            <div style="text-align: center;margin-bottom: 25px;">
                <img src="images/logo.png" alt="Logo" style="width: 150px;background-color:aqua; border-radius:3px; margin-top:-4vh;">
                <u><h2 style="margin-top: 20px; color: #333;">Admin Registration</h2></u>
            </div>

            <form method="POST">
                <!-- Form fields below -->
                <div style="margin-bottom: 20px;">
                    <label for="U_Name" style="display: block; color: #555; margin-bottom: 8px;">Name</label>
                    <input type="text" name="U_Name" placeholder="Enter Name" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; font-size: 16px;" required>
                </div>

                <div style="margin-bottom: 20px;">
                    <label for="U_Contactno" style="display: block; color: #555; margin-bottom: 8px;">Contact No.</label>
                    <input type="text" name="U_Contactno" placeholder="Enter Contact No." style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; font-size: 16px;" required>
                </div>

                <div style="margin-bottom: 20px;">
                    <label for="U_Email_id" style="display: block; color: #555; margin-bottom: 8px;">Email</label>
                    <input type="email" name="U_Email_id" placeholder="name@example.com" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; font-size: 16px;" required>
                </div>

                <div style="margin-bottom: 20px;">
                    <label for="U_Address" style="display: block; color: #555; margin-bottom: 8px;">Address</label>
                    <input type="text" name="U_Address" placeholder="Enter Address" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; font-size: 16px;" required>
                </div>

                <div style="margin-bottom: 20px;">
                    <label for="U_Age" style="display: block; color: #555; margin-bottom: 8px;">Age</label>
                    <input type="number" name="U_Age" placeholder="Enter Age" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; font-size: 16px;" required>
                </div>

                <div style="margin-bottom: 20px;">
                    <label for="Group_Id" style="display: block; color: #555; margin-bottom: 8px;">Blood Group</label>
                    <select name="Group_Id" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; font-size: 16px;">
                        <?php
                            $sql = "SELECT * FROM blood_group";
                            $result = mysqli_query($conn, $sql);
                            while ($row = mysqli_fetch_array($result)) {
                                echo "<option value='" . $row['Group_Id'] . "'>" . $row['Group_Name'] . "</option>";
                            }
                        ?>
                    </select>
                </div>

                <div style="margin-bottom: 20px;">
                    <label for="Area_Id" style="display: block; color: #555; margin-bottom: 8px;">Area</label>
                    <select name="Area_Id" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; font-size: 16px;">
                        <?php
                            $sql = "SELECT * FROM area";
                            $result = mysqli_query($conn, $sql);
                            while ($row = mysqli_fetch_array($result)) {
                                echo "<option value='" . $row['Area_Id'] . "'>" . $row['Area_Name'] . "</option>";
                            }
                        ?>
                    </select>
                </div>

               <!-- <div style="margin-bottom: 20px;">
                    <label for="Role_Id" style="display: block; color: #555; margin-bottom: 8px;">Role</label>
                    <select name="Role_Id" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; font-size: 16px;">
                        <?php
                            $sql = "SELECT * FROM role";
                            $result = mysqli_query($conn, $sql);
                            while ($row = mysqli_fetch_array($result)) {
                                echo "<option value='" . $row['Role_Id'] . "'>" . $row['Role_Name'] . "</option>";
                            }
                        ?>
                    </select>
                </div> -->

				<div style="margin-bottom: 20px;">
   					 <label for="Role_Id" style="display: block; color: #555; margin-bottom: 8px;">Role</label>
   					 <select name="Role_Id" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; font-size: 16px;">
   			     <?php
            // Modify query to fetch only the 'Admin' role
      		      $sql = "SELECT Role_Id, Role_Name FROM role WHERE Role_Name = 'Admin'";
       		      $result = mysqli_query($conn, $sql);
       			     while ($row = mysqli_fetch_array($result)) {
        		        echo "<option value='" . $row['Role_Id'] . "'>" . $row['Role_Name'] . "</option>";
        		    }
      			 ?>
  				   </select>
				</div>


                <div style="margin-bottom: 20px;">
                    <label for="password" style="display: block; color: #555; margin-bottom: 8px;">Password</label>
                    <input type="password" name="password" placeholder="Enter Password" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; font-size: 16px;" required>
                </div>

                <div>
                    <input type="submit" value="Register" style="width: 100%; padding: 10px; border: none; border-radius: 4px; background-color: #28a745; color: white; font-size: 16px; cursor: pointer;">
                </div>
            </form>

            <div style="margin-top: 15px; text-align: center;">
                <p style="color: #777;">Already have an account? <a href="login.php" style="color: #007bff; text-decoration: underline;">Login here</a>.</p>
            </div>
        </div>
    </div>
</body>
</html>
