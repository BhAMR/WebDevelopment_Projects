<?php include "header.php"; ?>
<?php require_once('config/connection.php'); ?>   

<div style="padding: 20px; font-family: Arial, sans-serif; background-color: #f8f9fa;">
    <div style="max-width: 1200px; margin: auto;">
        <div style="background-color: #fff; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); padding: 20px;">
            <div style="margin-bottom: 20px; padding-bottom: 10px;">
                <h4 style="color: #F6358A; font-size: 24px; text-align: center; text-transform: uppercase;">
                    <i><b>Blood Bank</b></i>
                </h4>
            </div>
            <div style="overflow-x: auto; margin-top: 20px;">
                <?php
                    $sql = "SELECT bb.*, a.Area_Name, u.U_Name 
                            FROM blood_bank bb 
                            JOIN area a 
                            JOIN user u  
                            WHERE bb.Area_Id = a.Area_Id 
                            AND bb.U_Id = u.U_Id 
                            AND u.U_Id = '".$id."'";

                    $result = mysqli_query($conn, $sql);
                    if (empty($result)) {
                        echo "<p style='text-align: center; color: #6c757d; margin: 20px 0;'>
                                No records found. <a href='insertbbd.php' style='color: #F6358A; text-decoration: none; font-weight: bold;'>Add Record</a>
                              </p>";
                    }
                ?>

                <table style="width: 100%; border-collapse: collapse; margin-top: 20px; font-size: 16px; color: #333;">
                    <thead>
                        <tr style="background-color: #2980b9; color: white; text-align: left;">
                            <th style="padding: 10px; border: 1px solid #ddd;">Blood Bank Name</th>
                            <th style="padding: 10px; border: 1px solid #ddd;">Contact No.</th>
                            <th style="padding: 10px; border: 1px solid #ddd;">Email ID</th>
                            <th style="padding: 10px; border: 1px solid #ddd;">Address</th>
                            <th style="padding: 10px; border: 1px solid #ddd;">Description</th>
                            <th style="padding: 10px; border: 1px solid #ddd;">Area Name</th>
                            <th style="padding: 10px; border: 1px solid #ddd;">User Name</th>
                            <th style="padding: 10px; border: 1px solid #ddd;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            while ($row = mysqli_fetch_array($result)) {
                                echo "<tr style='border-bottom: 1px solid #ddd;'>";
                                echo "<td style='padding: 10px;'>" . $row['B_Name'] . "</td>";
                                echo "<td style='padding: 10px;'>" . $row['B_Contact'] . "</td>";
                                echo "<td style='padding: 10px;'>" . $row['B_Email_Id'] . "</td>";
                                echo "<td style='padding: 10px;'>" . $row['B_Address'] . "</td>";
                                echo "<td style='padding: 10px;'>" . $row['B_Dis'] . "</td>";
                                echo "<td style='padding: 10px;'>" . $row['Area_Name'] . "</td>";
                                echo "<td style='padding: 10px;'>" . $row['U_Name'] . "</td>";
                                echo "<td style='padding: 10px; text-align: center;'>
                                        <a href='deletebbd.php?Bid={$row['B_Id']}' style='margin-right: 10px;'>
                                            <img src='trash.png' alt='Delete' style='height: 24px; width: 24px;'>
                                        </a> 
                                        <a href='updatebbd.php?Bid={$row['B_Id']}'>
                                            <img src='edit-icon.png' alt='Edit' style='height: 24px; width: 24px;'>
                                        </a>
                                      </td>";
                                echo "</tr>";
                            }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include "footer.php"; ?>
