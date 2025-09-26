<html>
<head>
	<title> update Blood Group </title>
</head>
<body>

<?php

require_once("config/connection.php");


if(isset($_GET['grid']))
{
$id = $_GET['grid'];

$sql="Select * from blood_group where Group_Id = '".$id."'";
$result=mysqli_query($conn,$sql);
$row=mysqli_fetch_array($result);
}
if ($_SERVER["REQUEST_METHOD"] == "POST")
{
	if (isset($_POST["gr_name"]))
	{
		$Group_name =$_POST["gr_name"];
	
		
		if($Group_name !='')
		{
			$Group_name=mysqli_real_escape_string($conn,$Group_name);
			
			 echo $sql="update blood_group set Group_Name='".$Group_name."' where Group_Id= '".$id."'";
			$result=mysqli_query($conn,$sql);
			if($result)
			{
				header("Location:Group.php");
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
                                <h4 class="title">Update Blood Group</h4>
                            </div>
                            <div class="content">
                                <form name="blood bank" method="POST" >
                                    <div class="row">
                                        <div class="col-md-5">
										<div class="form-group">
                                                <label> Blood Group name </label>
                                               <input type="text" name="gr_name" class="form-control" value=<?php echo $row['Group_Name'] ?>>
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

