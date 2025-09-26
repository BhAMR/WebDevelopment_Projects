<?php include "header.php" ?>
 <?php require_once('config/connection.php') ; ?>   

        <div class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="header">
                                <h4 class="title"><u> Blood Bank :- </u></h4>
								
                            </div>
                            <div class="content table-responsive table-full-width">
							
								<?php
											echo "<td> <a href='Reports\index.php'>Generate report</a></td>";
											echo "<br/>";
											echo "<br/>";
											echo "<td> <a href=\"insertbbd.php\">ADD RECORD</a> </td>";
											echo "<br/><br/>";
								?>
											
                                <table class="table table-hover table-striped" border="2" height="200" width="200">
                                    <thead>
										<tr>
										
											<td><b>Blood bank Id</b></td>
											<td><b>Blood bank Name</b></td>
											<td><b>Blood bank Contact No.</b></td>
											<td><b>Blood bank EmailId </b></td>
											<td><b>Blood bank Address</b></td>
											<td><b>Area Name</b></td>
											<td><b>User Name</b></td>
											<td><b>Action</b></td>
										</tr>
									</thead>
									<tbody>
									<?php
											
								$sql="select bb.*,a.Area_Name,u.U_Name from blood_bank bb join area a join user u  where bb.Area_Id = a.Area_Id and bb.U_Id = u.U_Id ";
											
											$result= mysqli_query($conn,$sql);
			
											while($row = mysqli_fetch_array($result))
											{
													echo "<tr>";
													echo "<td>" . $row['B_Id'] . "</td>";
													echo "<td>" . $row['B_Name'] . "</td>";
													echo "<td>" . $row['B_Contact'] . "</td>";
													echo "<td>" . $row['B_Email_Id'] . "</td>";
													echo "<td>" . $row['B_Address'] . "</td>";
													echo "<td>" . $row['Area_Name'] . "</td>";
													echo "<td>" . $row['U_Name'] . "</td>";
													echo "<td><a href=\"deletebbd.php?Bid=$row[B_Id]\">  <img src='trash.png'> </a> <a href=\"updatebbd.php?Bid=$row[B_Id]\"> <img height='38px' width='38px' src='edit-icon.png'> </a> </td>";					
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