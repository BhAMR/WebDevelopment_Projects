<?php require_once("config/connection.php"); 
include("header.php");
if ($_SERVER["REQUEST_METHOD"] == "POST")
{

	if (isset($_POST["B_Name"]) && isset($_POST["B_Contact"]) && isset($_POST["B_Email_Id"]) && isset($_POST["B_Address"]) && isset($_POST["Area_Id"]))
	{
	
		$B_Name =$_POST["B_Name"];
		$B_Contact =$_POST["B_Contact"];
		$B_Email_Id =$_POST["B_Email_Id"];
		$B_Address =$_POST["B_Address"];
		$Area_Id =$_POST["Area_Id"];
		
		if($B_Name !='' && $B_Contact !='' && $B_Email_Id !='' && $B_Address !='' && $Area_Id !='')
		{
			$B_Name=mysqli_real_escape_string($conn,$B_Name);
			$B_Contact=mysqli_real_escape_string($conn,$B_Contact);
			$B_Email_Id=mysqli_real_escape_string($conn,$B_Email_Id);
			$B_Address=mysqli_real_escape_string($conn,$B_Address);
			$Area_Id=mysqli_real_escape_string($conn,$Area_Id);
			
			 $sql= "insert into blood_bank (B_Name,B_Contact,B_Email_Id,B_Address,Area_Id,U_Id) values('".$B_Name."','".$B_Contact."','".$B_Email_Id."','".$B_Address."','".$Area_Id."','".$id."')";
			$result=mysqli_query($conn,$sql);
			if($result)
				{
					
					header("Location:bloodbank.php");
				}
		}
	
	}
}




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
                                                <label>Blood Bank Name </label>
                                                <input type="text" class="form-control"  name ="B_Name"placeholder="Name">
                                            </div>
                                      
											<div class="form-group">
                                                <label>Blood Bank Contact no</label>
                                                <input type="text" class="form-control"  name ="B_Contact"placeholder="Contact No">
                                            </div>
											
											<div class="form-group">
                                                <label>Blood Bank Email Id</label>
                                                <input type="text" class="form-control"  name ="B_Email_Id"placeholder="Email Id">
                                            </div>
											
											<div class="form-group">
                                                <label>Blood Bank Address</label>
                                                <input type="text" class="form-control"  name ="B_Address"placeholder="Address">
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