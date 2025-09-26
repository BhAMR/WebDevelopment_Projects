<?php include "header.php"; ?> 
<?php require_once('config/connection.php'); ?>

<div class="content" style="display: flex; justify-content: center; align-items: center; padding: 50px 15px; font-family: 'Poppins', sans-serif;">
    <div class="container-fluid" style="max-width: 1000px; width: 100%; background-color: #fff; border-radius: 15px; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1); padding: 20px;">
        <div class="header" style="text-align: center; margin-bottom: 20px;">
            <h2 class="title" style="font-weight: 600; color: #34495e; text-decoration: underline;">BLOOD REQUEST</h2>
        </div>
        <div class="content table-responsive" style="overflow-x: auto;">
            <table class="table table-hover table-striped" style="border-radius: 10px; overflow: hidden; width: 100%; margin: 20px 0;">
                <thead style="background-color: #2ecc71; color: white; text-align: center;">
                    <tr>
                        <th>REQUEST ID</th>
                        <th>DESCRIPTION</th>
                        <th>HOW MANY BOTTLE</th>
                        <th>DATE</th>
                        <th>USERNAME</th>
                        <th>NAME OF BRANCH</th>
                        <th>BLOOD GROUP</th>
                        <th>REQUEST STATUS</th>
                        <th>ACTION</th>
                    </tr>
                </thead>
                <tbody style="background-color: #f9f9f9; text-align: center;">
                    <?php
                        $sql = "SELECT br.*, u.U_Name, bd.B_Name, g.Group_Name 
                                FROM blood_request br 
                                JOIN user u ON br.U_Id = u.U_Id 
                                JOIN blood_bank bd ON br.B_Id = bd.B_Id 
                                JOIN blood_group g ON br.Group_Id = g.Group_Id 
                                WHERE br.R_Type = 1";

                        $result = mysqli_query($conn, $sql);

                        while($row = mysqli_fetch_array($result)) {
                            echo "<tr>";
                            echo "<td>" . $row['R_Id'] . "</td>";
                            echo "<td>" . $row['R_Description'] . "</td>";
                            echo "<td>" . $row['bottle'] . "</td>";
                            echo "<td>" . $row['R_Date'] . "</td>";
                            echo "<td>" . $row['U_Name'] . "</td>";
                            echo "<td>" . $row['B_Name'] . "</td>";
                            echo "<td>" . $row['Group_Name'] . "</td>";
                            echo "<td>";
                            if ($row['R_Status'] == 0) {
                                echo "<span style='color: orange; font-weight: bold;'>Pending</span>";
                            } else if ($row['R_Status'] == 1) {
                                echo "<span style='color: green; font-weight: bold;'>Accepted</span>";
                            } else if ($row['R_Status'] == 2) {
                                echo "<span style='color: red; font-weight: bold;'>Rejected</span>";
                            }
                            echo "</td>";
                            echo "<td>";
                            if ($row['R_Status'] == 1) {
                                echo "<a href='deleteReq.php?Rid={$row['R_Id']}' title='Delete Request'>
                                        <img src='trash.png' style='width: 24px; cursor: pointer; margin-right: 10px;'>
                                      </a>";
                            } else if ($row['R_Status'] == 0) {
                                echo "<a href='deleteReq.php?Rid={$row['R_Id']}' title='Delete Request'>
                                        <img src='trash.png' style='width: 24px; cursor: pointer; margin-right: 10px;'>
                                      </a>
                                      <a href='AcceptReq.php?Rid={$row['R_Id']}' title='Accept Request'>
                                        <img height='38px' width='38px' src='accept.png' style='margin-right: 10px;'>
                                      </a>
                                      <a href='RejectBld.php?Rid={$row['R_Id']}' title='Reject Request'>
                                        <img height='38px' width='38px' src='reject.png'>
                                      </a>";
                            } else if ($row['R_Status'] == 2) {
                                echo "<a href='deleteReq.php?Rid={$row['R_Id']}' title='Delete Request'>
                                        <img src='trash.png' style='width: 24px; cursor: pointer;'>
                                      </a>";
                            }
                            echo "</td>";
                            echo "</tr>";
                        }
                    ?>
                </tbody>
            </table>
        </div>
        <div style="text-align: center; margin-top: 20px;">
            <form action="Report_BloodRequest.php" method="post" target="_blank">
                <button type="submit" style="background-color: #3498db; border: none; border-radius: 5px; padding: 10px 20px; color: white; font-size: 16px; font-weight: 600; cursor: pointer; transition: 0.3s;"
                        onmouseover="this.style.backgroundColor='#2980b9';" 
                        onmouseout="this.style.backgroundColor='#3498db';">
                    Generate Report
                </button>
            </form>
        </div>
    </div>
</div>

<?php include "footer.php"; ?> 
