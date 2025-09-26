<?php 

require_once("config/connection.php"); 

	if(isset($_GET['Arid']))
	{
		$id = $_GET['Arid'];
		$sql = "DELETE FROM role WHERE Role_id='".$id."' ";
		$result = mysqli_query($conn,$sql);
	}
	header("Location:role.php");
?>