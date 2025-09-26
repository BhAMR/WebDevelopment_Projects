<?php include "header.php"; ?>
<?php require_once('config/connection.php'); ?>

<div style="padding: 20px; max-width: 1100px; margin: 30px auto; background-color: #f8f9fa; border-radius: 8px; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);">
    <h2 style="text-align: center; color: #2c3e50; font-family: Arial, sans-serif; font-weight: 700; margin-bottom: 20px;">
        <u><i>Feedback</i></u>
    </h2>

    <div style="overflow-x: auto; margin-bottom: 20px;">
        <table style="width: 100%; border-collapse: collapse; background-color: #ffffff; border-radius: 8px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);">
            <thead>
                <tr style="background-color: #007bff; color: #ffffff; text-transform: uppercase; font-size: 14px;">
                    <th style="padding: 15px; border: 1px solid #dddddd; text-align: left;">Feedback Detail</th>
                    <th style="padding: 15px; border: 1px solid #dddddd; text-align: left;">Feedback Date</th>
                    <th style="padding: 15px; border: 1px solid #dddddd; text-align: left;">User Name</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT f.*, u.U_Name, bd.B_Name 
                        FROM feedback f 
                        JOIN user u 
                        JOIN blood_bank bd 
                        WHERE f.U_Id = u.U_Id AND f.B_Id = bd.B_Id AND u.U_Id = '" . $id . "'";
                $result = mysqli_query($conn, $sql);

                while ($row = mysqli_fetch_array($result)) {
                    echo "<tr style='border-bottom: 1px solid #dddddd;'>";
                    echo "<td style='padding: 12px; font-size: 14px; color: #333333;'>" . $row['F_Detail'] . "</td>";
                    echo "<td style='padding: 12px; font-size: 14px; color: #333333;'>" . $row['F_Date'] . "</td>";
                    echo "<td style='padding: 12px; font-size: 14px; color: #333333;'>" . $row['U_Name'] . "</td>";
                    echo "</tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

 <?php include "footer.php"; ?> 

