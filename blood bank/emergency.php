<?php include "header.php"; ?>
<?php require_once('config/connection.php'); ?>

<div style="padding: 20px; max-width: 1200px; margin: 30px auto; background-color: #f8f9fa; border-radius: 10px; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);">
    <h2 style="text-align: center; color: #34495e; font-weight: bold; text-transform: uppercase; margin-bottom: 20px;">
        <u>Emergency</u>
    </h2>

    <div style="overflow-x: auto; margin-bottom: 20px;">
        <table style="width: 100%; border-collapse: collapse; background-color: #ffffff; border-radius: 8px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);">
            <thead>
                <tr style="background-color: #3498db; color: #ffffff;">
                    <th style="padding: 12px; border: 1px solid #dddddd;">Emergency ID</th>
                    <th style="padding: 12px; border: 1px solid #dddddd;">Emergency Description</th>
                    <th style="padding: 12px; border: 1px solid #dddddd;">Emergency Status</th>
                    <th style="padding: 12px; border: 1px solid #dddddd;">No of Bottles</th>
                    <th style="padding: 12px; border: 1px solid #dddddd;">User Name</th>
                    <th style="padding: 12px; border: 1px solid #dddddd;">Group Name</th>
                    <th style="padding: 12px; border: 1px solid #dddddd;">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT br.*, u.U_Name, g.Group_Name 
                        FROM emergency br 
                        JOIN user u ON br.U_Id = u.U_Id 
                        JOIN blood_group g ON br.Group_Id = g.Group_Id 
                        WHERE br.E_Status = 0";

                $result = mysqli_query($conn, $sql);

                while ($row = mysqli_fetch_array($result)) {
                    echo "<tr style='border-bottom: 1px solid #dddddd;'>";
                    echo "<td style='padding: 10px; border: 1px solid #dddddd;'>" . $row['E_Id'] . "</td>";
                    echo "<td style='padding: 10px; border: 1px solid #dddddd;'>" . $row['E_Description'] . "</td>";
                    echo "<td style='padding: 10px; border: 1px solid #dddddd;'>" . ($row['E_Status'] == 0 ? 'Pending' : 'Completed') . "</td>";
                    echo "<td style='padding: 10px; border: 1px solid #dddddd;'>" . $row['bottle'] . "</td>";
                    echo "<td style='padding: 10px; border: 1px solid #dddddd;'>" . $row['U_Name'] . "</td>";
                    echo "<td style='padding: 10px; border: 1px solid #dddddd;'>" . $row['Group_Name'] . "</td>";
                    echo "<td style='padding: 10px; border: 1px solid #dddddd; text-align: center;'>";
                    if ($row['E_Status'] == 0) {
                        echo "<a href=\"p3.php?eid=$row[E_Id]\"><img src='checked-symbol.png' alt='Approve' style='width: 37px; height: 37px;'></a>";
                    } else {
                        echo "<img src='checked-symbol.png' alt='Approved' style='width: 37px; height: 37px;'>";
                    }
                    echo "</td>";
                    echo "</tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

    <div style="text-align: center; margin-top: 20vh;">
        <a href="insertem.php" style="padding: 10px 20px; background-color: #3498db; color: #ffffff; text-decoration: none; border-radius: 5px; font-weight: bold;">Add Record</a>
    </div>
</div>

<?php include "footer.php"; ?>
