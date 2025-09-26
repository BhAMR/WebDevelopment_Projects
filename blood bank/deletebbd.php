<?php 

require_once("config/connection.php"); 

	if(isset($_GET['Bid']))
	{
		$id = $_GET['Bid'];
		 $sql = "DELETE FROM blood_bank WHERE B_Id='".$id."' ";
		
		$result = mysqli_query($conn,$sql);
	}
	header("Location:bloodbank.php");
?>