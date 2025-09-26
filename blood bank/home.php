<?php
include('header.php');
?>
<html>
<head>
	<title>Blood Bank</title>
</head>
<body style="font-family: Arial, sans-serif; margin: 0; padding: 0; background-color: #f8f9fa; color: #212529;">

	<?php
		require_once("config/connection.php");

		$sql = "SELECT * FROM blood_bank WHERE U_Id = '".$id."'";
		$result = mysqli_query($conn, $sql);
		$row = mysqli_fetch_array($result);
	?>
	
	<h1 style="text-align: center; color: #F6358A; font-family: 'Colonna MT', serif; font-size: 2.5em; margin-top: 20px; margin-bottom: 30px;">
		<u><?php echo $row['B_Name']; ?></u>
	</h1>
	
	<table align="center" style="background-color: white; width: 90%; max-width: 1000px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); overflow: hidden;">
		<tr>
			<td style="padding: 20px; text-align: center; vertical-align: top;">
				<img src="is.jpg" alt="Blood Bank" style="width: 300px; height: 300px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);">
			</td>
			<td style="padding: 20px; text-align: justify; vertical-align: top; font-size: 1rem; line-height: 1.6; color: #495057;">
				<p>
					<b>Our blood bank</b> is the country's largest and most modern facility with state-of-the-art technologies. We provide a range of online services for donors. As a centralized system, users can easily search for details of other blood banks. We also organize blood donation camps at various locations and provide mobile van services to make donating blood accessible.
				</p>
				<p>
					India faces a shortage of 1 lakh units of blood annually. Many accident victims, innocent children suffering from thalassemia, pregnant women, cancer patients, and others in life-threatening situations lose their lives due to this shortage. Our blood bank aims to bridge this gap by organizing voluntary blood donation drives at educational institutes, corporate offices, and public gatherings. Together, we can save lives.
				</p>
			</td>
		</tr>
	</table>
	<!--
	<div style="text-align: center; margin: 30px auto;">
		<a href="donate.php" style="display: inline-block; background-color: #F6358A; color: white; padding: 10px 20px; font-size: 1.2em; border-radius: 5px; text-decoration: none; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); transition: background-color 0.3s;">
			Donate Now
		</a>
	</div> -->
 
</body>
</html>

<?php
include('footer.php');
?>
