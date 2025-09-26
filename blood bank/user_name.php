<?php include "header.php" ?>
 <?php require_once('config/connection.php') ; ?>   

        <div class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="header">
                                <h4 class="title"><u> User :- </u></h4>
								
                            </div>
                            <div class="content table-responsive table-full-width">
							
								<?php
											echo "<br/>";
											echo "<br/>";
											echo "<td> <a href=\"insertuser.php\">ADD RECORD</a> </td>";
											echo "<br/><br/>";
								?>
											
                                <table class="table table-hover table-striped" border="2" height="200" width="200">
                                    <thead>
										<tr>
										
											<td><b>User Id</b></td>
											<td><b>User Name</b></td>
											<td><b>User Contactno</b></td>
											<td><b>User Email_id</b></td>
											<td><b>User Address</b></td>
											<td><b>User Age</b></td>
											<td><b>Area Name</b></td>
											<td><b>Group Name</b></td>
											<td><b>Role Name</b></td>
											<td><b>Action</b></td>
											
										</tr>
									</thead>
									<tbody>
									<?php
											
																							
													$sql="select u.*,a.Area_Name,g.Group_Name ,r.Role_Name from user u join area a join blood_group g join role r where u.Area_Id = a.Area_Id and u.Group_Id = g.Group_Id and u.Role_Id = r.Role_Id";
											
													$result= mysqli_query($conn,$sql);
													
													while($row = mysqli_fetch_array($result))
													{
															echo "<tr>";
															echo "<td>" . $row['U_Id'] . "</td>";
															echo "<td>" . $row['U_Name'] . "</td>";
															echo "<td>" . $row['U_Contactno'] . "</td>";
															echo "<td>" . $row['U_Email_id'] . "</td>";
															echo "<td>" . $row['U_Address'] . "</td>";
															echo "<td>" . $row['U_Age'] . "</td>";
															echo "<td>" . $row['Area_Name'] . "</td>";
															echo "<td>" . $row['Group_Name'] . "</td>";
															echo "<td>" . $row['Role_Name'] . "</td>";
															echo "<td><a href=\"deleteuser.php?uid=$row[U_Id]\"> <img src='trash.png'> </a> <a href=\"updateuser.php?uid=$row[U_Id]\"> <img height='38px' width='38px' src='edit-icon.png'></a> </td>";
															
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