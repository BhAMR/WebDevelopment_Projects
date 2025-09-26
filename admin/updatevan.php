<html>
<head>
	<title> Update Van </title>
</head>
<body>
<?php 
	require_once("config/connection.php"); 
	
	if(isset($_GET['vid']))
	{
	$id = $_GET['vid'];

	$sql="Select * from van_details where V_Id = '".$id."'";
	$result=mysqli_query($conn,$sql);
	$row=mysqli_fetch_array($result);
	}

if ($_SERVER["REQUEST_METHOD"] == "POST")
{
	if (isset($_POST["v_location"]) && isset($_POST["v_startime"]) && isset($_POST["v_endtime"]) && isset($_POST["v_date"]))
	{
		
		$V_Location =$_POST["v_location"];
		$V_Startime =$_POST["v_startime"];
		$V_Endtime =$_POST["v_endtime"];
		$V_Date =$_POST["v_date"];
		
		
		if($V_Location !='' && $V_Startime !='' && $V_Endtime !='' && $V_Date !='' )
		{
			
			$V_Location=mysqli_real_escape_string($conn,$V_Location);
			$V_Startime=mysqli_real_escape_string($conn,$V_Startime);
			$V_Endtime=mysqli_real_escape_string($conn,$V_Endtime);
			$V_Date=mysqli_real_escape_string($conn,$V_Date);
			
			$sql="update van_details set V_Location='".$V_Location."',V_Startime='".$V_Startime."',V_Endtime='".$V_Endtime."',V_Date='".$V_Date."' where V_Id= '".$id."'";
			$result=mysqli_query($conn,$sql);
			if($result)
				{
					header("Location:van.php");
				}
		}
	
	}
}include ("header.php");
?>
<div class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-8">
                        <div class="card">
                            <div class="header">
                                <h4 class="title">Update Van</h4>
                            </div>
                            <div class="content">
                                <form name="blood bank" method="POST" >
                                    <div class="row">
                                        <div class="col-md-5">
										<div class="form-group">
                                                <label>Van Location </label>
                                               <input type="text" name="v_location" class="form-control" value=<?php echo $row['V_Location'] ?>>
                                            </div>
											
										<div class="form-group">
                                                <label>Van Startime </label>
                                               <input type="time" name="v_startime" class="form-control" value=<?php echo $row['V_Startime'] ?>>
                                            </div>

										<div class="form-group">
                                                <label>Van Endtime </label>
                                               <input type="time" name="v_endtime" class="form-control" value=<?php echo $row['V_Endtime'] ?>>
                                            </div>

	
										<div class="form-group">
                                                <label>Van Date </label>
                                               <input type="date" name="v_date" class="form-control" value=<?php echo $row['V_Date'] ?>>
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

