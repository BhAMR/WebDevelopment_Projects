<?php 

require_once("config/connection.php"); 

	if(isset($_GET['Rid']))
	{
		$id = $_GET['Rid'];
		$sql="update blood_request set R_Status=2 where R_Id= '".$id."'";
		$result=mysqli_query($conn,$sql);
		
	}
	header("Location:bloodrequest.php");
?>