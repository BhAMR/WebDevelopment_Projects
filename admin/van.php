<?php include "header.php" ?>
 <?php require_once('config/connection.php') ; ?>   

        <div class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="header">
                                <h4 class="title"><u> Van details:- </u></h4>
								
                            </div>
                            <div class="content table-responsive table-full-width">
							
								<?php
											echo "<br/>";
											echo "<br/>";
											//echo "<td> <a href=\"insertvan.php\">ADD RECORD</a> </td>";
											echo "<br/><br/>";
								?>
											
                                <table class="table table-hover table-striped" border="2" height="200" width="200">
                                    <thead>
										<tr>
										
											<td><b>Van Id</b></td>
											<td><b>Van Location</b></td>
											<td><b>Van Startime</b></td>
											<td><b>Van Endtime</b></td>
											<td><b>Van Date</b></td>
											<td><b>Blood bank Name</b></td>
											<td><b>Area Name</b></td>
											<td><b>Action</b></td>
											
										</tr>
									</thead>
									<tbody>
									<?php
											
													
												$sql="select v.*,bd.B_Name,a.Area_Name from van_details v join blood_bank bd  join area a where v.B_Id = bd.B_Id and v.Area_Id=a.Area_Id";
			
													$result= mysqli_query($conn,$sql);
													 
													while($row = mysqli_fetch_array($result))
													{
															echo "<tr>";
															echo "<td>" . $row['V_Id'] . "</td>";
															echo "<td>" . $row['V_Location'] . "</td>";
															echo "<td>" . $row['V_Startime'] . "</td>";
															echo "<td>" . $row['V_Endtime'] . "</td>";
															echo "<td>" . $row['V_Date'] . "</td>";
															echo "<td>" . $row['B_Name'] . "</td>";
															echo "<td>" . $row['Area_Name'] . "</td>";
															echo "<td><a href=\"deletevan.php?vid=$row[V_Id]\"> <img src='trash.png'> </a> <a href=\"updatevan.php?vid=$row[V_Id]\"> <img height='38px' width='38px' src='edit-icon.png'> </a> </td>";
																							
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