<?php 

require_once("config/connection.php"); 

	if(isset($_GET['fdid']))
	{
		$id = $_GET['fdid'];
		$sql = "DELETE FROM feedback WHERE F_Id='".$id."' ";
		$result = mysqli_query($conn,$sql);
	}
	header("Location:feedback.php");
?>