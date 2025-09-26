<?php include "header.php"; ?>
<?php require_once('config/connection.php'); ?>

<div class="content" style="max-width: 1200px; margin: 30px auto; background-color: #fff; border-radius: 10px; padding: 30px; box-shadow: 0 6px 15px rgba(0, 0, 0, 0.2); font-family: 'Poppins', sans-serif;">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
              <!--  <div class="card" style="border-radius: 10px; padding: 20px;"> -->
                    <div class="header" style="margin-bottom: 20px;">
                        <h4 class="title" style="font-size: 24px; font-weight: bold; color: #2c3e50; text-align: center; text-decoration: underline;">
                            <i>Camp Details</i>
                        </h4>
                    </div>
                    <div class="content table-responsive">
                    <table style="width: 100%; border-collapse: collapse; margin-top: 20px; font-size: 16px; color: #333;">
                    <thead>
                        <tr style="background-color: #2980b9; color: white; text-align: left;">
                                <th style="padding: 12px; font-size: 16px; font-weight: bold;">Camp Location</th>
                                <th style="padding: 12px; font-size: 16px; font-weight: bold;">Start Time</th>
                                <th style="padding: 12px; font-size: 16px; font-weight: bold;">End Time</th>
                                <th style="padding: 12px; font-size: 16px; font-weight: bold;">Date</th>
                                <th style="padding: 12px; font-size: 16px; font-weight: bold;">Description</th>
                                <th style="padding: 12px; font-size: 16px; font-weight: bold;">Address</th>
                                <th style="padding: 12px; font-size: 16px; font-weight: bold; text-align: center;">Action</th>
                            </tr>
                        </thead>

                            <tbody style="color: #2c3e50; background-color: #f9f9f9;">
                                <?php
                                    $sql = "SELECT ca.*, bd.B_Name 
                                            FROM camp_details ca
                                            JOIN blood_bank bd ON ca.B_Id = bd.B_Id
                                            WHERE bd.U_Id = '".$id."'";
                                    $result = mysqli_query($conn, $sql);
                                    
                                    while($row = mysqli_fetch_array($result)) {
                                        echo "<tr style='border-bottom: 1px solid #ddd;'>";
                                        echo "<td style='padding: 12px;'>" . $row['Ca_Location'] . "</td>";
                                        echo "<td style='padding: 12px;'>" . $row['Ca_Startime'] . "</td>";
                                        echo "<td style='padding: 12px;'>" . $row['Ca_Endtime'] . "</td>";
                                        echo "<td style='padding: 12px;'>" . $row['Ca_Date'] . "</td>";
                                        echo "<td style='padding: 12px;'>" . $row['Ca_Des'] . "</td>";
                                        echo "<td style='padding: 12px;'>" . $row['Ca_Address'] . "</td>";
                                        echo "<td style='padding: 12px; text-align: center;'>
                                                <a href=\"deletecamp.php?cid=$row[Ca_Id]\" style='margin-right: 10px;'>
                                                    <img src='trash.png' alt='Delete' style='height: 25px; width: 25px; cursor: pointer;'>
                                                </a>
                                                <a href=\"updatecamp.php?cid=$row[Ca_Id]\" style=''>
                                                    <img src='edit-icon.png' alt='Edit' style='height: 25px; width: 25px; cursor: pointer;'>
                                                </a>
                                              </td>";
                                        echo "</tr>";
                                    }
                                ?>
                            </tbody>
                        </table>
                        <!-- Add Record Button -->
                        <div style="text-align: center; margin-top: 10vh; margin-bottom:10vh;">
                            <a href="insertcamp.php" 
                               style="font-size: 18px; color: white; font-weight: bold; padding: 12px 30px; 
                                      background-color: #2ecc71; border-radius: 6px; text-decoration: none; 
                                      transition: background-color 0.3s, transform 0.2s;"
                               onmouseover="this.style.backgroundColor='#27ae60'; this.style.transform='scale(1.05)';"
                               onmouseout="this.style.backgroundColor='#2ecc71'; this.style.transform='scale(1)';">
                               ADD RECORD
                            </a>
                        </div>
                    </div>
             <!--   </div> -->
            </div>
        </div>
    </div>
</div>

<?php include "footer.php"; ?>
