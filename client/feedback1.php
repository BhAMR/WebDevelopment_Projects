<?php  
session_start(); // Start the session
ob_start();
require_once('Config/connection.php') ; 
include 'header.php';
?>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST")
{
    if (isset($_POST["F_Detail"]) && isset($_POST["B_Id"]))
    {
        $F_Detail = $_POST["F_Detail"];
        $B_Id = $_POST["B_Id"];

        if ($F_Detail != '' && $B_Id != '')
        {
            $F_Detail = mysqli_real_escape_string($conn, $F_Detail);
            $B_Id = mysqli_real_escape_string($conn, $B_Id);

            $sql = "INSERT INTO feedback (F_Detail, F_Date, U_Id, B_Id) VALUES ('$F_Detail', CURRENT_DATE, '$id', '$B_Id')";
            $result = mysqli_query($conn, $sql);
            if ($result)
            {
                $_SESSION['feedback_success'] = 'Feedback sent successfully.'; // Set session variable
                header("Location: feedback1.php");
                exit();
            }
        }
    }
}

// Check if the session variable is set and display the alert
if (isset($_SESSION['feedback_success'])) {
    echo "<script>alert('" . $_SESSION['feedback_success'] . "');</script>";
    unset($_SESSION['feedback_success']); // Clear the session variable
}
?>

        <section class="page-header">

            <div class="container">

                <div class="row">

                    <div class="col-sm-12 text-center">

                        <h3>
                            FAQ
                        </h3>

                        <p class="page-breadcrumb">
                            <a href="#">Home</a> / FAQ
                        </p>


                    </div>

                </div> <!-- end .row  -->

            </div> <!-- end .container  -->

        </section> <!-- end .page-header  -->
		
<section class="section-content-block" style="background-color: #ffebee; margin-top: 10vh; border-radius: 10px; padding: 30px;"> <!-- Added border-radius and padding for styling -->

<div class="container">
	<div class="row section-heading-wrapper">

		<div class="col-md-12 col-sm-12 text-center">
			<h2 class="section-heading" 
				style="transition: transform 0.3s ease; display: inline-block;"
				onmouseover="this.style.transform='scale(1.1)'" 
				onmouseout="this.style.transform='scale(1)'">
				<span>Blood</span> Donation Feedback
			</h2>
			
			<p class="section-subheading">
				Your feedback is crucial in improving our services and saving more lives.
			</p>

			<p style="font-size: 16px; color: #555; line-height: 1.6; margin-top: 20px;">
				<strong style="color: #007bff;">&#9654;</strong> Every donation experience matters. We value your feedback to ensure that our blood donation services remain safe, efficient, and impactful. Whether you’re a donor, recipient, or volunteer, your insights help us improve.
			</p>
			
			<p style="font-size: 16px; color: #555; line-height: 1.6; margin-top: 10px;">
				<strong style="color: #007bff;">&#9654;</strong> By sharing your experience, you contribute to the growth of our donor community. Positive or negative, your feedback ensures that we continuously enhance the quality of care provided.
			</p>
			
			<p style="font-size: 16px; color: #555; line-height: 1.6; margin-top: 10px;">
				<strong style="color: #007bff;">&#9654;</strong> Whether it’s the ease of scheduling donations, the professionalism of staff, or the overall experience at the donation site, your comments allow us to make necessary improvements for future drives.
			</p>
			
			<p style="font-size: 16px; color: #555; line-height: 1.6; margin-top: 30px;">
				<strong style="color: #007bff;">&#9654;</strong> We’ve already received countless stories of how our efforts have positively impacted individuals and communities. These testimonials serve as a powerful reminder of the life-saving difference we can make together.
			</p>
			
			<p style="font-size: 16px; color: #555; line-height: 1.6; margin-top: 10px;">
				<strong style="color: #007bff;">&#9654;</strong> Every voice matters, and your feedback is critical to building a trusted network of donors and recipients. Together, we ensure that those in need receive the blood and support they require in a timely manner.
			</p>
			
			<p style="font-size: 16px; color: #555; line-height: 1.6; margin-top: 10px;">
				<strong style="color: #007bff;">&#9654;</strong> Share your experience today and help us continue improving our services for donors and recipients alike.
			</p>
			
		</div> <!-- end .col-sm-12 -->

	</div> <!-- end .row -->

</div> <!-- end .container -->
</section>


        <!-- SECTION TESTIMONIAL   -->
		<section class="section-content-block section-client-testimonial" style="background-color: #f3f4f6; padding: 50px 0; border-radius: 15px; height: auto;">
    <div class="container" style="max-width: 1200px; border-radius: 15px;">

        <h2 class="text-center" style="font-size: 36px; font-weight: bold; color: #333; margin-bottom: 40px;">What Our Donors Say</h2>

        <div class="row justify-content-center">
            <?php 
                $sql  = "SELECT f.*, u.U_Name, u.U_Email_id, a.Area_Name, c.City_Name 
                         FROM feedback f 
                         JOIN user u ON f.U_Id = u.U_Id 
                         JOIN area a ON u.Area_Id = a.Area_Id 
                         JOIN city c ON a.City_Id = c.City_Id";
                $result = mysqli_query($conn, $sql);
                while ($row = mysqli_fetch_assoc($result)) { 
            ?>
            <div class="col-md-6 col-lg-4 mb-4"> <!-- Adjusted column sizes for responsiveness -->
                <div class="card" style="padding: 20px; background-color: #fff; border-radius: 10px; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1); transition: transform 0.3s;">
                    <u><h3 class="people-quote" style="font-size: 20px; font-weight: 1400; color: #333;">Donor Opinion</h3></u>
                    
                    <p class="testimony-text" style="font-size: 16px; color: #555; line-height: 1.6; margin: 15px 0;">
                        <i class="fa fa-quote-left" aria-hidden="true" style="color: #007bff; font-size: 24px;"></i>
                        <?php echo $row['F_Detail']; ?>
                        <i class="fa fa-quote-right" aria-hidden="true" style="color: #007bff; font-size: 24px;"></i>
                    </p>

                    <span style="font-size: 14px; color: #777;"><?php echo $row['Area_Name'] . ", " . $row['City_Name']; ?></span>
                </div>
            </div> <!-- end col-md-6 -->
            <?php } ?>
        </div> <!-- end row -->

    </div> <!-- end .container -->

</section> <!-- end .section-client-testimonial -->

<!-- Add some CSS for hover effect -->
<style>
    .card:hover {
        transform: translateY(-5px); /* Slight lift effect */
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2); /* Enhance shadow on hover */
    }
</style> 


        <div class="row">

                  <!-- <div class="col-lg-6 col-md-6 hidden-sm hidden-xs"> 

                        <figure class="appointment-img">
                            <img src="images/appointment.jpg" alt="appointment image">
                        </figure>
                    </div>   end col-lg-6  -->


                  <!-- <div class="col-lg-6 col-md-6 hidden-sm hidden-xs"> 

                        <figure class="appointment-img">
                            <img src="images/appointment.jpg" alt="appointment image">
                        </figure>
                    </div>   end col-lg-6  -->

					<div class="container" style="display: flex; justify-content: center; align-items: flex-start; gap: 40px;">

<div class="appointment-form-wrapper text-center" style="width: 500px; background-color: #ffebee; padding: 20px; border-radius: 10px;">
	<h3 class="join-heading" style="font-size: 24px; font-weight: 700; color: #333;">
		FEEDBACK
	</h3>
	
	<form class="appoinment-form" method="POST" style="margin-top: 20px;">
		<div class="form-group col-md-6">
			<div class="select-style">
				<select class="form-control" name="B_Id" style="border-radius: 5px;">
					<?php
					$sql = "SELECT * FROM blood_bank";
					$result = mysqli_query($conn, $sql);
					while($row = mysqli_fetch_array($result))
					{
					?>
						<option value="<?php echo $row['B_Id']; ?>"> 
							<?php echo $row['B_Name']; ?>
						</option>
					<?php
					}
					?>
				</select>
			</div>
		</div>

		<div class="form-group">
			<textarea class="form-control" rows="5" name="F_Detail" id="email_message" 
					  placeholder="Detail" data-msg="Please Write Your Message" required
					  style="border-radius: 5px; padding: 10px;"></textarea>
		</div>

		<div class="form-group col-md-12 col-sm-12 col-xs-12">
			<button id="btn_submit" class="btn-submit" type="submit" 
					style="background-color: #007bff; color: #fff; padding: 10px 20px; border-radius: 5px; border: none; 
					transition: background-color 0.3s; cursor: pointer;" 
					onmouseover="this.style.backgroundColor='#0056b3'" 
					onmouseout="this.style.backgroundColor='#007bff'">
				Submit
			</button>
		</div>
	</form>
</div> <!-- end .appointment-form-wrapper -->

<div class="appointment-form-wrapper text-center" style="width: 500px; background-color: #ffebee; padding: 20px; border-radius: 10px;">
	<h3 class="join-heading" style="font-size: 24px; font-weight: 700; color: #333;">
		FEEDBACK RECORD
	</h3>
	
	<table class="table table-hover table-striped" border="2" style="width: 100%; margin-top: 20px; background-color: #fff; border-radius: 10px; overflow: hidden; border-collapse: collapse;">
		<thead>
			<tr>
				<td><b>UserName</b></td>
				<td><b>Blood Bank</b></td>
				<td><b>Feedback Date</b></td>    
				<td><b>Feedback</b></td>
			</tr>
		</thead>
		<tbody>
			<?php
			if(isset($_GET['id']))
			{
				$id = $_GET['id'];
				$sql="SELECT u.U_Name, b.B_Name, f.F_Detail, f.F_Date  
					  FROM feedback f, user u, blood_bank b 
					  WHERE f.U_Id=u.U_Id AND b.B_Id = f.B_Id AND f.B_Id=$id";
			}
			else
			{
				$sql="SELECT u.U_Name, b.B_Name, f.F_Detail, f.F_Date  
					  FROM feedback f, user u, blood_bank b 
					  WHERE f.U_Id=u.U_Id AND b.B_Id = f.B_Id";
			}
			$result= mysqli_query($conn, $sql);
			while($row = mysqli_fetch_array($result))
			{
				echo "<tr>";
				echo "<td>" . $row['U_Name'] . "</td>";
				echo "<td>" . $row['B_Name'] . "</td>";
				echo "<td>" . $row['F_Date'] . "</td>";
				echo "<td>" . $row['F_Detail'] . "</td>";
				echo "</tr>";
			}
			?>
		</tbody>
	</table>
</div> <!-- end .appointment-form-wrapper -->
</div> <!-- end .container -->


<?php include "footer.php" ?>