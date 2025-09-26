<?php include "header.php" ?>
 <?php require_once('config/connection.php') ; ?>   

        <div class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="header">
                                <h4 class="title"><u> City:- </u></h4>
								
                            </div>
                            <div class="content table-responsive table-full-width">
							
								<?php
											echo "<br/>";
											echo "<br/>";
											echo "<td> <a href=\"insertcity.php\">ADD RECORD</a> </td>";
											echo "<br/><br/>";
								?>
											
                                <table class="table table-hover table-striped" border="2" height="200" width="200">
                                    <thead>
										<tr>
										
											<td><b>City Id</b></td>
											<td><b>City Name</b></td>
											<td><b>action</b></td>
											
										</tr>
									</thead>
									<tbody>
									<?php
											
											$sql="select  * from city";
			
			
											$result= mysqli_query($conn,$sql);
											
											while($row = mysqli_fetch_array($result))
											{
													echo "<tr>";
													echo "<td>" . $row['City_Id'] . "</td>";
													echo "<td>" . $row['City_Name'] . "</td>";
													echo "<td><a href=\"deletecity.php?cyid=$row[City_Id]\">  <img src='trash.png'> </a> <a href=\"updatecity.php?cyid=$row[City_Id]\"> <img height='38px' width='38px' src='edit-icon.png'> </a> </td>";

													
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