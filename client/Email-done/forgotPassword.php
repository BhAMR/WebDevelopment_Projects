<?php
require_once("connection.php");
require_once("lib/function.php");
include('PHPMailer/PHPMailerAutoload.php');

if ($_SERVER["REQUEST_METHOD"]=="POST") {
	
			$arr = array();
	
				$to = "riddhi0506@gmail.com";
				
				$message = "<h3>Rutva needs 5 bottles of O+ blood urgently.<br/> Contact No is : 9428173054 <br/> Pl help as soon as possible </h3>";
				$subject = "Emergency Blood Request";		
				$mailSent = send_mail($to, $message, $subject);
				if ($mailSent) {
					echo "sucess";
				} else {
					
				}
				$array = array('status' => '200' , 'details' => $arr);

		 
}

?>


<html>
 <body>
  <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="POST" >
    <input type = "text" name="username" id="uname" />
	<input type="submit" name="submit" />
  </form>
 </body>
</html>