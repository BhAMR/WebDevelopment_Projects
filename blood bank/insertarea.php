<?php require_once("config/connection.php"); 

if ($_SERVER["REQUEST_METHOD"] == "POST")
{
	if ( isset($_POST["Area_Name"]) && isset($_POST["City_Id"]))
	{
		$Area_Name =$_POST["Area_Name"];
		$City_Id =$_POST["City_Id"];
		
		if($Area_Name !='' && $City_Id !='')
		{
			$Area_Name=mysqli_real_escape_string($conn,$Area_Name);
			$City_Id=mysqli_real_escape_string($conn,$City_Id);
			$sql= "insert into area (Area_Name,City_Id) values('".$Area_Name."','".$City_Id."')";
			$result=mysqli_query($conn,$sql);
			if($result)
				{
					header("Location:area.php");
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
                                <h4 class="title">Edit Profile</h4>
                            </div>
                            <div class="content">
                                <form name="blood bank" method="POST" >
                                    <div class="row">
                                        <div class="col-md-5">


                                            <div class="form-group">
                                                <label>Area Name </label>
                                                <input type="text" class="form-control"  name ="Area_Name"placeholder="Name">
                                            </div>
                                      
											<div class="form-group">
                                                <label>City Name</label>
                                                <select name="City_Id">
													<?php
															$sql = "select * from city";
															$result=mysqli_query($conn,$sql);
															while($row =mysqli_fetch_array($result))
															{
													?>
																<option value="<?php echo $row['City_Id'];?>"> <?php echo $row['City_Name'];?>
																
																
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

	