<?php
	session_start();
?>
<html>
<a href="logout.php">LOGOUT</a>
<nav>
<?php
	if(isset($_SESSION['Username']))
	{
		$val = $_SESSION['Username'];
		echo $val;
		echo "<a href='p1.html'>first</a>";
	}
?>
		<br/>
		<a href="p2.html">second</a>
		<a href="p3.html">third</a>
		<a href="p4.html">forth</a>
		
</nav>
</html>