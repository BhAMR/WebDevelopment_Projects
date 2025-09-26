<?php include "header.php" ?>
<?php require_once('config/connection.php'); ?>

<div class="content" style="max-width: 1200px; margin: 30px auto; background-color: #f9f9f9; border-radius: 10px; padding: 20px; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1); font-family: Arial, sans-serif;">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card" style="border-radius: 10px; padding: 20px; background-color: #fff; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);">
                    <div class="header" style="margin-bottom: 20px; text-align: center;">
                        <h4 class="title" style="font-size: 24px; color: #2c3e50; font-weight: bold; text-decoration: underline;">
                            <i>Blood Request</i>
                        </h4>
                    </div>
                    <div class="content table-responsive">
					<table style="width: 100%; border-collapse: collapse; margin-top: 20px; font-size: 16px; color: #333;">
                    <thead>
                        <tr style="background-color: #2980b9; color: white; text-align: left;">
                                <th style="padding: 12px; text-align: left;">Request Description</th>
                                    <th style="padding: 12px; text-align: left;">QTY</th>
                                    <th style="padding: 12px; text-align: left;">User Name</th>
                                    <th style="padding: 12px; text-align: left;">Group Name</th>
                                    <th style="padding: 12px; text-align: center;">Action</th>
                                </tr>
                            </thead>
                            <tbody style="font-size: 16px; color: #2c3e50;">
                                <?php
                                $sql = "SELECT br.*, u.U_Name, bd.B_Name, g.Group_Name 
                                        FROM blood_request br 
                                        JOIN user u ON br.U_Id = u.U_Id 
                                        JOIN blood_bank bd ON br.B_Id = bd.B_Id 
                                        JOIN blood_group g ON br.Group_Id = g.Group_Id 
                                        WHERE bd.U_Id = '".$id."'";
                                $result = mysqli_query($conn, $sql);

                                while ($row = mysqli_fetch_array($result)) {
                                    echo "<tr style='border-bottom: 1px solid #ddd;'>";
                                    echo "<td style='padding: 12px;'>" . $row['R_Description'] . "</td>";
                                    echo "<td style='padding: 12px;'>" . $row['bottle'] . "</td>";
                                    echo "<td style='padding: 12px;'>" . $row['U_Name'] . "</td>";
                                    echo "<td style='padding: 12px;'>" . $row['Group_Name'] . "</td>";
                                    echo "<td style='padding: 12px; text-align: center;'>";
                                    if ($row['R_Status'] == 0) {
                                        echo "<a href=\"p1.php?Rid=$row[R_Id]\" style='margin-right: 10px;'>
                                                <img height='30px' width='30px' src='checked-symbol.png' alt='Approve' style='cursor: pointer;'>
                                              </a>";
                                        echo "<a href=\"p2.php?Rid=$row[R_Id]\" style='margin-left: 10px;'>
                                                <img height='30px' width='30px' src='wrong.png' alt='Reject' style='cursor: pointer;'>
                                              </a>";
                                    } else if ($row['R_Status'] == 1) {
                                        echo "<img height='30px' width='30px' src='checked-symbol.png' alt='Approved'>";
                                    } else {
                                        echo "<img height='30px' width='30px' src='wrong.png' alt='Rejected'>";
                                    }
                                    echo "</td>";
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

<?php include "footer.php"; ?>
