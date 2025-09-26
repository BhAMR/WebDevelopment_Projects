<?php 

require_once("config/connection.php"); 

	if(isset($_GET['cid']))
	{
		$id = $_GET['cid'];
		$sql = "DELETE FROM camp_details WHERE Ca_Id='".$id."' ";
		$result = mysqli_query($conn,$sql);
	}
	header("Location:camp.php");
?>