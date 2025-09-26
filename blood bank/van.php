<?php include "header.php"; ?>
<?php require_once('config/connection.php'); ?>   

<div class="content" style="font-family: Arial, sans-serif; background-color: #f8f9fa; padding: 20px;">
    <div class="container-fluid">
        <div class="row" style="display: flex; justify-content: center;">
            <div class="col-md-12" style="max-width: 1200px;">
                <div class="card" style="border-radius: 10px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); padding: 20px; background-color: #ffffff;">
                    <div class="header" style="text-align: center; margin-bottom: 20px;">
                        <h4 class="title" style="font-weight: bold; color: #2c3e50; text-decoration: underline;">Van Details</h4>
                    </div>
                    <div class="content table-responsive" style="overflow-x: auto;">
                        <table class="table" style="width: 100%; border-collapse: collapse; text-align: center; background-color: #ecf0f1;">
                            <thead style="background-color: #2980b9; color: white; text-transform: uppercase; font-weight: bold;">
                                <tr>
                                    <td style="padding: 10px;">Van Location</td>
                                    <td style="padding: 10px;">Van Start Time</td>
                                    <td style="padding: 10px;">Van End Time</td>
                                    <td style="padding: 10px;">Van Date</td>
                                    <td style="padding: 10px;">Area Name</td>
                                    <td style="padding: 10px;">Action</td>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $sql = "SELECT v.*, bd.B_Name, a.Area_Name 
                                        FROM van_details v 
                                        JOIN blood_bank bd ON v.B_Id = bd.B_Id 
                                        JOIN area a ON v.Area_Id = a.Area_Id 
                                        WHERE bd.U_Id = '".$id."'";
                                $result = mysqli_query($conn, $sql);
                                
                                while ($row = mysqli_fetch_array($result)) {
                                    echo "<tr style='border-bottom: 1px solid #bdc3c7;'>";
                                    echo "<td style='padding: 10px;'>" . $row['V_Location'] . "</td>";
                                    echo "<td style='padding: 10px;'>" . $row['V_Startime'] . "</td>";
                                    echo "<td style='padding: 10px;'>" . $row['V_Endtime'] . "</td>";
                                    echo "<td style='padding: 10px;'>" . $row['V_Date'] . "</td>";
                                    echo "<td style='padding: 10px;'>" . $row['Area_Name'] . "</td>";
                                    echo "<td style='padding: 10px;'>
                                            <a href=\"deletevan.php?vid=$row[V_Id]\" style=\"margin-right: 10px;\">
                                                <img src='trash.png' alt='Delete' style='width: 30px; height: 30px;'>
                                            </a>
                                            <a href=\"updatevan.php?vid=$row[V_Id]\">
                                                <img src='edit-icon.png' alt='Edit' style='width: 30px; height: 30px;'>
                                            </a>
                                          </td>";
                                    echo "</tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                        <div style="text-align: center; margin-top: 20px;">
                            <a href="insertvan.php" style="background-color: #3498db; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; font-weight: bold; transition: background-color 0.3s;">
                                ADD RECORD
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include "footer.php"; ?>
