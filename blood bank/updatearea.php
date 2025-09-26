<html>
<head>
	<title> update area </title>
</head>
<body>

<?php

require_once("config/connection.php");


if(isset($_GET['Arid']))
{
$id = $_GET['Arid'];

$sql="Select * from area where Area_Id = '".$id."'";
$result=mysqli_query($conn,$sql);
$row=mysqli_fetch_array($result);
}
if ($_SERVER["REQUEST_METHOD"] == "POST")
{
	if (isset($_POST["ar_name"]))
	{
		$Area_name =$_POST["ar_name"];
	
		
		if($Area_name !='')
		{
			$Area_name=mysqli_real_escape_string($conn,$Area_name);
			
			 echo $sql="update area set Area_Name='".$Area_name."' where Area_Id= '".$id."'";
			$result=mysqli_query($conn,$sql);
			if($result)
			{
				header("Location:area.php");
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
                                                <label>Area name </label>
                                               <input type="text" name="ar_name" class="form-control" value=<?php echo $row['Area_Name'] ?>>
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