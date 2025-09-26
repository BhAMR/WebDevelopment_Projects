<?php require_once("config/connection.php"); 

if ($_SERVER["REQUEST_METHOD"] == "POST")
{
	if (isset($_POST["V_Location"]) && isset($_POST["V_Startime"]) && isset($_POST["V_Endtime"]) && isset($_POST["V_Date"]) 
	&& isset($_POST["B_Id"]) && isset($_POST["Area_Id"]))
	{
		$V_Location =$_POST["V_Location"];
		$V_Startime =$_POST["V_Startime"];
		$V_Endtime =$_POST["V_Endtime"];
		$V_Date =$_POST["V_Date"];
		$B_Id =$_POST["B_Id"];
		$Area_Id =$_POST["Area_Id"];
		
		if( $V_Location !='' && $V_Startime !='' && $V_Endtime !='' && $V_Date !='' && $B_Id !='' && $Area_Id !='')
		{
			$V_Location=mysqli_real_escape_string($conn,$V_Location);
			$V_Startime=mysqli_real_escape_string($conn,$V_Startime);
			$V_Endtime=mysqli_real_escape_string($conn,$V_Endtime);
			$V_Date=mysqli_real_escape_string($conn,$V_Date);
			$B_Id=mysqli_real_escape_string($conn,$B_Id);
			$Area_Id=mysqli_real_escape_string($conn,$Area_Id);

		echo	$sql= "insert into van_details (V_Location,V_Startime,V_Endtime,V_Date,B_Id,Area_Id) values('".$V_Location."','".$V_Startime."','".$V_Endtime."','".$V_Date."','".$B_Id."','".$Area_Id."')";
			$result=mysqli_query($conn,$sql);
			if($result)
				{
					header("Location:van.php");
				}
		}
	
	}
}


include("header.php");
?>

<div class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-8">
                        <div class="card">
                            <div class="header">
                                <h4 class="title">Add Van</h4>
                            </div>
                            <div class="content">
                                <form name="blood bank" method="POST" >
                                    <div class="row">
                                        <div class="col-md-5">


                                            <div class="form-group">
                                                <label>Van Location </label>
                                                <input type="text" class="form-control"  name ="V_Location" placeholder="Location">
                                            </div>
                                      
											<div class="form-group">
                                                <label>Van Startime</label>
                                                <input type="time" class="form-control"  name ="V_Startime" placeholder="Start Time">
                                            </div>	
											
											<div class="form-group">
                                                <label>Van Endtime</label>
                                                <input type="time" class="form-control"  name ="V_Endtime" placeholder="End Time">
                                            </div>	
											
											<div class="form-group">
                                                <label>Van Date</label>
                                                <input type="date" class="form-control"  name ="V_Date" placeholder="Insert date">
                                            </div>	
											
											
											<div class="form-group">
                                                <label>Blood Bank Name</label>
                                                <select name="B_Id">
													<?php
														$sql = "select * from blood_bank";
														$result=mysqli_query($conn,$sql);
														while($row =mysqli_fetch_array($result))
															{
													?>
																<option value="<?php echo $row['B_Id'];?>"> <?php echo $row['B_Name'];?>
																
																
															<?php
															}
															
															?>
															
												</select>
                                            </div>
	
											<div class="form-group">
                                                <label>Area Name</label>
                                                <select name="Area_Id">
													<?php
															$sql = "select * from area";
															$result=mysqli_query($conn,$sql);
															while($row =mysqli_fetch_array($result))
															{
													?>
																<option value="<?php echo $row['Area_Id'];?>"> <?php echo $row['Area_Name'];?>
																
																
															<?php
															}
															
															?>
															
												</select>
                                            </div>
											
											
											 <input type="submit" class="btn btn-info btn-fill pull-right" value="SAVE">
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