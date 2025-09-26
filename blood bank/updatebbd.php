<!DOCTYPE html>
<html>
<head>
    <title>Update Blood Bank Details</title>
</head>
<body style="font-family: 'Poppins', sans-serif; background-color: #f8f9fa;">

<?php
require_once("config/connection.php");

if (isset($_GET['Bid'])) {
    $id = $_GET['Bid'];
    $sql = "SELECT * FROM blood_bank WHERE B_Id = '".$id."'";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_array($result);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["b_name"], $_POST["b_contact"], $_POST["b_email_id"], $_POST["b_add"], $_POST["b_dis"])) {
        $B_Name = $_POST["b_name"];
        $B_Contact = $_POST["b_contact"];
        $B_Email_Id = $_POST["b_email_id"];
        $B_Address = $_POST["b_add"];
        $B_Dis = $_POST["b_dis"];
        
        if ($B_Name != '' && $B_Contact != '' && $B_Email_Id != '' && $B_Address != '' && $B_Dis != '') {
            $B_Name = mysqli_real_escape_string($conn, $B_Name);
            $B_Contact = mysqli_real_escape_string($conn, $B_Contact);
            $B_Email_Id = mysqli_real_escape_string($conn, $B_Email_Id);
            $B_Address = mysqli_real_escape_string($conn, $B_Address);
            $B_Dis = mysqli_real_escape_string($conn, $B_Dis);
            
            $sql = "UPDATE blood_bank SET 
                        B_Name = '".$B_Name."', 
                        B_Contact = '".$B_Contact."', 
                        B_Email_Id = '".$B_Email_Id."', 
                        B_Address = '".$B_Address."', 
                        B_Dis = '".$B_Dis."' 
                    WHERE B_Id = '".$id."'";
            $result = mysqli_query($conn, $sql);
            if ($result) {
                header("Location: bloodbank.php");
            }
        } else {    
            echo "Please fill out all fields.";
        }
    } else {
        echo "Value is not set.";
    }
}

include("header.php");
?>

<div class="content" style="display: flex; justify-content: center; align-items: center; height: 100vh;">
    <div class="container-fluid" style="width: 100%; max-width: 600px;">
        <div class="row">
            <div class="col-md-12">
                <div class="card" style="border-radius: 15px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); padding: 20px;">
                    <div class="header" style="text-align: center;">
                        <h4 class="title" style="font-weight: 600; color: #34495e;">Update Blood Bank Details</h4>
                    </div>
                    <div class="content">
                        <form name="update_blood_bank" method="POST" style="text-align: center;">
                            <div class="form-group" style="display: flex; align-items: center; justify-content: flex-start; margin-bottom: 15px;">
                                <label style="margin-right: 10px; width: 150px;">Blood Bank Name:</label>
                                <input type="text" name="b_name" class="form-control" value="<?php echo $row['B_Name']; ?>" required style="flex: 1;">
                            </div>

                            <div class="form-group" style="display: flex; align-items: center; justify-content: flex-start; margin-bottom: 15px;">
                                <label style="margin-right: 10px; width: 150px;">Contact No:</label>
                                <input type="text" name="b_contact" class="form-control" value="<?php echo $row['B_Contact']; ?>" required style="flex: 1;">
                            </div>

                            <div class="form-group" style="display: flex; align-items: center; justify-content: flex-start; margin-bottom: 15px;">
                                <label style="margin-right: 10px; width: 150px;">Email ID:</label>
                                <input type="email" name="b_email_id" class="form-control" value="<?php echo $row['B_Email_Id']; ?>" required style="flex: 1;">
                            </div>

                            <div class="form-group" style="display: flex; align-items: center; justify-content: flex-start; margin-bottom: 15px;">
                                <label style="margin-right: 10px; width: 150px;">Address:</label>
                                <input type="text" name="b_add" class="form-control" value="<?php echo $row['B_Address']; ?>" required style="flex: 1;">
                            </div>

                            <div class="form-group" style="display: flex; align-items: center; justify-content: flex-start; margin-bottom: 15px;">
                                <label style="margin-right: 10px; width: 150px;">Description:</label>
                                <input type="text" name="b_dis" class="form-control" value="<?php echo $row['B_Dis']; ?>" required style="flex: 1;">
                            </div>

                            <div style="text-align: center;">
                                <button type="submit" class="btn btn-info" style="background-color: #3498db; border: none; border-radius: 5px; padding: 10px 15px; color: white; cursor: pointer; font-size: 18px; font-weight: 600; transition: background-color 0.5s;">
                                    Update
                                </button>
                                <button class="btn btn-danger" style="background-color: red; border: none; border-radius: 5px; padding: 10px 15px; color: white; cursor: pointer; font-size: 18px; font-weight: 600; transition: background-color 0.5s;">
                                    <a href="bloodbank.php" style="text-decoration: none; color: white;">Cancel</a>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include("footer.php"); ?>

</body>
</html>
