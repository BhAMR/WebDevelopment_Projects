<?php 

require_once("config/connection.php"); 

	if(isset($_GET['grid']))
	{
		$id = $_GET['grid'];
		$sql = "DELETE FROM blood_group WHERE Group_Id='".$id."' ";
		$result = mysqli_query($conn,$sql);
	}
	header("Location:Group.php");
?>