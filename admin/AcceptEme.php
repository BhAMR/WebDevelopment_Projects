<html>
<head>
	<title> update area </title>
</head>
<body>

<?php

require_once("config/connection.php");


if(isset($_GET['Eid']))
{
$id = $_GET['Eid'];

			
			$sql="update emergency set E_Status='1' where E_Id= '".$id."'";
			$result=mysqli_query($conn,$sql);
			if($result)
			{
				header("Location:emergency.php");
			}

			else
			{	
				echo "value is null";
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
                                <h4 class="title">Update Area</h4>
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