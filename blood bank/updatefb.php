<html>
<head>
	<title> update fb </title>
</head>
<body>

<?php

require_once("config/connection.php");


if(isset($_GET['fdid']))
{
$id = $_GET['fdid'];

$sql="Select * from feedback where F_Id = '".$id."'";
$result=mysqli_query($conn,$sql);
$row=mysqli_fetch_array($result);
}
if ($_SERVER["REQUEST_METHOD"] == "POST")
{
	if (isset($_POST["f_detail"]) && isset($_POST["f_date"]))
	{
		$F_Detail=$_POST["f_detail"];
		$F_Date=$_POST["f_date"];
		
		if($F_Detail !='' && $F_Date !='')
		{
			$F_Detail=mysqli_real_escape_string($conn,$F_Detail);
			$F_Date=mysqli_real_escape_string($conn,$F_Date);
			
			$sql="update feedback set F_Detail='".$F_Detail."',F_Date='".$F_Date."' where F_Id= '".$id."'";
			$result=mysqli_query($conn,$sql);
			if($result)
			{
				header("Location:feedback.php");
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
                                <h4 class="title"><b><i><u>Update feedback details</b></i></u></h4>
                            </div>
                            <div class="content">
                                <form name="blood bank" method="POST" >
                                    <div class="row">
                                        <div class="col-md-5">
										
										<div class="form-group">
                                                <label>Feedback Detail </label>
                                               <input type="text" name="f_detail" class="form-control" value=<?php echo $row['F_Detail'] ?>>
                                            </div>
											
										<div class="form-group">
                                                <label>Feedback Date </label>
                                               <input type="date" name="f_date" class="form-control" value=<?php echo $row['F_Date'] ?>>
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
