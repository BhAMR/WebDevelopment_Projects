<html>
<head>
	<title> update user </title>
</head>
<body>

<?php

require_once("config/connection.php");


if(isset($_GET['cyid']))
{
$id = $_GET['cyid'];

$sql="Select * from city where City_Id = '".$id."'";
$result=mysqli_query($conn,$sql);
$row=mysqli_fetch_array($result);
}
if ($_SERVER["REQUEST_METHOD"] == "POST")
{
	if ( isset($_POST["cy_name"]))
	{
		
		$cy_name =$_POST["cy_name"];
		
		if($cy_name !='')
		{
			
			$cy_name=mysqli_real_escape_string($conn,$cy_name);
			
			$sql="update city set City_Name='".$cy_name."' where City_Id= '".$id."'";
			$result=mysqli_query($conn,$sql);
			if($result)
			{
				header("Location:City.php");
			}
		}
			else
			{	
				echo "value is null";
			}
	}
		else
		{
			echo "value is not set";
		}
}
include ("header.php");
?>
<div class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-8">
                        <div class="card">
                            <div class="header">
                                <h4 class="title">Update</h4>
                            </div>
                            <div class="content">
                                <form name="blood bank" method="POST" >
                                    <div class="row">
                                        <div class="col-md-5">
										<div class="form-group">
                                                <label>City name </label>
                                               <input type="text" name="cy_name" class="form-control" value=<?php echo $row['City_Name'] ?>>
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
