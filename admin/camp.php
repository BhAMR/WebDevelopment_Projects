<?php include "header.php" ?>
 <?php require_once('config/connection.php') ; ?>   

        <div class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="header">
                                <h4 class="title"><u> Camp details:- </u></h4>
								
                            </div>
                            <div class="content table-responsive table-full-width">
							
								<?php
											echo "<br/>";
											echo "<br/>";
											//echo "<td> <a href=\"insertcamp.php\">ADD RECORD</a> </td>";
											echo "<br/><br/>";
								?>
											
                                <table class="table table-hover table-striped" border="2" height="200" width="200">
                                    <thead>
										<tr>
										
											<td><b>Camp Id</b></td>
											<td><b>Camp Location</b></td>
											<td><b>Camp Startime</b></td>
											<td><b>Camp Endtime</b></td>
											<td><b>Camp Date</b></td>
											<td><b>Blood bank Name</b></td>
											<td><b>Action</b></td>
											
										</tr>
									</thead>
									<tbody>
									<?php
											
																							
													$sql="select ca.*,bd.B_Name from camp_details ca join blood_bank bd where ca.B_Id = bd.B_Id";
													
													$result= mysqli_query($conn,$sql);
													 
													while($row = mysqli_fetch_array($result))
													{
															echo "<tr>";
															echo "<td>" . $row['Ca_Id'] . "</td>";
															echo "<td>" . $row['Ca_Location'] . "</td>";
															echo "<td>" . $row['Ca_Startime'] . "</td>";
															echo "<td>" . $row['Ca_Endtime'] . "</td>";
															echo "<td>" . $row['Ca_Date'] . "</td>";
															echo "<td>" . $row['B_Name'] . "</td>";
															echo "<td><a href=\"deletecamp.php?cid=$row[Ca_Id]\"> <img src='trash.png'> </a> <a href=\"updatecamp.php?cid=$row[Ca_Id]\"> <img height='38px' width='38px' src='edit-icon.png'> </a> </td>";
															
															echo "</tr>";
													}													
																					
												
							?>
							</tbody>
							</table>
			
									</tfoot>
                            

                            </div>
                        </div>
                    </div>
					</div>
            </div>
        </div>
<?php include "footer.php" ?>
</div>