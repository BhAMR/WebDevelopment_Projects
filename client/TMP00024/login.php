<?php
	require_once("config/connection.php");
	
	if($_SERVER["REQUEST_METHOD"]=="POST")
	{
		echo "POST";
		if(isset($_POST["t1"])&& isset($_POST["pswd"]))
		{
			$Username=$_POST["t1"];
			$Password=$_POST["pswd"];
			
			if($Username != '' && $Password != '' )
			{
				$query="SELECT * FROM user WHERE U_Email_id = '".$Username."' AND password='".$Password."'";
				$result=mysqli_query($conn,$query);
				
				if(mysqli_num_rows($result)==1)
				{
					$row = mysqli_fetch_assoc($result);
					session_start();
					$_SESSION['Username'] = $Username;
					
					header("Location:main.php");
					//echo "login successful";
				}
				else
				{
					echo "error in login";
				}
			}
			else
			{
				echo "user not set";
			}
		}
		else
		{
			echo "empty value";
		}
	}
	
?>

<html>
<head>
	<title>HTML Form</title>
</head>
<body>
<form action="" method="POST">

<table>
	<tr>
		<td>User-name</td>
		<td><input type="text" name="t1" placeholder "User-name" required/></td>
	</tr>
	<tr>
		<td>Password</td>
		<td><input type="password" name="pswd" placeholder "Password" required/></td>
	</tr>
	<tr>
		<td><input type="submit" value="SUBMIT"/></td>
	</tr>
</table>
</form>
</body>
</html>

	
	
	