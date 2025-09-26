<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Camp</title>
</head>
<body style="background-color: #f7f9fc; font-family: Arial, sans-serif; margin: 0; padding: 0;">

<?php
require_once("config/connection.php");

if (isset($_GET['cid'])) {
    $id = $_GET['cid'];
    $sql = "SELECT * FROM camp_details WHERE Ca_Id = '".$id."'";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_array($result);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["ca_location"], $_POST["ca_startime"], $_POST["ca_endtime"], $_POST["ca_date"], $_POST["ca_des"], $_POST["ca_address"])) {
        $Ca_Location = mysqli_real_escape_string($conn, $_POST["ca_location"]);
        $Ca_Startime = mysqli_real_escape_string($conn, $_POST["ca_startime"]);
        $Ca_Endtime = mysqli_real_escape_string($conn, $_POST["ca_endtime"]);
        $Ca_Date = mysqli_real_escape_string($conn, $_POST["ca_date"]);
        $Ca_Des = mysqli_real_escape_string($conn, $_POST["ca_des"]);
        $Ca_Address = mysqli_real_escape_string($conn, $_POST["ca_address"]);

        $sql = "UPDATE camp_details SET Ca_Location='".$Ca_Location."', Ca_Startime='".$Ca_Startime."', Ca_Endtime='".$Ca_Endtime."', Ca_Date='".$Ca_Date."', Ca_Des='".$Ca_Des."', Ca_Address='".$Ca_Address."' WHERE Ca_Id= '".$id."'";
        $result = mysqli_query($conn, $sql);
        if ($result) {
            header("Location: camp.php");
        }
    }
}
?>
<?php include("header.php"); ?>
<div style="max-width: 600px; margin: 5% auto; background-color: #ffffff; padding: 30px; border-radius: 12px; box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);">
    <h4 style="text-align: center; color: #2c3e50; font-size: 26px; text-transform: uppercase; margin-bottom: 20px; border-bottom: 2px solid #3498db; display: inline-block; padding-bottom: 5px;">Update Camp Details</h4>
    <form method="POST" style="width: 100%;">
        <div style="margin-bottom: 15px;">
            <label style="font-weight: bold; color: #34495e; display: block; margin-bottom: 5px;">Camp Location</label>
            <input type="text" name="ca_location" value="<?php echo $row['Ca_Location']; ?>" style="width: 100%; padding: 10px; font-size: 16px; border-radius: 5px; border: 1px solid #ccc;">
        </div>
        <div style="margin-bottom: 15px;">
            <label style="font-weight: bold; color: #34495e; display: block; margin-bottom: 5px;">Camp Start Time</label>
            <input type="time" name="ca_startime" value="<?php echo $row['Ca_Startime']; ?>" style="width: 100%; padding: 10px; font-size: 16px; border-radius: 5px; border: 1px solid #ccc;">
        </div>
        <div style="margin-bottom: 15px;">
            <label style="font-weight: bold; color: #34495e; display: block; margin-bottom: 5px;">Camp End Time</label>
            <input type="time" name="ca_endtime" value="<?php echo $row['Ca_Endtime']; ?>" style="width: 100%; padding: 10px; font-size: 16px; border-radius: 5px; border: 1px solid #ccc;">
        </div>
        <div style="margin-bottom: 15px;">
            <label style="font-weight: bold; color: #34495e; display: block; margin-bottom: 5px;">Camp Date</label>
            <input type="date" name="ca_date" value="<?php echo $row['Ca_Date']; ?>" style="width: 100%; padding: 10px; font-size: 16px; border-radius: 5px; border: 1px solid #ccc;">
        </div>
        <div style="margin-bottom: 15px;">
            <label style="font-weight: bold; color: #34495e; display: block; margin-bottom: 5px;">Camp Description</label>
            <input type="text" name="ca_des" value="<?php echo $row['Ca_Des']; ?>" style="width: 100%; padding: 10px; font-size: 16px; border-radius: 5px; border: 1px solid #ccc;">
        </div>
        <div style="margin-bottom: 15px;">
            <label style="font-weight: bold; color: #34495e; display: block; margin-bottom: 5px;">Camp Address</label>
            <input type="text" name="ca_address" value="<?php echo $row['Ca_Address']; ?>" style="width: 100%; padding: 10px; font-size: 16px; border-radius: 5px; border: 1px solid #ccc;">
        </div>
        <div style="text-align: center; margin-top: 20px;">
            <input type="submit" value="Update" style="background-color: #3498db; color: white; padding: 10px 20px; border: none; border-radius: 5px; font-size: 16px; cursor: pointer; margin-right: 10px;">
            <a href="camp.php" style="background-color: #e74c3c; color: white; padding: 10px 20px; border-radius: 5px; font-size: 16px; text-decoration: none;">Cancel</a>
        </div>
    </form>
</div>

</body>
</html>
