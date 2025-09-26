<?php require_once("config/connection.php"); 

include("header.php");

if ($_SERVER["REQUEST_METHOD"] == "POST")
{
	if (isset($_POST["F_Detail"]) && isset($_POST["F_Date"]) && isset($_POST["U_Id"]))
	{
		$F_Detail =$_POST["F_Detail"];
		$F_Date =$_POST["F_Date"];																
		$U_Id =$_POST["U_Id"];
		
		
		if($F_Detail !='' && $F_Date !='' && $U_Id !='')
		{
		
		$F_Detail=mysqli_real_escape_string($conn,$F_Detail);		
		$F_Date =mysqli_real_escape_string($conn,$F_Date);
		$U_Id ==mysqli_real_escape_string($conn,$U_Id);
		
		echo	$sql= "insert into feedback (F_Detail ,F_Date ,U_Id ,B_Id ) values('".$F_Detail."','".$F_Date."','".$U_Id."','".$bdi."')";
			$result=mysqli_query($conn,$sql);
			if($result)
				{
					header("Location:feedback.php");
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
                                                <label>Feedback Details </label>
                                                <input type="text" class="form-control"  name ="F_Detail"placeholder="Details">
                                            </div>
                                      
											<div class="form-group">
                                                <label>Feedback Date</label>
                                                <input type="text" class="form-control"  name ="F_Date"placeholder="Date">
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
	
	

