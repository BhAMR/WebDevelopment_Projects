<?php 
ob_start();
require_once("config/connection.php");
include "header.php";

if ($_SERVER["REQUEST_METHOD"] == "POST")
{
	if (isset($_POST["R_Description"])
	  && isset($_POST["bottle"]) && 
	isset($_POST["B_Id"]) && 
	isset($_POST["Group_Id"]))
	{ 

		$R_Description =$_POST["R_Description"];
		$bottle =$_POST["bottle"];
		$B_Id =$_POST["B_Id"];
		$Group_Id =$_POST["Group_Id"];
		
		if($R_Description !=''  && $bottle !='' && $B_Id !='' && $Group_Id !='' )
		{
			$R_Description=mysqli_real_escape_string($conn,$R_Description);
			$bottle=mysqli_real_escape_string($conn,$bottle);
			$B_Id=mysqli_real_escape_string($conn,$B_Id);
			$Group_Id=mysqli_real_escape_string($conn,$Group_Id);
			
			$sql= "insert into blood_request (R_Description,R_Status,bottle,R_Type,R_Date,U_Id,B_Id,Group_Id) values('".$R_Description."','0','".$bottle."',1,CURRENT_DATE,'".$id."','".$B_Id."','".$Group_Id."')";
			
			$result=mysqli_query($conn,$sql);
			if($result)
				{
					//header("Location:index.php");
					//echo "<script>alert('requested successfully..')</script>";
					header("Location: blood_request1.php?success=1"); // Prevent form resubmission
                	exit();
				}
		}
	}
}
// If the form was successfully submitted, display an alert message
if (isset($_GET['success']) && $_GET['success'] == 1) {
    echo "<script>
        alert('Emergency request submitted successfully!');
		
        // Redirect to the same page without the success parameter
        window.location.href = 'blood_request1.php';
    </script>";
}

// Check if the user is logged in, otherwise redirect to login
if (!isset($_SESSION['username']) && !isset($_SESSION['user_id'])) {
    header("location: loginClient.php");    
}

// Handle fetching the user ID if available
if (isset($_GET['id'])) {
    $id = $_GET['id'];
}     

?>


<div class="logo-sarch-wrap">
    <div class="logo-search-container">
        <div class="logo">
            <h1></h1>
        </div>
        <div class="search">
            <div class="search-input"></div>
        </div>
    </div>
</div>

<section class="section-content-block" style="background-color: #ffebee;"> <!-- Change this color as needed -->

<div class="container">
	<div class="row section-heading-wrapper">

		<div class="col-md-12 col-sm-12 text-center">
			<h2 class="section-heading" 
				style="transition: transform 0.3s ease; display: inline-block;"
				onmouseover="this.style.transform='scale(1.1)'" 
				onmouseout="this.style.transform='scale(1)'">
				<span>Urgent</span> Blood Request
			</h2>
			
			<p class="section-subheading">
				Donate blood, save lives — your contribution can make a difference.
			</p>

			<p style="font-size: 16px; color: #555; line-height: 1.6; margin-top: 20px;">
				<strong style="color: #007bff;">&#9654;</strong> Blood is a precious resource in life-saving medical procedures. Our platform connects blood donors with those in urgent need of transfusions, ensuring that patients receive the care they need in time.
			</p>
			
			<p style="font-size: 16px; color: #555; line-height: 1.6; margin-top: 10px;">
				<strong style="color: #007bff;">&#9654;</strong> By registering as a blood donor, you join a community dedicated to providing vital support during medical emergencies. Every donation can save up to three lives.
			</p>
			
			<p style="font-size: 16px; color: #555; line-height: 1.6; margin-top: 10px;">
				<strong style="color: #007bff;">&#9654;</strong> We work closely with blood banks and hospitals to manage requests efficiently. Our goal is to minimize the wait time for patients and ensure that compatible blood types are available whenever needed.
			</p>
			
			<p style="font-size: 16px; color: #555; line-height: 1.6; margin-top: 30px;">
				<strong style="color: #007bff;">&#9654;</strong> Explore stories from those who have received life-saving transfusions through your generosity. Each story is a testament to the power of community-driven support in moments of critical need.
			</p>
			
			<p style="font-size: 16px; color: #555; line-height: 1.6; margin-top: 10px;">
				<strong style="color: #007bff;">&#9654;</strong> Blood donation is quick and safe. Our team ensures that every donation is handled with care, following the highest safety standards. Become a donor and help us strengthen our network of lifesavers.
			</p>
			
			<p style="font-size: 16px; color: #555; line-height: 1.6; margin-top: 10px;">
				<strong style="color: #007bff;">&#9654;</strong> Discover how you can make an immediate impact by donating blood, organizing drives, or simply raising awareness. Together, we can ensure that no one goes without the blood they need.
			</p>
			
		</div> <!-- end .col-sm-12 -->

	</div> <!-- end .row -->

</div> <!-- end .container -->
</section>



<!-- Main Section with Bold Background -->
<div style="background-color:aqua; padding: 50px 0;"> <!-- Add bolder background to the entire section -->

  <div class="container wow fadeInUp">

	<table width="2000px">
		<tr>
		<td width="300">
			<div class="row">
				<div class="appointment-form-wrapper text-center clearfix" style="background-color:#f8f9fa; border-radius: 10px; padding: 20px;">
					<h3 class="join-heading">Blood Request</h3>
					<form class="appoinment-form" method="POST"> 
						
						<div class="form-group col-md-6">
							<textarea class="form-control" rows="5" name="R_Description" id="email_message" placeholder="Description" data-msg="Please Write Your Message" style="border-radius: 5px;"></textarea>
						</div>
						<div class="form-group col-md-6">
							<input type="number" class="form-control" id="email_message" name="bottle" placeholder="No Of Bottles" style="border-radius: 5px;">			
						</div><br><br>
						<div class="form-group col-md-6">
							<div class="select-style">                                    
								<select class="form-control" name="B_Id" style="border-radius: 5px;">
									<?php
										$sql = "select * from blood_bank";
										$result=mysqli_query($conn,$sql);
										while($row =mysqli_fetch_array($result))
										{
									?>
										<option value="<?php echo $row['B_Id'];?>"> <?php echo $row['B_Name'];?></option>
									<?php
										}
									?>
								</select>
							</div>
						</div>
						
						<div class="form-group col-md-6">
							<div class="select-style">                                    
								<select class="form-control" name="Group_Id" style="border-radius: 5px;">
									<?php
										$sql = "select * from blood_group";
										$result=mysqli_query($conn,$sql);
										while($row =mysqli_fetch_array($result))
										{
									?>
										<option value="<?php echo $row['Group_Id'];?>"> <?php echo $row['Group_Name'];?></option>
									<?php
										}
									?>
								</select>
							</div>
						</div>
						
						<div class="form-group col-md-12 col-sm-12 col-xs-12">
							<button id="btn_submit" class="btn-submit" type="submit" style="padding: 10px 20px; border-radius: 5px; background-color: #28a745; color: #fff; border: none; cursor: pointer;"
								onmouseover="this.style.backgroundColor='#218838';" onmouseout="this.style.backgroundColor='#28a745';">
								Submit
							</button>
						</div>

					</form>
				</div> <!-- end .appointment-form-wrapper  -->
			</div> <!--  end .row  -->
		</td>
		<td width="1000">
			<div class="row">
				<div class="col-lg-6 col-md-6 col-sm-12 col-xs-12" style="padding:50px;padding-top: 0px;"> 

					<div class="appointment-form-wrapper text-center clearfix" style="background-color: #f1f1f1; border-radius: 10px; padding: 20px;">
						<h3 class="join-heading">Blood Request Record</h3>

						<table class="table table-hover table-striped" border="2" height="200" width="200">
							<thead>
								<tr>
									<td><b>Request Description</b></td>
									<td><b>Request Status</b></td>
									<td><b>Bloodbank Name</b></td>
									<td><b>Group Name</b></td>
								</tr>
							</thead>
							<tbody>
								<?php
									$sql="select br.*,u.U_Name,bd.B_Name,g.Group_Name from blood_request br join user u join blood_bank bd join blood_group g  where br.U_Id = u.U_Id and br.B_Id = bd.b_Id and br.Group_Id=g.Group_Id and br.R_Type=1 and br.U_Id='".$id."' ";
									
									$result= mysqli_query($conn,$sql);
	 
									while($row = mysqli_fetch_array($result))
									{
										echo "<tr>";
										echo "<td>" . $row['R_Description'] . "</td>";
										echo "<td>";  
											if($row['R_Status'] == 0) echo "Pending";
											else if($row['R_Status'] == 1) echo "Accepted";
											else echo "Rejected";
										echo "</td>";
										echo "<td>" . $row['B_Name'] . "</td>";
										echo "<td>" . $row['Group_Name'] . "</td>";
										echo "</tr>";
									}
								?>
							</tbody>
						</table>
					</div> <!--  end .row  table-->
				</div>
			</div>
		</td>
	</tr>
	</table>
</div> <!--  end .container -->

</div> <!-- End Main Section -->

<?php include "footer.php"; ?>