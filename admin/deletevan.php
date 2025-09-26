<?php 

require_once("config/connection.php"); 

	if(isset($_GET['vid']))
	{
		$id = $_GET['vid'];
		$sql = "DELETE FROM van_details WHERE V_Id='".$id."' ";
		$result = mysqli_query($conn,$sql);
	}
	header("Location:van.php");
?>