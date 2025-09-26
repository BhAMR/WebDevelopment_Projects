<?php require_once("config/connection.php");  ?>

<?php include("header.php"); ?>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["V_Location"]) && isset($_POST["V_Startime"]) && isset($_POST["V_Endtime"]) && isset($_POST["V_Date"]) && isset($_POST["Area_Id"])) {
        $V_Location = $_POST["V_Location"];
        $V_Startime = $_POST["V_Startime"];
        $V_Endtime = $_POST["V_Endtime"];
        $V_Date = $_POST["V_Date"];
        $Area_Id = $_POST["Area_Id"];
        
        if ($V_Location != '' && $V_Startime != '' && $V_Endtime != '' && $V_Date != '' && $Area_Id != '') {
            $V_Location = mysqli_real_escape_string($conn, $V_Location);
            $V_Startime = mysqli_real_escape_string($conn, $V_Startime);
            $V_Endtime = mysqli_real_escape_string($conn, $V_Endtime);
            $V_Date = mysqli_real_escape_string($conn, $V_Date);
            $Area_Id = mysqli_real_escape_string($conn, $Area_Id);

            $sql = "INSERT INTO van_details (V_Location, V_Startime, V_Endtime, V_Date, Area_Id, B_Id) 
                    VALUES ('" . $V_Location . "', '" . $V_Startime . "', '" . $V_Endtime . "', '" . $V_Date . "', '" . $Area_Id . "', '" . $bdi . "')";
            $result = mysqli_query($conn, $sql);
            if ($result) {
                header("Location:van.php");
            }
        }
    }
}
?>

<div class="content" style="max-width: 900px; margin: 30px auto; background-color: #ffffff; border-radius: 8px; padding: 20px; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);">
    <h2 style="color: #2c3e50; font-weight: bold; text-transform: uppercase; margin-bottom: 20px; text-align: center;">Add Van</h2>
    <form name="blood bank" method="POST" style="display: flex; flex-direction: column; align-items: center;">
        
        <div style="display: flex; justify-content: space-between; margin-bottom: 20px; width: 100%; max-width: 350px;">
            <label style="font-size: 15px; font-family: 'Arial', sans-serif; color: #34495e; width: 35%;">Van Location</label>
            <input type="text" class="form-control" name="V_Location" placeholder="Location" style="width: 60%; padding: 10px; border: 1px solid #bdc3c7; border-radius: 5px;">
        </div>
        
        <div style="display: flex; justify-content: space-between; margin-bottom: 20px; width: 100%; max-width: 350px;">
            <label style="font-size: 15px; font-family: 'Arial', sans-serif; color: #34495e; width: 35%;">Van Start Time</label>
            <input type="time" class="form-control" name="V_Startime" placeholder="Start Time" style="width: 60%; padding: 10px; border: 1px solid #bdc3c7; border-radius: 5px;">
        </div>
        
        <div style="display: flex; justify-content: space-between; margin-bottom: 20px; width: 100%; max-width: 350px;">
            <label style="font-size: 15px; font-family: 'Arial', sans-serif; color: #34495e; width: 35%;">Van End Time</label>
            <input type="time" class="form-control" name="V_Endtime" placeholder="End Time" style="width: 60%; padding: 10px; border: 1px solid #bdc3c7; border-radius: 5px;">
        </div>

        <div style="display: flex; justify-content: space-between; margin-bottom: 20px; width: 100%; max-width: 350px;">
            <label style="font-size: 15px; font-family: 'Arial', sans-serif; color: #34495e; width: 35%;">Van Date</label>
            <input type="date" class="form-control" name="V_Date" placeholder="Insert Date" style="width: 60%; padding: 10px; border: 1px solid #bdc3c7; border-radius: 5px;">
        </div>

        <div style="display: flex; justify-content: space-between; margin-bottom: 20px; width: 100%; max-width: 350px;">
            <label style="font-size: 15px; font-family: 'Arial', sans-serif; color: #34495e; width: 35%;">Area Name</label>
            <select name="Area_Id" style="width: 60%; padding: 10px; border: 1px solid #bdc3c7; border-radius: 5px;">
                <?php
                $sql = "SELECT * FROM area";
                $result = mysqli_query($conn, $sql);
                while ($row = mysqli_fetch_array($result)) {
                    echo "<option value='" . $row['Area_Id'] . "'>" . $row['Area_Name'] . "</option>";
                }
                ?>
            </select>
        </div>

        <div style="display: flex; justify-content: center; gap: 20px; margin-top: 20px;">
            <input type="submit" value="Save" class="btn btn-info" style="background-color: #3498db; color: white; padding: 12px 25px; border: none; border-radius: 5px; font-size: 16px; cursor: pointer; transition: background-color 0.3s;">
            <a href="van.php" class="btn btn-danger" style="background-color: #e74c3c; color: white; padding: 12px 25px; border: none; border-radius: 5px; font-size: 16px; cursor: pointer; text-decoration: none; transition: background-color 0.3s;">Cancel</a>
        </div>
    </form>
</div>

<?php include("footer.php"); ?>
