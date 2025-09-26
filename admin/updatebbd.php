<html>
<head>
    <title>Update Blood Bank</title>
</head>
<body>

<?php
require_once("config/connection.php");

if (isset($_GET['Bid'])) {
    $id = $_GET['Bid'];

    $sql = "SELECT * FROM blood_bank WHERE B_Id = '" . $id . "'";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_array($result);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["b_name"]) && isset($_POST["b_contact"]) && isset($_POST["b_email_id"]) && isset($_POST["b_add"])) {
        $B_Name = $_POST["b_name"];
        $B_Contact = $_POST["b_contact"];
        $B_Email_Id = $_POST["b_email_id"];
        $B_Address = $_POST["b_add"];

        if ($B_Name != '' && $B_Contact != '' && $B_Email_Id != '' && $B_Address != '') {
            $B_Name = mysqli_real_escape_string($conn, $B_Name);
            $B_Contact = mysqli_real_escape_string($conn, $B_Contact);
            $B_Email_Id = mysqli_real_escape_string($conn, $B_Email_Id);
            $B_Address = mysqli_real_escape_string($conn, $B_Address);

            $sql = "UPDATE blood_bank SET B_Name='" . $B_Name . "', B_Contact='" . $B_Contact . "', B_Email_Id='" . $B_Email_Id . "', B_Address='" . $B_Address . "' WHERE B_Id= '" . $id . "'";
            $result = mysqli_query($conn, $sql);
            if ($result) {
                header("Location: bloodbank.php");
            }
        } else {
            echo "value is null";
        }
    } else {
        echo "value is not set";
    }
}

include("header.php");
?>

<div class="content" style="display: flex; justify-content: center; align-items: center; height: 100vh; font-family: 'Poppins', sans-serif;">
    <div class="container-fluid" style="width: 100%; max-width: 600px;">
        <div class="row">
            <div class="col-md-12">
                <div class="card" style="border-radius: 15px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); padding: 20px;">
                    <div class="header" style="text-align: center;">
                        <u><h4 class="title" style="font-weight: 600; color: #34495e;">Update Blood Bank</h4></u>
                    </div>
                    <div class="content" style="text-align: center;">
                        <form name="update_blood_bank" method="POST">
                            <div class="form-group" style="text-align: left; margin-bottom: 15px;">
                                <label style="font-weight: 600;">Blood Bank Name</label>
                                <input type="text" name="b_name" class="form-control" value="<?php echo $row['B_Name']; ?>" required>
                            </div>

                            <div class="form-group" style="text-align: left; margin-bottom: 15px;">
                                <label style="font-weight: 600;">Blood Bank Contact No</label>
                                <input type="text" name="b_contact" class="form-control" value="<?php echo $row['B_Contact']; ?>" required>
                            </div>

                            <div class="form-group" style="text-align: left; margin-bottom: 15px;">
                                <label style="font-weight: 600;">Blood Bank Email ID</label>
                                <input type="email" name="b_email_id" class="form-control" value="<?php echo $row['B_Email_Id']; ?>" required>
                            </div>

                            <div class="form-group" style="text-align: left; margin-bottom: 15px;">
                                <label style="font-weight: 600;">Blood Bank Address</label>
                                <input type="text" name="b_add" class="form-control" value="<?php echo $row['B_Address']; ?>" required>
                            </div>

                            <div style="margin-bottom: 20px;">
                                <button type="submit" class="btn btn-info" style="background-color: #3498db; border: none; border-radius: 5px; padding: 10px 15px; color: white; cursor: pointer; font-size: 18px; font-weight: 600; transition: background-color 0.5s;">
                                    Update
                                </button>

                                <button type="button" class="btn btn-danger" style="background-color: red; border: none; border-radius: 5px; padding: 10px 15px; color: white; cursor: pointer; font-size: 18px; font-weight: 600; transition: background-color 0.5s;">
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

<style>
    button:hover {
        background-color: #2980b9;
    }
</style>

</body>
</html>
