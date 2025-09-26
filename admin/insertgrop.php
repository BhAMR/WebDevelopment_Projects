<?php require_once("config/connection.php"); 


if ($_SERVER["REQUEST_METHOD"] == "POST")
{
	if (isset($_POST["Group_Name"]))
	{
		$Group_name =$_POST["Group_Name"];
		
		if($Group_name !='')
		{
			$Group_name=mysqli_real_escape_string($conn,$Group_name);

		echo	$sql= "insert into blood_group (Group_Name) values('".$Group_name."')";
			$result=mysqli_query($conn,$sql);
			if($result)
				{
					header("Location:Group.php");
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
                                <h4 class="title">Add Blood Group</h4>
                            </div>
                            <div class="content">
                                <form name="blood bank" method="POST" >
                                    <div class="row">
                                        <div class="col-md-5">


                                            <div class="form-group">
                                                <label>Blood Group Name </label>
                                                <input type="text" class="form-control"  name ="Group_Name"placeholder="Name">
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

