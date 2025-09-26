<html>
<head>
    <title>Update Van</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f4f6f7; margin: 0; padding: 0;">
<?php 
    require_once("config/connection.php"); 
    
    if (isset($_GET['vid'])) {
        $id = $_GET['vid'];
        $sql = "SELECT * FROM van_details WHERE V_Id = '".$id."'";
        $result = mysqli_query($conn, $sql);
        $row = mysqli_fetch_array($result);
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        if (isset($_POST["v_location"]) && isset($_POST["v_startime"]) && isset($_POST["v_endtime"]) && isset($_POST["v_date"])) {
            $V_Location = $_POST["v_location"];
            $V_Startime = $_POST["v_startime"];
            $V_Endtime = $_POST["v_endtime"];
            $V_Date = $_POST["v_date"];

            if ($V_Location != '' && $V_Startime != '' && $V_Endtime != '' && $V_Date != '') {
                $V_Location = mysqli_real_escape_string($conn, $V_Location);
                $V_Startime = mysqli_real_escape_string($conn, $V_Startime);
                $V_Endtime = mysqli_real_escape_string($conn, $V_Endtime);
                $V_Date = mysqli_real_escape_string($conn, $V_Date);

                $sql = "UPDATE van_details SET V_Location='".$V_Location."', V_Startime='".$V_Startime."', V_Endtime='".$V_Endtime."', V_Date='".$V_Date."' WHERE V_Id='".$id."'";
                $result = mysqli_query($conn, $sql);
                if ($result) {
                    header("Location:van.php");
                    exit();
                } else {
                    echo "Something went wrong...";
                }
            }
        }
    }

    include("header.php");
?>

<div class="content" style="max-width: 800px; margin: 30px auto; background-color: #ffffff; border-radius: 10px; padding: 30px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);">
    <h2 style="text-align: center; color: #2c3e50; font-weight: bold; text-transform: uppercase;">Update Van Details</h2>
    <form name="blood bank" method="POST" style="margin-top: 20px;">
        <div style="margin-bottom: 20px;">
            <label style="font-weight: bold; color: #34495e; display: block;">Van Location</label>
            <input type="text" name="v_location" style="width: 100%; padding: 10px; border: 1px solid #bdc3c7; border-radius: 5px;" value="<?php echo $row['V_Location']; ?>">
        </div>
        <div style="margin-bottom: 20px;">
            <label style="font-weight: bold; color: #34495e; display: block;">Van Start Time</label>
            <input type="time" name="v_startime" style="width: 100%; padding: 10px; border: 1px solid #bdc3c7; border-radius: 5px;" value="<?php echo $row['V_Startime']; ?>">
        </div>
        <div style="margin-bottom: 20px;">
            <label style="font-weight: bold; color: #34495e; display: block;">Van End Time</label>
            <input type="time" name="v_endtime" style="width: 100%; padding: 10px; border: 1px solid #bdc3c7; border-radius: 5px;" value="<?php echo $row['V_Endtime']; ?>">
        </div>
        <div style="margin-bottom: 20px;">
            <label style="font-weight: bold; color: #34495e; display: block;">Van Date</label>
            <input type="date" name="v_date" style="width: 100%; padding: 10px; border: 1px solid #bdc3c7; border-radius: 5px;" value="<?php echo $row['V_Date']; ?>">
        </div>
        <div style="text-align: center;">
            <input type="submit" value="Update" style="background-color: #3498db; padding: 10px 15px; color: white; border-radius: 5px; text-decoration: none; font-size: 18px; font-weight: 600; transition: background-color 0.3s;">
			<a href="van.php" style="background-color: red; padding: 10px 15px; color: white; border-radius: 5px; text-decoration: none; font-size: 18px; font-weight: 600; transition: background-color 0.3s;">Cancel</a>
    
		</div>
    </form>

</div>

<?php include("footer.php"); ?>

</body>
</html>
