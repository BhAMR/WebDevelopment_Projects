<html>
<head>
	<title> update Blood Request </title>
</head>
<body>

<?php

require_once("config/connection.php");


if(isset($_GET['Rid']))
{
$id = $_GET['Rid'];

$sql="Select * from blood_request where R_Id = '".$id."'";
$result=mysqli_query($conn,$sql);
$row=mysqli_fetch_array($result);
}
if ($_SERVER["REQUEST_METHOD"] == "POST")
{ 
	if (isset($_POST["r_des"]) && isset($_POST["r_status"]))
	{ 
		$R_Description =$_POST["r_des"];
		$R_Status =$_POST["r_status"];
		
		if($R_Description !='' && $R_Status !='')
		{
			$R_Description=mysqli_real_escape_string($conn,$R_Description);
			$R_Status=mysqli_real_escape_string($conn,$R_Status);
			$sql="update blood_request set R_Description='".$R_Description."',R_Status='".$R_Status."' where R_Id= '".$id."'";
			$result=mysqli_query($conn,$sql);
			if($result)
			{
				header("Location:bloodrequest.php");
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
                                <h4 class="title"><b><i><u>Update request</b></i></u></h4>
                            </div>
                            <div class="content">
                                <form name="blood bank" method="POST" >
                                    <div class="row">
                                        <div class="col-md-5">
										
										<div class="form-group">
                                                <label>Request Description </label>
                                               <input type="text" name="r_des" class="form-control" value=<?php echo $row['R_Description'] ?>>
                                            </div>
										<div class="form-group">
                                                <label>Request Status </label>
                                               <input type="text" name="r_status" class="form-control" value=<?php echo $row['R_Status'] ?>>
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
