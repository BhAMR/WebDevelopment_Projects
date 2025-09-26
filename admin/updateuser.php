<html>
<head>
	<title> update user </title>
</head>
<body>
<?php

require_once("config/connection.php");


if(isset($_GET['uid']))
{
$id = $_GET['uid'];

$sql="Select * from user where u_id = '".$id."'";
$result=mysqli_query($conn,$sql);
$row=mysqli_fetch_array($result);
}

if ($_SERVER["REQUEST_METHOD"] == "POST")
{
	if ( isset($_POST["u_name"]) && isset($_POST["u_contactno"]) && isset($_POST["u_email"])  && isset($_POST["u_add"]) && isset($_POST["u_age"]))
	{
		
		$U_Name =$_POST["u_name"];
		$U_Contactno =$_POST["u_contactno"];
		$U_Email_id =$_POST["u_email"];
		$U_Address =$_POST["u_add"];
		$U_Age =$_POST["u_age"];
		
		if($U_Name !='' && $U_Contactno !='' && $U_Email_id !='' && $U_Address !='' && $U_Age !='' )
		{

			$U_Name=mysqli_real_escape_string($conn,$U_Name);
			$U_Contactno=mysqli_real_escape_string($conn,$U_Contactno);
			$U_Email_id=mysqli_real_escape_string($conn,$U_Email_id);
			$U_Address=mysqli_real_escape_string($conn,$U_Address);
			$U_Age=mysqli_real_escape_string($conn,$U_Age);
			
		echo	$sql= "update user set U_Name='".$U_Name."',U_Contactno='".$U_Contactno."',U_Email_id='".$U_Email_id."',U_Address='".$U_Address."',U_Age='".$U_Age."' where U_Id= '".$id."'";
			$result=mysqli_query($conn,$sql);
			if($result)
				{
					header("Location:blood_bank_user.php");
				}
		}
	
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
                                <h4 class="title">Update User</h4>
                            </div>
                            <div class="content">
                                <form name="blood bank" method="POST" >
                                    <div class="row">
                                        <div class="col-md-5">
										
										<div class="form-group">
                                                <label>User name </label>
                                               <input type="text" name="u_name" class="form-control" value=<?php echo $row['U_Name'] ?>>
                                            </div>
											
										<div class="form-group">
                                                <label>User Conatct No </label>
                                               <input type="text" name="u_contactno" class="form-control" value=<?php echo $row['U_Contactno'] ?>>
                                            </div>
											
										<div class="form-group">
                                                <label>User Email Id </label>
                                               <input type="text" name="u_email" class="form-control" value=<?php echo $row['U_Email_id'] ?>>
                                            </div>
										
										<div class="form-group">
                                                <label>User Address </label>
                                               <input type="text" name="u_add" class="form-control" value=<?php echo $row['U_Address'] ?>>
                                            </div>
											
										<div class="form-group">
                                                <label>User Age</label>
                                               <input type="text" name="u_age" class="form-control" value=<?php echo $row['U_Age'] ?>>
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
