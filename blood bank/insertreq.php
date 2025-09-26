<?php require_once("config/connection.php"); 

include("header.php");

if ($_SERVER["REQUEST_METHOD"] == "POST")
{
	
	if (isset($_POST["R_Description"]) && isset($_POST["R_Status"]) && isset($_POST["U_Id"]) && isset($_POST["Group_Id"]))
	{
	
		$R_Description =$_POST["R_Description"];
		$R_Status =$_POST["R_Status"];
		$U_Id =$_POST["U_Id"];
		$Group_Id =$_POST["Group_Id"];
		
		
		
		
		if( $R_Description !='' && $R_Status !='' && $U_Id !='' && $Group_Id !='')
		{
			$R_Description=mysqli_real_escape_string($conn,$R_Description);
			$R_Status=mysqli_real_escape_string($conn,$R_Status);
			$U_Id=mysqli_real_escape_string($conn,$U_Id);
			$Group_Id=mysqli_real_escape_string($conn,$Group_Id);
			
			$sql= "insert into blood_request (R_Description,R_Status,U_Id,Group_Id,B_Id) values('".$R_Description."','".$R_Status."','".$U_Id."','".$Group_Id."','".$bdi."')";
			$result=mysqli_query($conn,$sql);
			if($result)
				{
					header("Location:bloodrequest.php");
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
                                                <label>Request Description </label>
                                                <input type="text" class="form-control"  name ="R_Description" placeholder="Description">
                                            </div>
                                      
											<div class="form-group">
                                                <label>Request Status </label>
                                                <input type="text" class="form-control"  name ="R_Status" placeholder="Status">
                                            </div>
                                      
											<div class="form-group">
                                                <label>User Name</label>
                                                <select name="U_Id">
													<?php
														$sql = "select * from user";
														$result=mysqli_query($conn,$sql);
														while($row =mysqli_fetch_array($result))
															{
													?>
																<option value="<?php echo $row['U_Id'];?>"> <?php echo $row['U_Name'];?>
																
																
															<?php
															}
															
															?>
															
												</select>
                                            </div>
											
											<div class="form-group">
                                                <label>Blood Group Name</label>
                                                <select name="Group_Id">
													<?php
														$sql = "select * from blood_group";
														$result=mysqli_query($conn,$sql);
														while($row =mysqli_fetch_array($result))
															{
													?>
																<option value="<?php echo $row['Group_Id'];?>"> <?php echo $row['Group_Name'];?>
																
																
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
	
	

