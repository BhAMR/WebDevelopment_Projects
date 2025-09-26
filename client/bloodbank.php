<?php include('header.php'); ?>

<!--  SECTION CAMPAIGNS   -->

<section class="section-content-block"
    style="background-color: #f0f4f7; padding: 60px 20px; border-radius: 15px; margin: 30px 0;">
    <div class="container">
        <div class="row section-heading-wrapper" style="margin-bottom: 40px;">
            <div class="col-md-12 col-sm-12 text-center">
                <h2 class="section-heading"
                    style="font-size: 36px; font-family: 'Arial', sans-serif; color: #333; margin-bottom: 20px; transition: transform 0.3s ease;"
                    onmouseover="this.style.transform='scale(0.95)'" onmouseout="this.style.transform='scale(1)'">
                    Blood Banks
                </h2>
                <p class="section-subheading"
                    style="font-size: 18px; font-family: 'Verdana', sans-serif; color: #666; margin-bottom: 30px;">
                    Many blood banks have partnered with us, connecting numerous donors and recipients through our
                    platform.
                    Together, we are making a significant impact by saving lives and providing hope to those in need of
                    blood donations.
                </p>
            </div> <!-- end .col-sm-12  -->
        </div> <!-- end .row  -->

        <div class="row">
            <div class="col-md-12 col-sm-12 text-center">
                <p
                    style="font-size: 18px; font-family: 'Verdana', sans-serif; color: #555; line-height: 1.8; margin: 0 15px;">
                    Our blood bank partners are equipped with state-of-the-art facilities, ensuring safe and reliable
                    blood donations.
                    With our expanding network, we make it easier for donors to connect with those in need, facilitating
                    thousands of successful blood transfusions every month.
                    Join us in our mission to bridge the gap between blood donors and recipients, ensuring that every
                    life is given the care it deserves.
                </p>
            </div>
        </div> <!-- end .row  -->
    </div> <!-- end .container -->
</section>


<!-- details of bloodBanks Center -->

<div class="row" style="display: flex; flex-wrap: wrap;">

    <?php
    require_once('Config/connection.php');

    $que = 'SELECT * FROM blood_bank bb JOIN area a JOIN city c WHERE bb.Area_Id = a.Area_Id AND a.City_Id = c.City_Id';
    $res = mysqli_query($conn, $que);

    while ($row = mysqli_fetch_assoc($res)) {
        // Prepare the Google Maps URL with the blood bank's address
        $googleMapsUrl = "https://www.google.com/maps/search/?api=1&query=" . urlencode($row['B_Address'] . ', ' . $row['Area_Name'] . ', ' . $row['City_Name']);

        echo "
            <div class='col-lg-6 col-md-6 col-sm-12 col-xs-12' style='margin-bottom: 30px; display: flex;'>
                <div class='event-latest' style='border-radius: 10px; background-color: #e3f2fd; padding: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); flex-grow: 1; display: flex; flex-direction: column;'>
                    <div class='row' style='flex-grow: 1;'>
                        <div class='col-lg-5 col-md-5 hidden-sm hidden-xs'>
                            <div class='event-latest-thumbnail'>
                                <a href='$googleMapsUrl' target='_blank'>
                                    <img src='images/bloodbank.png' alt='' style='border-radius: 10px; width: auto; height: auto;'>
                                </a>
                            </div>
                        </div> <!-- col-sm-5 -->

                        <div class='col-lg-7 col-md-7 col-sm-12 col-xs-12'>
                            <div class='event-details' style='height: 100%; display: flex; flex-direction: column; justify-content: space-between;'>
                                <a class='latest-date' href='$googleMapsUrl' target='_blank' style='font-size: 20px; font-weight: bold;'>" . $row['B_Name'] . "</a>
                                <h4 class='event-latest-title' style='margin: 10px 0;'>
                                    <a href='#' style='color: #e74c3c;'>" . $row['B_Contact'] . "</a>
                                </h4>
                                <div style='background-color: #f7f7f7; padding: 15px; border-radius: 8px;'>
                                    <p style='margin: 0;'>" . $row['B_Address'] . ", " . $row['Area_Name'] . ", <a href='$googleMapsUrl' target='_blank' style='color: #3498db;'>" . $row['City_Name'] . "</a></p>
                                    <p style='margin: 0;'>You can mail them at: " . $row['B_Email_Id'] . "</p>
                                </div>
                                <a href='feedback1.php?id=" . $row['B_Id'] . "' style='display: inline-block; margin-top: 10px; color: #3498db; text-decoration: underline;'>View Feedback</a>
                            </div>
                        </div> <!-- col-sm-7 -->
                    </div>
                </div>
            </div> <!-- col-sm-6 -->
            ";
    }
    ?>
</div>
</div> <!-- end .container -->

</section>


<div class="content" style="max-width: 1200px; margin: 30px auto; background-color: #fff; border-radius: 10px; padding: 30px; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card" style="border-radius: 10px;">
                    <div class="header" style="padding-bottom: 15px;">
                        <h4 class="title" style="font-size: 24px; font-weight: bold; color: #2c3e50; text-decoration: underline; text-align: center;">
                            <i>Camp Details:</i>
                        </h4>
                    </div>
                    <div class="content table-responsive table-full-width">
                        <table class="table table-hover table-striped" style="width: 100%; border-collapse: collapse; border: 2px solid #ecf0f1;">
                            <thead style="background-color: #f5f5f5; color: #34495e;">
                                <tr>
                                    <th style="padding: 12px; text-align: left;">Camp Location</th>
                                    <th style="padding: 12px; text-align: left;">Camp Start Time</th>
                                    <th style="padding: 12px; text-align: left;">Camp End Time</th>
                                    <th style="padding: 12px; text-align: left;">Camp Date</th>
                                    <th style="padding: 12px; text-align: left;">Camp Description</th>
                                    <th style="padding: 12px; text-align: left;">Camp Address</th>
                                </tr>
                            </thead>
                            <tbody style="color: #2c3e50; font-size: 16px;">
                                <?php
                                    $sql = "SELECT ca.*, bd.B_Name 
                                            FROM camp_details ca
                                            JOIN blood_bank bd ON ca.B_Id = bd.B_Id";
                                    $result = mysqli_query($conn, $sql);
                                    
                                    while ($row = mysqli_fetch_array($result)) {
                                        echo "<tr>";
                                        echo "<td style='padding: 10px;'>" . htmlspecialchars($row['Ca_Location']) . "</td>";
                                        echo "<td style='padding: 10px;'>" . htmlspecialchars($row['Ca_Startime']) . "</td>";
                                        echo "<td style='padding: 10px;'>" . htmlspecialchars($row['Ca_Endtime']) . "</td>";
                                        echo "<td style='padding: 10px;'>" . htmlspecialchars($row['Ca_Date']) . "</td>";
                                        echo "<td style='padding: 10px;'>" . htmlspecialchars($row['Ca_Des']) . "</td>";
                                        echo "<td style='padding: 10px;'>" . htmlspecialchars($row['Ca_Address']) . "</td>";
                                        echo "</tr>";
                                    }
                                ?>
                            </tbody>
                        </table>
                        
                       
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>



<?php include('footer.php'); ?>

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