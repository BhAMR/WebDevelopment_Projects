<?php require_once("config/connection.php"); 
	
	if ($_SERVER["REQUEST_METHOD"] == "POST")
{
	if (isset($_POST["U_Name"]) && isset($_POST["U_Contactno"]) && isset($_POST["U_Email_id"])  && isset($_POST["U_Address"]) && isset($_POST["U_Age"]) && isset($_POST["Area_Id"]) && isset($_POST["Group_Id"]) && isset($_POST["Role_Id"]))
	{ 
	
		$U_Name =$_POST["U_Name"];
		$U_Contactno =$_POST["U_Contactno"];
		$U_Email_id =$_POST["U_Email_id"];
		$U_Address =$_POST["U_Address"];
		$U_Age =$_POST["U_Age"];
		$Area_Id =$_POST["Area_Id"];
		$Group_Id =$_POST["Group_Id"];
		$Role_Id =$_POST["Role_Id"];
		
		
		if($U_Name !='' && $U_Contactno !='' && $U_Email_id !='' && $U_Address !='' && $U_Age !='' && $Area_Id !='' && $Group_Id !='' && $Role_Id !='')
		{
			
	
			$u_Name=mysqli_real_escape_string($conn,$U_Name);
			$U_Cntactno=mysqli_real_escape_string($conn,$U_Contactno);
			$U_Email=mysqli_real_escape_string($conn,$U_Email_id);
			$U_Address=mysqli_real_escape_string($conn,$U_Address);
			$U_Age=mysqli_real_escape_string($conn,$U_Age);
			$Area_Id=mysqli_real_escape_string($conn,$Area_Id);
			$Group_Id=mysqli_real_escape_string($conn,$Group_Id);
			$Role_Id=mysqli_real_escape_string($conn,$Role_Id);
			
			 $sql= "insert into user (U_Name,U_Contactno,U_Email_id,U_Address,U_Age,Area_Id,Group_Id,Role_Id) values('".$U_Name."','".$U_Contactno."','".$U_Email_id."','".$U_Address."','".$U_Age."','".$Area_Id."','".$Group_Id."','".$Role_Id."')";
			
			
			$result=mysqli_query($conn,$sql);
			if($result)
				{
					header("Location:user_name.php");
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
                                                <label>User Name </label>
                                                <input type="text" class="form-control"  name ="U_Name" placeholder="Name">
                                            </div>
											
											<div class="form-group">
                                                <label>User Contactno </label>
                                                <input type="text" class="form-control"  name ="U_Contactno" placeholder="Contact no">
                                            </div>
											
											<div class="form-group">
                                                <label>User Email Id </label>
                                                <input type="text" class="form-control"  name ="U_Email_id" placeholder="Email Id">
                                            </div>
											
											<div class="form-group">
                                                <label>User Address </label>
                                                <input type="text" class="form-control"  name ="U_Address" placeholder="Address">
                                            </div>
											
											<div class="form-group">
                                                <label>User Age </label>
                                                <input type="text" class="form-control"  name ="U_Age" placeholder="Age">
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
											
											<div class="form-group">
                                                <label>Group Name</label>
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
											
											<div class="form-group">
                                                <label>Role Name</label>
                                                <select name="Role_Id">
													<?php
															$sql = "select * from role";
															$result=mysqli_query($conn,$sql);
															while($row =mysqli_fetch_array($result))
															{
													?>
																<option value="<?php echo $row['Role_Id'];?>"> <?php echo $row['Role_Name'];?>
																
																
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
?>s

