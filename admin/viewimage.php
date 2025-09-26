<?php
	require_once("config/connection.php");
	
	$sqlimage="SELECT G_Name,G_Uploadate FROM gallery";
	$imageresult1=mysqli_query($conn,$sqlimage);
?>
<div class="row">
<div class="alert alert-info">To Add Image<a href="image.php">

<?php
	while($rows=mysqli_fetch_assoc($imageresult1))
	{
		$image=$rows['G_Name'];
		echo "<img src='../images/$image' height='200' width='200' hspace='10' vspace='5' border='2'>";
	}
?>
</div>
<?php
	include('footer.php');

