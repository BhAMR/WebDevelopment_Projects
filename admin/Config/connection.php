<?php
	//define("DB_HOST","localhost");
	//define("DB_USERNAME","root");
	//define("DB_PASSWORD","");
	//define("DB_NAME","blood_bank");

	$conn=mysqli_connect("localhost","root","","bloodbank");

	if(!$conn)
	{
		die("connection could not established");
	}
	/*else
	{
		echo"connection successful";
	} */
?>