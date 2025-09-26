


<?php include('header.php'); 
       
   if(isset($_GET['id']))
{
$id = $_GET['id'];
} 
if(!isset($_SESSION['username']) && !isset($_SESSION['user_id']) )
{
	header("location:login.php");	
} 
?>     
     
        <!--  SECTION CAMPAIGNS   -->

        <section class="section-content-block" >

            <div class="container">

                <div class="row section-heading-wrapper">

                    <div class="col-md-12 col-sm-12 text-center">
                        <h2 class="section-heading">Upcoming Camp</h2>
                        <!--<p class="section-subheading">Many blood bank have joins with us and they are getting number of blood donor and receiver through our help</p>
                    </div> <!-- end .col-sm-12  -->                       

                </div> <!-- end .row  -->


                <div class="row">

                   
                     
						
						<?php 

						 require_once('Config/connection.php') ;   

						  $que="SELECT * FROM camp_details  where B_Id='".$id."' and Ca_Date > CURRENT_DATE" ;
						
						 $res=mysqli_query($conn,$que);
						 
						while($row=mysqli_fetch_assoc($res))
						{
							//echo "";
							?>
								
								 <div class='col-lg-6 col-md-6 col-sm-12 col-xs-12'>
                        <div class='event-latest'>

						
						
							<div class='row'> 

								
					           <div class='col-lg-5 col-md-5 hidden-sm hidden-xs'>
                                    <div class='event-latest-thumbnail'>
                                        <a href='#'>
                                            <img src='images/bloodbank.png' alt=''>
                                        </a>
                                    </div>
                                </div> <!--  col-sm-5  -->

                                <div class='col-lg-7 col-md-7 col-sm-12 col-xs-12'>
                                    <div class='event-details'>
                                        <a class='latest-date' href='#'><?php echo $row['Ca_Location'];?></a>
                                        <h4 class='event-latest-title'>
                                            <a href='#'><?php echo $row['Ca_Date']?></a>
                                        </h4>
                                        <p>Start time:- <?php echo $row['Ca_Startime']?></p>
										<p>End time:- <?php echo $row['Ca_Endtime']?></p>
                                       
                                    </div>
                                </div> <!--  col-sm-7  -->

                            </div>

                        </div>
                    </div> <!--  col-sm-6  -->

                 <!--  end .row  -->
<?php
						
						}
						
				?>
      </div>
            </div> <!--  end .container  --> 

        </section>   
    
     <?php include('footer.php');?>

        <!-- Back To Top Button  -->

        <a id="backTop">Back To Top</a>

        <script src="js/jquery.min.js"></script>
        <script src="js/bootstrap.min.js"></script>
        <script src="js/wow.min.js"></script>
        <script src="js/jquery.backTop.min.js"></script>
        <script src="js/waypoints.min.js"></script>
        <script src="js/waypoints-sticky.min.js"></script>
        <script src="js/owl.carousel.min.js"></script>
        <script src="js/jquery.stellar.min.js"></script>
        <script src="js/jquery.counterup.min.js"></script>
        <script src="js/venobox.min.js"></script>
        <script src="js/custom-scripts.js"></script>
    </body>


<!-- Mirrored from templates.bwlthemes.com/blood_donation/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Sun, 18 Feb 2018 06:09:05 GMT -->
</html>