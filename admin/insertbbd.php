<?php require_once("config/connection.php"); 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (
        isset($_POST["B_Name"]) && isset($_POST["B_Contact"]) && isset($_POST["B_Email_Id"]) && isset($_POST["B_Address"]) &&
        isset($_POST["Area_Id"]) && isset($_POST["U_Id"]) && isset($_POST["desc"])
    ) {
        $B_Name = mysqli_real_escape_string($conn, $_POST["B_Name"]);
        $B_Contact = mysqli_real_escape_string($conn, $_POST["B_Contact"]);
        $B_Email_Id = mysqli_real_escape_string($conn, $_POST["B_Email_Id"]);
        $B_Address = mysqli_real_escape_string($conn, $_POST["B_Address"]);
        $Area_Id = mysqli_real_escape_string($conn, $_POST["Area_Id"]);
        $U_Id = mysqli_real_escape_string($conn, $_POST["U_Id"]);
        $des = mysqli_real_escape_string($conn, $_POST["desc"]);
        
        if ($B_Name != '' && $B_Contact != '' && $B_Email_Id != '' && $B_Address != '' && $Area_Id != '' && $U_Id != '' && $des != '') {
            $sql = "INSERT INTO blood_bank (B_Name, B_Contact, B_Email_Id, B_Address, B_Dis, Area_Id, U_Id)
                    VALUES ('$B_Name', '$B_Contact', '$B_Email_Id', '$B_Address', '$des', '$Area_Id', '$U_Id')";
            $result = mysqli_query($conn, $sql);
            if ($result) {
                header("Location:bloodbank.php");
            }
        }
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
                        <u><h4 class="title" style="font-weight: 600; color: #34495e;">Add Blood Bank</h4></u>
                    </div>
                    <div class="content" style="text-align: center;">
                        <form method="POST">
                            <div class="form-group" style="display: flex; align-items: center; justify-content: flex-start; margin-bottom: 15px;">
                                <label style="margin-right: 10px; width: 150px;">Blood Bank Name:</label>
                                <input type="text" class="form-control" name="B_Name" placeholder="Enter Blood Bank Name" required style="flex: 1;">
                            </div>

                            <!-- User Dropdown moved right after Blood Bank Name -->
                            <div class="form-group" style="display: flex; align-items: center; justify-content: flex-start; margin-bottom: 15px;">
                                <label style="margin-right: 10px; width: 150px;">User:</label>
                                <select name="U_Id" class="form-control" style="flex: 1;" required>
                                    <option value="">Select User</option>
                                    <?php
                                        $sql = "SELECT * FROM user WHERE Role_Id BETWEEN 2 AND 3";
                                        $result = mysqli_query($conn, $sql);
                                        while ($row = mysqli_fetch_array($result)) {
                                            echo "<option value='{$row['U_Id']}'>{$row['U_Name']}</option>";
                                        }
                                    ?>
                                </select>
                            </div>

                            <div class="form-group" style="display: flex; align-items: center; justify-content: flex-start; margin-bottom: 15px;">
                                <label style="margin-right: 10px; width: 150px;">Contact Number:</label>
                                <input type="text" class="form-control" name="B_Contact" placeholder="Enter Contact Number" required style="flex: 1;">
                            </div>

                            <div class="form-group" style="display: flex; align-items: center; justify-content: flex-start; margin-bottom: 15px;">
                                <label style="margin-right: 10px; width: 150px;">Email ID:</label>
                                <input type="email" class="form-control" name="B_Email_Id" placeholder="Enter Email ID" required style="flex: 1;">
                            </div>

                            <div class="form-group" style="display: flex; align-items: center; justify-content: flex-start; margin-bottom: 15px;">
                                <label style="margin-right: 10px; width: 150px;">Address:</label>
                                <input type="text" class="form-control" name="B_Address" placeholder="Enter Address" required style="flex: 1;">
                            </div>

                            <div class="form-group" style="display: flex; align-items: center; justify-content: flex-start; margin-bottom: 15px;">
                                <label style="margin-right: 10px; width: 150px;">Area:</label>
                                <select name="Area_Id" class="form-control" style="flex: 1;" required>
                                    <option value="">Select Area</option>
                                    <?php
                                        $sql = "SELECT * FROM area";
                                        $result = mysqli_query($conn, $sql);
                                        while ($row = mysqli_fetch_array($result)) {
                                            echo "<option value='{$row['Area_Id']}'>{$row['Area_Name']}</option>";
                                        }
                                    ?>
                                </select>
                            </div>

                            <div class="form-group" style="display: flex; align-items: center; justify-content: flex-start; margin-bottom: 15px;">
                                <label style="margin-right: 10px; width: 150px;">Description:</label>
                                <textarea name="desc" class="form-control" rows="4" placeholder="Enter Description" required style="flex: 1;"></textarea>
                            </div>

                            <div style="text-align: center;">
                                <button type="submit" class="btn btn-success" style="background-color: #3498db; border: none; border-radius: 5px; padding: 10px 15px; color: white; cursor: pointer; font-size: 18px; font-weight: 600; transition: background-color 0.5s;">
                                    Save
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

<style>
    button:hover {
        background-color: #2980b9;
    }
</style>