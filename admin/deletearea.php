<?php 

require_once("config/connection.php"); 

	if(isset($_GET['Arid']))
	{
		$id = $_GET['Arid'];
		$sql = "DELETE FROM area WHERE Area_Id='".$id."' ";
		$result = mysqli_query($conn,$sql);
	}
	header("Location:area.php");
?>