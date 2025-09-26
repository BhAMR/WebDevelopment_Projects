<?php require_once("config/connection.php");  

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["U_Name"]) && isset($_POST["U_Contactno"]) && isset($_POST["U_Email_id"]) && isset($_POST["U_Address"]) 
        && isset($_POST["U_Age"]) && isset($_POST["Area_Id"]) && isset($_POST["Group_Id"]) && isset($_POST["Role_Id"]) && isset($_POST["password"])) {

        $U_Name = $_POST["U_Name"];
        $U_Contactno = $_POST["U_Contactno"];
        $U_Email_id = $_POST["U_Email_id"];
        $U_Address = $_POST["U_Address"];
        $U_Age = $_POST["U_Age"];
        $Area_Id = $_POST["Area_Id"];
        $Group_Id = $_POST["Group_Id"];
        $Role_Id = $_POST["Role_Id"];
        $password = $_POST["password"];
        
        if ($U_Name != '' && $U_Contactno != '' && $U_Email_id != '' && $U_Address != '' && $U_Age != '' && $Area_Id != '' && $Group_Id != '' && $Role_Id != '' && $password != '') {
            $U_Name = mysqli_real_escape_string($conn, $U_Name);
            $U_Contactno = mysqli_real_escape_string($conn, $U_Contactno);
            $U_Email = mysqli_real_escape_string($conn, $U_Email_id);
            $U_Address = mysqli_real_escape_string($conn, $U_Address);
            $U_Age = mysqli_real_escape_string($conn, $U_Age);
            $Area_Id = mysqli_real_escape_string($conn, $Area_Id);
            $Group_Id = mysqli_real_escape_string($conn, $Group_Id);
            $Role_Id = mysqli_real_escape_string($conn, $Role_Id);
            $password = mysqli_real_escape_string($conn, $password);

            $sql = "INSERT INTO user (U_Name, U_Contactno, U_Email_id, U_Address, U_Age, Area_Id, Group_Id, Role_Id, password) 
                    VALUES ('$U_Name', '$U_Contactno', '$U_Email_id', '$U_Address', '$U_Age', '$Area_Id', '$Group_Id', '$Role_Id', '$password')";
            
            $result = mysqli_query($conn, $sql);
            if ($result) {
                header("Location: bloodbankuser.php");
            }
        }
    }
}

include("header.php");
?>

<div class="content" style="display: flex;margin-top: 15vh; justify-content: center; align-items: center; height: 100vh; font-family: 'Poppins', sans-serif;">
    <div class="container-fluid" style="width: 100%; max-width: 600px;">
        <div class="row">
            <div class="col-md-12">
                <div class="card" style="border-radius: 15px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); padding: 20px;">
                    <div class="header" style="text-align: center;">
                        <u><h4 class="title" style="font-weight: 600; color: #34495e;">Add User</h4></u>
                    </div>
                    <div class="content" style="text-align: center;">
                        <form name="blood_bank" method="POST">
                            <div class="form-group" style="display: flex; align-items: center; justify-content: flex-start; margin-bottom: 15px;">
                                <label style="margin-right: 10px; width: 150px;">User Name:</label>
                                <input type="text" class="form-control" name="U_Name" placeholder="Name" required style="flex: 1;">
                            </div>

                            <div class="form-group" style="display: flex; align-items: center; justify-content: flex-start; margin-bottom: 15px;">
                                <label style="margin-right: 10px; width: 150px;">Contact No:</label>
                                <input type="text" class="form-control" name="U_Contactno" placeholder="Contact No" required style="flex: 1;">
                            </div>

                            <div class="form-group" style="display: flex; align-items: center; justify-content: flex-start; margin-bottom: 15px;">
                                <label style="margin-right: 10px; width: 150px;">Email Id:</label>
                                <input type="email" class="form-control" name="U_Email_id" placeholder="Email Id" required style="flex: 1;">
                            </div>

                            <div class="form-group" style="display: flex; align-items: center; justify-content: flex-start; margin-bottom: 15px;">
                                <label style="margin-right: 10px; width: 150px;">Password:</label>
                                <input type="password" class="form-control" name="password" placeholder="Password" required style="flex: 1;">
                            </div>

                            <div class="form-group" style="display: flex; align-items: center; justify-content: flex-start; margin-bottom: 15px;">
                                <label style="margin-right: 10px; width: 150px;">Address:</label>
                                <input type="text" class="form-control" name="U_Address" placeholder="Address" required style="flex: 1;">
                            </div>

                            <div class="form-group" style="display: flex; align-items: center; justify-content: flex-start; margin-bottom: 15px;">
                                <label style="margin-right: 10px; width: 150px;">Age:</label>
                                <input type="number" class="form-control" name="U_Age" placeholder="Age" required style="flex: 1;">
                            </div>

                            <div class="form-group" style="display: flex; align-items: center; justify-content: flex-start; margin-bottom: 15px;">
                                <label style="margin-right: 10px; width: 150px;">Area:</label>
                                <select name="Area_Id" class="form-control" required style="flex: 1;">
                                    <option value="">Select Area</option>
                                    <?php
                                        $sql = "SELECT * FROM area";
                                        $result = mysqli_query($conn, $sql);
                                        while ($row = mysqli_fetch_array($result)) {
                                            echo "<option value='" . $row['Area_Id'] . "'>" . $row['Area_Name'] . "</option>";
                                        }
                                    ?>
                                </select>
                            </div>

                            <div class="form-group" style="display: flex; align-items: center; justify-content: flex-start; margin-bottom: 15px;">
                                <label style="margin-right: 10px; width: 150px;">Group:</label>
                                <select name="Group_Id" class="form-control" required style="flex: 1;">
                                    <option value="">Select Group</option>
                                    <?php
                                        $sql = "SELECT * FROM blood_group";
                                        $result = mysqli_query($conn, $sql);
                                        while ($row = mysqli_fetch_array($result)) {
                                            echo "<option value='" . $row['Group_Id'] . "'>" . $row['Group_Name'] . "</option>";
                                        }
                                    ?>
                                </select>
                            </div>

                            <div class="form-group" style="display: flex; align-items: center; justify-content: flex-start; margin-bottom: 15px;">
                                <label style="margin-right: 10px; width: 150px;">Role:</label>
                                <select name="Role_Id" class="form-control" required style="flex: 1;">
                                    <option value="">Select Role</option>
                                    <?php
                                        $sql = "SELECT * FROM role WHERE Role_Id BETWEEN 2 AND 3";
                                        $result = mysqli_query($conn, $sql);
                                        while ($row = mysqli_fetch_array($result)) {
                                            echo "<option value='" . $row['Role_Id'] . "'>" . $row['Role_Name'] . "</option>";
                                        }
                                    ?>
                                </select>
                            </div>

                            <div style="text-align: center;">
                                <button type="submit" class="btn btn-success" style="background-color: #3498db; border: none; border-radius: 5px; padding: 10px 15px; color: white; cursor: pointer; font-size: 18px; font-weight: 600; transition: background-color 0.5s;">
                                    Insert
                                </button>
                                <button class="btn btn-danger" style="background-color: red; border: none; border-radius: 5px; padding: 10px 15px; color: white; cursor: pointer; font-size: 18px; font-weight: 600; transition: background-color 0.5s;">
                                    <a href="blood_bank_user.php" style="text-decoration: none; color: white;">Cancel</a>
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

