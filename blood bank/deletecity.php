<?php 

require_once("config/connection.php"); 

	if(isset($_GET['cyid']))
	{
		$id = $_GET['cyid'];
		$sql = "DELETE FROM City WHERE City_Id='".$id."' ";
		$result = mysqli_query($conn,$sql);
	}
	header("Location:City.php");
?>