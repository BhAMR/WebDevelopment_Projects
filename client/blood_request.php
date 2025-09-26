<?php 
require_once("config/connection.php");
include "header.php" ;
if ($_SERVER["REQUEST_METHOD"] == "POST")
{
	if (isset($_POST["R_Description"])  && isset($_POST["bottle"]) && isset($_POST["B_Id"]) && isset($_POST["Group_Id"]))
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
			
			$sql= "insert into blood_request (R_Description,bottle,R_Type,U_Id,B_Id,Group_Id) values('".$R_Description."','".$bottle."',1,'".$id."','".$B_Id."','".$Group_Id."')";
			
			
			$result=mysqli_query($conn,$sql);
			if($result)
				{
					header("Location:index.php");
				}
		}
	
	}
}


?>


<div class="logo-sarch-wrap">
  <div class="logo-search-container">
    <div class="logo">
      <h1></h1>
    </div>
    <div class="search">
      <div class="search-input">

      </div>
      
    </div>
  </div>
</div>

<div class="clearing"></div>
 <section class="section-appointment">

            <div class="container wow fadeInUp">

				<table width="1500px">
				<tr>
				<td width="500">
                <div class="row">

                  <!-- <div class="col-lg-6 col-md-6 hidden-sm hidden-xs"> 

                        <figure class="appointment-img">
                            <img src="images/appointment.jpg" alt="appointment image">
                        </figure>
                    </div>   end col-lg-6  -->


                    <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12"> 

                        <div class="appointment-form-wrapper text-center clearfix">
                            <h3 class="join-heading">Blood Request</h3>
                            <form class="appoinment-form" method="POST"> 
                                
								
								<div class="form-group col-md-6">
                                    <div class="select-style">                                    
                                        <select class="form-control" name="B_Id">
                                           <?php
															$sql = "select * from blood_bank";
															$result=mysqli_query($conn,$sql);
															while($row =mysqli_fetch_array($result))
															{
													?>
																<option value="<?php echo $row['B_Id'];?>"> <?php echo $row['B_Name'];?>
																
																
															<?php
															}
															
															?>
															
                                        </select>
                                    </div>
									</div>
									
									<div class="form-group col-md-6">
                                    <div class="select-style">                                    
                                        <select class="form-control" name="Group_Id">
                                           <?php
															$sql = "select * from blood_group";
															$result=mysqli_query($conn,$sql);
															while($row =mysqli_fetch_array($result))
															{
													?>
																<option value="<?php echo $row['Group_Id'];?>"> <?php echo $row['Group_Name'];?>
																
																
															<?php
															}
															
															?>
															
                                        </select>
                                    </div>
									</div>
								
								
								<div class="form-group col-md-6">
								<div class="select-style">
                                   <select name="bottle" class="form-control">
													<option value="1">1</option>
													<option value="2">2</option>
													<option value="3">3</option>
													<option value="4">4</option>
													<option value="5">5</option>
									</select>
								
								</div>			
                                </div>
								
								<div class="form-group">
								
								<textarea class="form-control" rows="5" name="R_Description" id="email_message" placeholder="Description" data-msg="Please Write Your Message"></textarea>
                                </div>
								
                                <div class="form-group col-md-12 col-sm-12 col-xs-12">
                                    <button id="btn_submit" class="btn-submit" type="submit">Submit</button>
                                </div>

                            </form>

                        </div> <!-- end .appointment-form-wrapper  -->

                    </div> <!--  end .col-lg-6 -->

                </div> <!--  end .row  -->

            </div> <!--  end .container -->

        </section>  <!--  end .appointment-section  -->

	</td>
	<td>
		          <div class="row">

                  <!-- <div class="col-lg-6 col-md-6 hidden-sm hidden-xs"> 

                        <figure class="appointment-img">
                            <img src="images/appointment.jpg" alt="appointment image">
                        </figure>
                    </div>   end col-lg-6  -->


                    <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12"> 

                        <div class="appointment-form-wrapper text-center clearfix">
                            <h3 class="join-heading">Blood Request</h3>
                    

											
                                <table class="table table-hover table-striped" border="2" height="200" width="200">
                                    <thead>
										<tr>
										
											<td><b>Request Id</b></td>
											<td><b>Request Description</b></td>
											<td><b>Request Status</b></td>
											
											<td><b>Bloodbank Name</b></td>
											<td><b>Group Name</b></td>
											
										</tr>
									</thead>
									<tbody>
									<?php
											
											$sql="select br.*,u.U_Name,bd.B_Name,g.Group_Name from blood_request br join user u join blood_bank bd join blood_group g  where br.U_Id = u.U_Id and br.B_Id = bd.b_Id and br.Group_Id=g.Group_Id and br.R_Type=1  ";
											
											$result= mysqli_query($conn,$sql);
			 
											while($row = mysqli_fetch_array($result))
											{
												echo "<tr>";
												echo "<td>" . $row['R_Id'] . "</td>";
												echo "<td>" . $row['R_Description'] . "</td>";
												echo "<td>";  if($row['R_Status'] == 0)
																	echo "Pending";
															else if($row['R_Status'] == 1)
																	echo "Accepted";
															else
																	echo "Rejected";
												
												
												echo "</td>";
												
												echo "<td>" . $row['B_Name'] . "</td>";
												echo "<td>" . $row['Group_Name'] . "</td>";
											
									
												echo "</tr>";
											}
			
												
							?>
							</tbody>
							</table>
			
									</tfoot>
                            
								</div> <!--  end .row  table-->
                            </div>
                      </div>
						</table>
            </div> <!--  end .container -->

        </section>  <!--  end .appointment-section  -->



<?php include "footer.php" ?>
