<?php include "header.php" ?>
 <?php require_once('config/connection.php') ; ?>  
<html>
	<head>
		<style>
			
		</style>
	</head>
	<body>
<div class="content">
    <div class="container-fluid">
        <div class="row">
          <!--  <div class="col-md-12"> -->
                    <div class="header" style="justify-content:center; text-align:center;">
                        <h1 class="title" style="font-family: 'cursive'">DASHBOARD</h1>
                    </div>
                    <div class="content table-responsive table-full-width">
                        <section class="dashboard">
                            <div class="box-container" style="display: flex; flex-wrap: wrap; gap: 20px; magin-left:5vh;">

                                <div class="box" style="border: 1px solid black; border-radius: 5px; padding: 20px; width: 200px; text-align: center; margin-left:10vh; margin-top:5vh; background-color:#fff;">
                                    <?php 
                                        $select_blood_requests = mysqli_query($conn, "SELECT * FROM `blood_request`") or die('query failed');
                                        $total_blood_requests = mysqli_num_rows($select_blood_requests);
                                    ?>
                                    <h3 style="font-family:'cursive'"><?php echo $total_blood_requests; ?></h3>
                                    	<p style="border:1px solid black; border-radius:5px; text-align:center; margin-top:6vh;color:blue;">Blood Request</p>
									
								</div>

                                <div class="box" style="border: 1px solid black; border-radius: 5px; padding: 20px; width: 200px; text-align: center; margin-left:1px; margin-top:5vh; background-color:#fff;">
                                    <?php 
                                        $select_emergency_requests = mysqli_query($conn, "SELECT * FROM `emergency`") or die('query failed');
                                        $total_emergency_requests = mysqli_num_rows($select_emergency_requests);
                                    ?>
                                    <h3><?php echo $total_emergency_requests; ?></h3>
                                    <p style="border:1px solid black; border-radius:5px; text-align:center; margin-top:6vh;color:blue">Emergency Request</p>
                                </div>

                                <div class="box" style="border: 1px solid black; border-radius: 5px; padding: 20px; width: 200px; text-align: center; margin-left:1px; margin-top:5vh; background-color:#fff;">
                                    <?php 
                                        $select_appointments = mysqli_query($conn, "SELECT * FROM `appointments`") or die('query failed');
                                        $total_appointments = mysqli_num_rows($select_appointments);
                                    ?>
                                    <h3><?php echo $total_appointments; ?></h3>
                                    <p style="border:1px solid black; border-radius:5px; text-align:center; margin-top:6vh;color:blue">Appointments</p>
                                </div>

								<div class="box" style="border: 1px solid black; border-radius: 5px; padding: 20px; width: 200px; text-align: center; margin-left:1px; margin-top:5vh; background-color:#fff;">
                                    <?php 
                                        $select_branch = mysqli_query($conn, "SELECT * FROM `blood_bank`") or die('query failed');
                                        $total_branch = mysqli_num_rows($select_branch);
                                    ?>
                                    <h3><?php echo $total_branch; ?></h3>
                                    <p style="border:1px solid black; border-radius:5px; text-align:center; margin-top:6vh;color:blue">Total Branch</p>
                                </div>


                                <div class="box" style="border: 1px solid black; border-radius: 5px; padding: 20px; width: 200px; text-align: center; margin-left:10vh; margin-top:1px; background-color:#fff;">
                                    <?php 
                                        $select_users = mysqli_query($conn, "SELECT * FROM `user` where Role_Id = 1") or die('query failed');
                                        $total_users = mysqli_num_rows($select_users);
                                    ?>
                                    <h3><?php echo $total_users; ?></h3>
                                    <p style="border:1px solid black; border-radius:5px; text-align:center; margin-top:6vh;color:blue">normal Users</p>
                                </div>

								
                                <div class="box" style="border: 1px solid black; border-radius: 5px; padding: 20px; width: 200px; text-align: center; margin-left:1px; margin-top:1px; background-color:#fff;">
                                    <?php 
                                        $select_users = mysqli_query($conn, "SELECT * FROM `user` where Role_Id = 2") or die('query failed');
                                        $total_users = mysqli_num_rows($select_users);
                                    ?>
                                    <h3><?php echo $total_users; ?></h3>
                                    <p style="border:1px solid black; border-radius:5px; text-align:center; margin-top:6vh;color:blue">admin Users</p>
                                </div>

								<div class="box" style="border: 1px solid black; border-radius: 5px; padding: 20px; width: 200px; text-align: center; margin-left:1px; margin-top:1px; background-color:#fff;">
                                    <?php 
                                        $select_users = mysqli_query($conn, "SELECT * FROM `user` where Role_Id = 3") or die('query failed');
                                        $total_users = mysqli_num_rows($select_users);
                                    ?>
                                    <h3><?php echo $total_users; ?></h3>
                                    <p style="border:1px solid black; border-radius:5px; text-align:center; margin-top:6vh;color:blue">blood_bank Users</p>
                                </div>

								<div class="box" style="border: 1px solid black; border-radius: 5px; padding: 20px; width: 200px; text-align: center; margin-left:1px; margin-top:1px; background-color:#fff;">
                                    <?php 
                                        $select_feedback = mysqli_query($conn, "SELECT * FROM `feedback`") or die('query failed');
                                        $total_feedback = mysqli_num_rows($select_feedback);
                                    ?>
                                    <h3><?php echo $total_feedback; ?></h3>
                                    <p style="border:1px solid black; border-radius:5px; text-align:center; margin-top:6vh;color:blue">new Message</p>
                                </div>


                            </div>
                        </section>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!--

        <div class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="header">
                                <h4 class="title"><u> Information:- </u></h4>
								
                            </div>
                            <div class="content table-responsive table-full-width">
							
							
								<div class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="header">
                                <h4 class="title">Welcome to Home Page</h4>

                            </div>
                            <div class="content table-responsive table-full-width">
                                <table class="table table-hover table-striped">
                                    <thead>
                                        <th>ID</th>
                                    	<th>Name</th>
                                    	<th>Description</th>
                                     </thead>
                                    <tbody>
                                        <tr>
											<td >1</td>
											<td>User</td>
											<td>This table stores user data.</td>
                                        </tr>
                                       <tr>
											<td>2</td>
											<td>Area</td>
											<td>This table stores area wise data.</td>
										</tr>
										<tr>
											<td>3</td>
											<td>City</td>
											<td>This table stores city wise data.</td>
										</tr>
										<tr>
											<td>4</td>
											<td>Blood Group</td>
											<td>This table stores donors blood group data.</td>
										</tr>
										<tr>
											<td>5</td>
											<td>Blood Bank</td>
											<td>This table stores blood bank data.</td>
										</tr>
										<tr>
											<td>6</td>
											<td>Blood Request</td>
											<td>This table stores donors blood request data.</td>
										</tr>
										<tr>
											<td>7</td>
											<td>Van Details</td>
											<td>This table stores van details data.</td>
										</tr>
										<tr>
											<td>8</td>
											<td>Camp Details</td>
											<td>This table stores camp details data.</td>
										</tr>
										<tr>
											<td>9</td>
											<td>Emergency</td>
											<td>This table stores emergency data.</td>
										</tr>
										<tr>
											<td>10</td>
											<td>Feedback</td>
											<td>This table stores feedback details data.</td>
										</tr>
                                        	
                                    </tbody>
                                </table>

                            </div>
                        </div>
                    </div>

					</tfoot>
                            

                            </div>
                        </div>
                    </div>
					</div>
            </div>
        </div>
-->
</body>
</html>
<?php include "footer.php" ?>
</div>