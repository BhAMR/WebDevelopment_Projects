<?php require_once("config/connection.php"); 
ob_start();

include("header.php");

if ($_SERVER["REQUEST_METHOD"] == "POST")
{

	if (isset($_POST["Ca_Location"]) && isset($_POST["Ca_Startime"]) && isset($_POST["Ca_Endtime"]) && isset($_POST["Ca_Date"])  && isset($_POST["Ca_Des"]) && isset($_POST["Ca_Address"]) )
	{
			
			$Ca_Location =$_POST["Ca_Location"];
			$Ca_Startime =$_POST["Ca_Startime"];
			$Ca_Endtime =$_POST["Ca_Endtime"];
			$Ca_Date =$_POST["Ca_Date"];
			$Ca_Des =$_POST["Ca_Des"];
			$Ca_Address =$_POST["Ca_Address"];
			
		
		if($Ca_Location !='' && $Ca_Startime !='' && $Ca_Endtime !='' && $Ca_Date !='')
		{
			$Ca_Location=mysqli_real_escape_string($conn,$Ca_Location);
			$Ca_Startime=mysqli_real_escape_string($conn,$Ca_Startime);
			$Ca_Endtime=mysqli_real_escape_string($conn,$Ca_Endtime);
			$Ca_Date=mysqli_real_escape_string($conn,$Ca_Date);
			$Ca_Des=mysqli_real_escape_string($conn,$Ca_Des);
			$Ca_Address=mysqli_real_escape_string($conn,$Ca_Address);
		

			$sql= "insert into camp_details (Ca_Location,Ca_Startime,Ca_Endtime,Ca_Date,Ca_Des,Ca_Address,B_Id) values('".$Ca_Location."','".$Ca_Startime."','".$Ca_Endtime."','".$Ca_Date."','".$Ca_Des."','".$Ca_Address."','".$bdi."')";
			$result=mysqli_query($conn,$sql);
			if($result)
				{
					header("Location:camp.php");

                   // echo "<script>alert('Camp Added..')</script>";
				}

                else 
                {
                    echo "<script>alert('something went wrong..')</script>";
                }
		}
	
	}
}

?>

<div class="content" style="max-width: 900px; margin: 30px auto; background-color: #ffffff; border-radius: 8px; padding: 20px; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);">
    <h2 style="color: #2c3e50; font-weight: bold; text-transform: uppercase; margin-bottom: 20px; text-align: center;">Add Camp</h2>
    <form name="blood bank" method="POST" style="display: flex; flex-direction: column; align-items: center;">

        <div style="display: flex; justify-content: space-between; margin-bottom: 20px; width: 100%; max-width: 350px;">
            <label style="font-size: 15px; font-family: 'Arial', sans-serif; color: #34495e; width: 35%;">Camp Location</label>
            <input type="text" class="form-control" name="Ca_Location" placeholder="Location" style="width: 60%; padding: 10px; border: 1px solid #bdc3c7; border-radius: 5px;">
        </div>

        <div style="display: flex; justify-content: space-between; margin-bottom: 20px; width: 100%; max-width: 350px;">
            <label style="font-size: 15px; font-family: 'Arial', sans-serif; color: #34495e; width: 35%;">Camp Start Time</label>
            <input type="time" class="form-control" name="Ca_Startime" placeholder="Start Time" style="width: 60%; padding: 10px; border: 1px solid #bdc3c7; border-radius: 5px;">
        </div>

        <div style="display: flex; justify-content: space-between; margin-bottom: 20px; width: 100%; max-width: 350px;">
            <label style="font-size: 15px; font-family: 'Arial', sans-serif; color: #34495e; width: 35%;">Camp End Time</label>
            <input type="time" class="form-control" name="Ca_Endtime" placeholder="End Time" style="width: 60%; padding: 10px; border: 1px solid #bdc3c7; border-radius: 5px;">
        </div>

        <div style="display: flex; justify-content: space-between; margin-bottom: 20px; width: 100%; max-width: 350px;">
            <label style="font-size: 15px; font-family: 'Arial', sans-serif; color: #34495e; width: 35%;">Camp Date</label>
            <input type="date" class="form-control" name="Ca_Date" placeholder="Insert Date" style="width: 60%; padding: 10px; border: 1px solid #bdc3c7; border-radius: 5px;">
        </div>

        <div style="display: flex; justify-content: space-between; margin-bottom: 20px; width: 100%; max-width: 350px;">
            <label style="font-size: 15px; font-family: 'Arial', sans-serif; color: #34495e; width: 35%;">Camp Description</label>
            <input type="text" class="form-control" name="Ca_Des" placeholder="Description" style="width: 60%; padding: 10px; border: 1px solid #bdc3c7; border-radius: 5px;">
        </div>

        <div style="display: flex; justify-content: space-between; margin-bottom: 20px; width: 100%; max-width: 350px;">
            <label style="font-size: 15px; font-family: 'Arial', sans-serif; color: #34495e; width: 35%;">Camp Address</label>
            <input type="text" class="form-control" name="Ca_Address" placeholder="Address" style="width: 60%; padding: 10px; border: 1px solid #bdc3c7; border-radius: 5px;">
        </div>

        <div style="display: flex; justify-content: center; gap: 20px; margin-top: 20px;">
            <input type="submit" value="Save" class="btn btn-info" style="background-color: #3498db; color: white; padding: 12px 25px; border: none; border-radius: 5px; font-size: 16px; cursor: pointer; transition: background-color 0.3s;">
            <a href="camp.php" class="btn btn-danger" style="background-color: #e74c3c; color: white; padding: 12px 25px; border: none; border-radius: 5px; font-size: 16px; cursor: pointer; text-decoration: none; transition: background-color 0.3s;">Cancel</a>
        </div>
    </form>
</div>
</form>
<?php
	
	
include("footer.php");
?>