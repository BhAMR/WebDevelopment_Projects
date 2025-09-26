<?php 
ob_start();
require_once("config/connection.php");
include "header.php";

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["E_Description"]) && isset($_POST["bottle"]) && isset($_POST["Group_Id"])) { 
        $E_Description = $_POST["E_Description"];
        $bottle = $_POST["bottle"];
        $Group_Id = $_POST["Group_Id"];
        $id = $_SESSION['user_id'];

        if ($E_Description != '' && $bottle != '') {
            $E_Description = mysqli_real_escape_string($conn, $E_Description);
            $bottle = mysqli_real_escape_string($conn, $bottle);
            $Group_Id = mysqli_real_escape_string($conn, $Group_Id);
            
            // Insert the form data into the emergency table
            $sql = "INSERT INTO emergency (E_Description, E_Status, bottle, U_Id, Group_Id) 
                    VALUES ('$E_Description', '0', '$bottle', '$id', '$Group_Id')";
            $result = mysqli_query($conn, $sql);
            
            // If the query is successful, redirect to the same page with a success flag
            if ($result) {
                header("Location: emergency.php?success=1"); // Prevent form resubmission
                exit();
            }
        }
    }
}

// If the form was successfully submitted, display an alert message
if (isset($_GET['success']) && $_GET['success'] == 1) {
    echo "<script>
        alert('Emergency request submitted successfully!');
        // Redirect to the same page without the success parameter
        window.location.href = 'emergency.php';
    </script>";
}

// Check if the user is logged in, otherwise redirect to login
if (!isset($_SESSION['username']) && !isset($_SESSION['user_id'])) {
    header("location: loginClient.php");    
}

// Handle fetching the user ID if available
if (isset($_GET['id'])) {
    $id = $_GET['id'];
}     
?>

<!-- HTML content for the emergency form and emergency records below -->

<div class="logo-sarch-wrap">
    <div class="logo-search-container">
        <div class="logo">
            <h1></h1>
        </div>
        <div class="search">
            <div class="search-input"></div>
        </div>
    </div>
</div>

<section class="section-content-block" style="background-color: #ffebee;"> <!-- Change this color as needed -->

    <div class="container">
        <div class="row section-heading-wrapper">

            <div class="col-md-12 col-sm-12 text-center">
                <h2 class="section-heading" 
                    style="transition: transform 0.3s ease; display: inline-block;"
                    onmouseover="this.style.transform='scale(1.1)'" 
                    onmouseout="this.style.transform='scale(1)'">
                    <span>Emergency</span> Response
                </h2>
                
                <p class="section-subheading">
                    Together, we can make a difference in times of crisis.
                </p>

                <p style="font-size: 16px; color: #555; line-height: 1.6; margin-top: 20px;">
                    <strong style="color: #007bff;">&#9654;</strong> In emergencies, every second counts. Our mission is to provide immediate assistance to those in need, ensuring that vital resources, like blood and medical support, are readily available.
                </p>
                
                <p style="font-size: 16px; color: #555; line-height: 1.6; margin-top: 10px;">
                    <strong style="color: #007bff;">&#9654;</strong> This section highlights the efforts of our volunteers and the impact of their actions during urgent situations. Each story demonstrates the crucial role that community support plays in overcoming challenges.
                </p>
                
                <p style="font-size: 16px; color: #555; line-height: 1.6; margin-top: 10px;">
                    <strong style="color: #007bff;">&#9654;</strong> By sharing these moments, we hope to inspire more individuals to get involved, whether through donations, volunteering, or spreading awareness. Every contribution matters and can save lives.
                </p>
                
                <p style="font-size: 16px; color: #555; line-height: 1.6; margin-top: 30px;">
                    <strong style="color: #007bff;">&#9654;</strong> Our dedicated teams are trained to respond swiftly and efficiently. Coordinating with local authorities and healthcare providers ensures that help reaches those in need.
                </p>
                
                <p style="font-size: 16px; color: #555; line-height: 1.6; margin-top: 10px;">
                    <strong style="color: #007bff;">&#9654;</strong> We also prioritize education and training, equipping community members with the knowledge and skills to respond effectively in emergencies.
                </p>
                
                <p style="font-size: 16px; color: #555; line-height: 1.6; margin-top: 10px;">
                    <strong style="color: #007bff;">&#9654;</strong> Explore our commitment to emergency response and see how together we can build a resilient community prepared to tackle any crisis.
                </p>
                
            </div> <!-- end .col-sm-12 -->

        </div> <!-- end .row -->

    </div> <!-- end .container -->
</section>

<div class="clearing"></div>

<section class="section-appointment" style="background-color: #f7f9fc; padding: 30px; border-radius: 15px;">
    <div class="container wow fadeInUp" style="padding: 20px; background-color: #ffffff; border-radius: 10px; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);">

        <table cellspacing="20px" width="100%">
            <tr>
                <td>
                    <div class="row" style="padding: 10px;">
                        <div class="appointment-form-wrapper text-center clearfix" style="border-radius: 10px; background-color: #f0f8ff; padding: 20px;">
                            <h3 class="join-heading" style="margin-bottom: 20px;">Emergency</h3>
                            <form name="appoinment-form" method="POST">
                                <div class="form-group col-md-6">
                                    <textarea class="form-control" rows="5" name="E_Description" id="email_message" placeholder="Description" data-msg="Please Write Your Message" required></textarea>
                                </div>
                                <div class="form-group col-md-6">
                                    <input disabled type="text" class="form-control" name="E_Status" placeholder="Status">
                                </div>
                                <div class="form-group col-md-6">
                                    <input type="number" class="form-control" name="bottle" placeholder="No Of Bottles" required>
                                </div>
                                <div class="form-group col-md-6">
                                    <div class="select-style">                                    
                                        <select class="form-control" name="Group_Id" required>
                                            <?php
                                            $sql = "SELECT * FROM blood_group";
                                            $result = mysqli_query($conn, $sql);
                                            while ($row = mysqli_fetch_array($result)) {
                                            ?>
                                                <option value="<?php echo $row['Group_Id']; ?>"><?php echo $row['Group_Name']; ?></option>
                                            <?php
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group col-md-12 col-sm-12 col-xs-12">
                                    <button id="btn_submit" class="btn-submit" type="submit" style="padding: 10px 20px; border-radius: 5px; background-color: #28a745; color: #fff; border: none; cursor: pointer;"
                                            onmouseover="this.style.backgroundColor='#218838';" onmouseout="this.style.backgroundColor='#28a745';">
                                        Submit
                                    </button>
                                </div>
                            </form>
                        </div> <!-- end .appointment-form-wrapper  -->
                    </div> <!--  end .row  -->
                </td>

                <td>
                    <div class="row" style="padding: 30px; margin-top: -21px;">
                        <div class="appointment-form-wrapper text-center clearfix" style="border-radius: 10px; background-color: #f0f8ff; padding: 20px;">
                            <h3 class="join-heading" style="margin-bottom: 20px;">Emergency Records</h3>
                            <table class="table table-hover table-striped" border="2" height="200" width="200" style="border-radius: 10px; overflow: hidden;">
                                <thead>
                                    <tr style="background-color: #007bff; color: #ffffff;">
                                        <td><b>Emergency Description</b></td>
                                        <td><b>Emergency Status</b></td>
                                        <td><b>Bottle</b></td>
                                        <td><b>User Name</b></td>
                                        <td><b>Group Name</b></td>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $sql = "SELECT e.*, u.U_Name, g.Group_Name FROM emergency e JOIN user u JOIN blood_group g WHERE e.U_Id = u.U_Id AND e.Group_Id = g.Group_Id AND e.U_Id = '$id'";
                                    $result = mysqli_query($conn, $sql);
                                    
                                    while ($row = mysqli_fetch_array($result)) {
                                        echo "<tr>";
                                        echo "<td>" . $row['E_Description'] . "</td>";
                                        echo "<td>";
                                        if ($row['E_Status'] == 0) echo "Pending";
                                        else if ($row['E_Status'] == 1) echo "Accepted";
                                        else echo "Rejected";
                                        echo "</td>";
                                        echo "<td>" . $row['bottle'] . "</td>";
                                        echo "<td>" . $row['U_Name'] . "</td>";
                                        echo "<td>" . $row['Group_Name'] . "</td>";
                                        echo "</tr>";
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div> <!--  end .appointment-form-wrapper  -->
                    </div>
                </td>
            </tr>
        </table>
    </div> <!--  end .container -->
</section>  <!--  end .appointment-section  -->

<?php include "footer.php"; ?>