<?php include "header.php" ?>
 <?php require_once('config/connection.php') ; ?>   

        <div class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="header">
                                <h4 class="title"><u>Blood Group :- </u></h4>
								
                            </div>
                            <div class="content table-responsive table-full-width">
							
								<?php
											echo "<br/>";
											echo "<br/>";
											echo "<td> <a href=\"insertgrop.php\">ADD RECORD</a> </td>";
											echo "<br/><br/>";
								?>
											
                                <table class="table table-hover table-striped" border="2" height="200" width="200">
                                    <thead>
										<tr>
										
											<td><b>Blood Group Id</b></td>
											<td><b>Blood Group Name</b></td>
											<td><b>action</b></td>
											
										</tr>
									</thead>
									<tbody>
									<?php
											
											$sql="select * from blood_group";
			
											$result= mysqli_query($conn,$sql);
											
											while($row = mysqli_fetch_array($result))
											{
													echo "<tr>";
													echo "<td>" . $row['Group_Id'] . "</td>";
													echo "<td>" . $row['Group_Name'] . "</td>";
													echo "<td><a href=\"deletegrop.php?grid=$row[Group_Id]\"> <img src='trash.png'>  </a> <a href=\"updategrop.php?grid=$row[Group_Id]\"> <img height='38px' width='38px' src='edit-icon.png'> </a> </td>";

													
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