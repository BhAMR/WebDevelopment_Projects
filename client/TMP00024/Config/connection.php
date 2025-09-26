<?php
	define("DB_HOST","localhost");
	define("DB_USERNAME","root");
	define("DB_PASSWORD","");
	define("DB_NAME","blood bank");

	$conn=mysqli_connect(DB_HOST,DB_USERNAME,DB_PASSWORD,DB_NAME);

	if(!$conn)
	{
		die("connection could not established");
	}
	else
	{
		echo"connection successful";
	}
?>