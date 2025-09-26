<?php 

require_once("config/connection.php"); 

	if(isset($_GET['Rid']))
	{
		$id = $_GET['Rid'];
		$sql = "DELETE FROM blood_request WHERE R_Id='".$id."' ";
		$result = mysqli_query($conn,$sql);
	}
	header("Location:bloodrequest.php");
?>