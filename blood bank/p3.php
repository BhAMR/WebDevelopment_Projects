<?php 

require_once("config/connection.php"); 

	if(isset($_GET['eid']))
	{
		$id = $_GET['eid'];
		$sql="update emergency set E_Status=1 where E_Id= '".$id."'";
		$result=mysqli_query($conn,$sql);
		
	}
	header("Location:emergency.php");
?>