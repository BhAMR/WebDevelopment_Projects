<?php require_once("config/connection.php"); 

if ($_SERVER["REQUEST_METHOD"] == "POST")
{
	if ( isset($_POST["cy_name"]))
	{
		$cy_name =$_POST["cy_name"];
		
		if($cy_name !='')
		{
			$cy_name=mysqli_real_escape_string($conn,$cy_name);

			$sql= "insert into city (City_Name) values('".$cy_name."')";
			$result=mysqli_query($conn,$sql);
			if($result)
				{
					header("Location:City.php");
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
                                                <label>City Name </label>
                                                <input type="text" class="form-control"  name ="cy_name" placeholder="Name">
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
	
	


