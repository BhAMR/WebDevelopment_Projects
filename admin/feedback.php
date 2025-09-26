<?php include "header.php"; ?> 
<?php require_once('config/connection.php'); ?>   

<div class="content" style="display: flex; justify-content: center; margin-top:5vh; align-items: center; height: 100vh; font-family: 'Poppins', sans-serif;">
    <div class="container-fluid" style="width: 100%; max-width: 1000px;">
        <div class="row">
            <div class="col-md-12">
                <div class="card" style="border-radius: 15px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); padding: 20px;">
                    <div class="header" style="text-align: center;">
                        <u><h4 class="title" style="font-weight: 600; color: #34495e;">FEEDBACK</h4></u>
                    </div>
                    <div class="content table-responsive table-full-width" style="text-align: center;">
                       <!-- <div style="text-align: center; margin-bottom: 20px;">
                            <button style="background-color: #3498db; border: none; border-radius: 5px; padding: 10px 15px; color: white; cursor: pointer; font-size: 18px; font-weight: 600; transition: background-color 0.5s;"
                                    onmouseover="this.style.backgroundColor='#2980b9';" 
                                    onmouseout="this.style.backgroundColor='#3498db';">
                                <a href='addFeedback.php' style="text-decoration: none; color: white;"> Add Feedback </a>
                            </button>
                        </div>  -->

                        <table class="table table-hover table-striped" style="border-radius: 10px; overflow: hidden; margin-top: 20px;">
                            <thead style="background-color: rgba(0, 128, 0, 0.3); color: white; text-align: center;">
                                <tr>
                                    <td><b>Feedback Id</b></td>
                                    <td><b>Feedback Detail</b></td>
                                    <td><b>Feedback Date</b></td>
                                    <td><b>User Name</b></td>
                                    <td><b>Blood Bank Name</b></td>
                                    <td style="border-left: 2px solid #34495e;"></td> <!-- Vertical line -->
                                    <td><b>Action</b></td>
                                </tr>
                            </thead>
                            <tbody style="text-align: center; background-color: #f1f2f6;">
                                <?php
                                    $sql = "SELECT f.*, u.U_Name, bd.B_Name 
                                            FROM feedback f 
                                            JOIN user u ON f.U_Id = u.U_Id 
                                            JOIN blood_bank bd ON f.B_Id = bd.B_Id";
                                    
                                    $result = mysqli_query($conn, $sql);

                                    while($row = mysqli_fetch_array($result)) {
                                        echo "<tr>";
                                        echo "<td>" . $row['F_ID'] . "</td>";
                                        echo "<td>" . $row['F_Detail'] . "</td>";
                                        echo "<td>" . $row['F_Date'] . "</td>";
                                        echo "<td>" . $row['U_Name'] . "</td>";
                                        echo "<td>" . $row['B_Name'] . "</td>";
                                        echo "<td style='border-left: 2px solid #34495e;'></td>"; // Vertical line in the body
                                        echo "<td><a href=\"deletefb.php?fdid={$row['F_ID']}\">
                                                <img src='trash.png' style='width: 24px; cursor: pointer;'>
                                              </a></td>";
                                        echo "</tr>";
                                    }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
                    <div style="text-align: center; margin-top: 10px; margin-bottom:10vh;">
                        <form action="Report_Feedback.php" method="post" target="_blank">
                            <button type="submit" style="background-color: #3498db; border: none; border-radius: 5px; padding: 10px 15px; color: white; cursor: pointer; font-size: 18px; font-weight: 600; transition: background-color 0.5s;"
                                    onmouseover="this.style.backgroundColor='#2980b9';" 
                                    onmouseout="this.style.backgroundColor='#3498db';">
                                Generate Report
                            </button>
                        </form>
                    </div>
    </div>
</div>

<?php include "footer.php"; ?>
