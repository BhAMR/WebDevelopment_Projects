<?php include "header.php" ?>
 <?php require_once('config/connection.php') ; ?>   

        <div class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="header">
                                <h4 class="title"><u> Blood donate:- </u></h4>
								
                            </div>
                            <div class="content table-responsive table-full-width">
							
								
											
                                <table class="table table-hover table-striped" border="2" height="200" width="200">
                                    <thead>
										<tr>
										
											<td><b>Request Id</b></td>
											<td><b>Request Description</b></td>
											<td><b>Request Status</b></td>
											<td><b>User Name</b></td>
											<td><b>Bloodbank Name</b></td>
											<td><b>Group Name</b></td>
											<td><b>Action</b></td>
										</tr>
									</thead>
									<tbody>
									<?php
											
											$sql="select br.*,u.U_Name,bd.B_Name,g.Group_Name from blood_request br join user u join blood_bank bd join blood_group g  where br.U_Id = u.U_Id and br.B_Id = bd.b_Id and br.Group_Id=g.Group_Id and br.R_Type=2 ";
											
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
												echo "<td>" . $row['U_Name'] . "</td>";
												echo "<td>" . $row['B_Name'] . "</td>";
												echo "<td>" . $row['Group_Name'] . "</td>";
												echo "<td><a href=\"deletereq.php?Rid=$row[R_Id]\"> <img src='trash.png'> </a>&nbsp;&nbsp;<a href=\"updatereq.php?Rid=$row[R_Id]\"> <img height='38px' width='38px' src='edit-icon.png'></a> </td>";
									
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