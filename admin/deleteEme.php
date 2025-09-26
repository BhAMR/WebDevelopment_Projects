<?php 

require_once("config/connection.php"); 

	if(isset($_GET['Eid']))
	{
		$id = $_GET['Eid'];
		$sql = "DELETE FROM emergency WHERE E_Id='".$id."' ";
		$result = mysqli_query($conn,$sql);
	}
	header("Location:emergency.php");
?>