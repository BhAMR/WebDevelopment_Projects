<html>
<head>
	<title> Update Camp</title>
</head>
<body>

<?php

require_once("config/connection.php");


if(isset($_GET['cid']))
{
$id = $_GET['cid'];

$sql="Select * from camp_details where Ca_Id = '".$id."'";
$result=mysqli_query($conn,$sql);
$row=mysqli_fetch_array($result);
}
if ($_SERVER["REQUEST_METHOD"] == "POST")
{
	if (isset($_POST["ca_location"]) && isset($_POST["ca_startime"]) && isset($_POST["ca_endtime"]) && isset($_POST["ca_date"]))
	{
		$Ca_Location =$_POST["ca_location"];
		$Ca_Startime =$_POST["ca_startime"];
		$Ca_Endtime =$_POST["ca_endtime"];
		$Ca_Date =$_POST["ca_date"];
		
		if($Ca_Location !='' && $Ca_Startime !='' && $Ca_Endtime !='' && $Ca_Date !='')
		{
			$Ca_Location=mysqli_real_escape_string($conn,$Ca_Location);
			$Ca_Startime=mysqli_real_escape_string($conn,$Ca_Startime);
			$Ca_Endtime=mysqli_real_escape_string($conn,$Ca_Endtime);
			$Ca_Date=mysqli_real_escape_string($conn,$Ca_Date);
			$sql="update camp_details set Ca_Location='".$Ca_Location."',Ca_Startime='".$Ca_Startime."',Ca_Endtime='".$Ca_Endtime."',Ca_Date='".$Ca_Date."' where Ca_Id= '".$id."'";
			$result=mysqli_query($conn,$sql);
			if($result)
			{
					header("Location:camp.php");
			}	
		}
			else
			{	
				echo "value is null";
			}
	}
		else
		{
			echo "value is not set";
		}
}
include ("header.php");
?>
<div class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-8">
                        <div class="card">
                            <div class="header">
                                <h4 class="title">Update Camp</h4>
                            </div>
                            <div class="content">
                                <form name="blood bank" method="POST" >
                                    <div class="row">
                                        <div class="col-md-5">
										<div class="form-group">
                                                <label>Camp Location </label>
                                               <input type="text" name="ca_location" class="form-control" value=<?php echo $row['Ca_Location'] ?>>
                                            </div>
											
										<div class="form-group">
                                                <label>Camp Startime </label>
                                               <input type="time" name="ca_startime" class="form-control" value=<?php echo $row['Ca_Startime'] ?>>
                                            </div>

										<div class="form-group">
                                                <label>Camp Endtime </label>
                                               <input type="time" name="ca_endtime" class="form-control" value=<?php echo $row['Ca_Endtime'] ?>>
                                            </div>

	
										<div class="form-group">
                                                <label>Camp Date </label>
                                               <input type="date" name="ca_date" class="form-control" value=<?php echo $row['Ca_Date'] ?>>
											</div>
											
											<input type="submit" class="btn btn-info btn-fill pull-right" value="UPDATE">
                                    <div class="clearfix"></div>
                                </form>
                            </div>
                        </div>
                    </div>
                   
                </div>
            </div>
        </div>
</form>
<?php
	
	
include("footer.php");
?>