<?php 

require_once("config/connection.php"); 

	if(isset($_GET['uid']))
	{
		$id = $_GET['uid'];
		$sql = "DELETE FROM user WHERE u_id='".$id."' ";
		$result = mysqli_query($conn,$sql);
	}
	header("Location:blood_bank_user.php");
?>