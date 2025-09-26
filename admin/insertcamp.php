<?php require_once("config/connection.php"); 

if ($_SERVER["REQUEST_METHOD"] == "POST")
{

	if (isset($_POST["Ca_Location"]) && isset($_POST["Ca_Startime"]) && isset($_POST["Ca_Endtime"]) && isset($_POST["Ca_Date"]) 
	&& isset($_POST["B_Id"]))
	{
			
			$Ca_Location =$_POST["Ca_Location"];
			$Ca_Startime =$_POST["Ca_Startime"];
			$Ca_Endtime =$_POST["Ca_Endtime"];
			$Ca_Date =$_POST["Ca_Date"];
			$B_Id =$_POST["B_Id"];
			
		
		if($Ca_Location !='' && $Ca_Startime !='' && $Ca_Endtime !='' && $Ca_Date !='' && $B_Id !='')
		{
			$Ca_Location=mysqli_real_escape_string($conn,$Ca_Location);
			$Ca_Startime=mysqli_real_escape_string($conn,$Ca_Startime);
			$Ca_Endtime=mysqli_real_escape_string($conn,$Ca_Endtime);
			$Ca_Date=mysqli_real_escape_string($conn,$Ca_Date);
			$B_Id=mysqli_real_escape_string($conn,$B_Id);

			$sql= "insert into camp_details (Ca_Location,Ca_Startime,Ca_Endtime,Ca_Date,B_Id) values('".$Ca_Location."','".$Ca_Startime."','".$Ca_Endtime."','".$Ca_Date."','".$B_Id."')";
			$result=mysqli_query($conn,$sql);
			if($result)
				{
					header("Location:camp.php");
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
                                <h4 class="title">Add Camp</h4>
                            </div>
                            <div class="content">
                                <form name="blood bank" method="POST" >
                                    <div class="row">
                                        <div class="col-md-5">


                                            <div class="form-group">
                                                <label>Camp Location </label>
                                                <input type="text" class="form-control"  name ="Ca_Location" placeholder="Location">
                                            </div>
                                      
											<div class="form-group">
                                                <label>Camp Startime</label>
                                                <input type="time" class="form-control"  name ="Ca_Startime" placeholder="Start Time">
                                            </div>	
											
											<div class="form-group">
                                                <label>Camp Endtime</label>
                                                <input type="time" class="form-control"  name ="Ca_Endtime" placeholder="End Time">
                                            </div>	
											
											<div class="form-group">
                                                <label>Camp Date</label>
                                                <input type="date" class="form-control"  name ="Ca_Date" placeholder="insert date">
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