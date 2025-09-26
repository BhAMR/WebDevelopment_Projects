<?php include "header.php"; ?> 
<?php require_once('config/connection.php'); ?>

<div class="content" style="display: flex; justify-content: center;margin-top:10vh; align-items: center; height: 100vh; font-family: 'Poppins', sans-serif; padding: 20px;">
    <div class="container-fluid" style="width: 100%; max-width: 1000px; margin: 0;">
        <div class="row">
            <div class="col-md-12">
                <div class="card" style="border-radius: 15px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); padding: 20px; margin: 10px;">
                    <div class="header" style="text-align: center; margin-bottom: 20px;">
                        <u><h2 class="title" style="font-weight: 600; color: #34495e;">LIST OF BLOOD BANKS</h2></u>
                    </div>
                    <div class="content table-responsive" style="text-align: center; margin: 0 10px;">
                        <div style="text-align: center; margin-bottom: 20px;">
                            <button style="background-color: #3498db; border: none; border-radius: 5px; padding: 10px 15px; color: white; cursor: pointer; font-size: 16px; font-weight: 600; transition: background-color 0.5s; margin-bottom: 10px;"
                                    onmouseover="this.style.backgroundColor='#2980b9';" 
                                    onmouseout="this.style.backgroundColor='#3498db';">
                                <a href="insertbbd.php" style="text-decoration: none; color: white;"> ADD BLOOD BANK </a>
                            </button>
                        </div>

                        <table class="table table-hover table-striped" style="border-radius: 10px; overflow: hidden; margin-top: 20px; width: 100%; border-collapse: collapse; font-size: 14px; margin: 0;">
                            <thead style="background-color: rgba(0, 128, 0, 0.3); color: white; text-align: center;">
                                <tr>
                                    <td style="padding: 8px; border: 1px solid #ddd; font-size: 13px;"><b>ID</b></td>
                                    <td style="padding: 8px; border: 1px solid #ddd; font-size: 13px;"><b>NAME</b></td>
                                    <td style="padding: 8px; border: 1px solid #ddd; font-size: 13px;"><b>CONTACT NO.</b></td>
                                    <td style="padding: 8px; border: 1px solid #ddd; font-size: 13px;"><b>EMAIL ID</b></td>
                                    <td style="padding: 8px; border: 1px solid #ddd; font-size: 13px;"><b>ADDRESS</b></td>
                                    <td style="padding: 8px; border: 1px solid #ddd; font-size: 13px;"><b>AREA</b></td>
                                    <td style="padding: 8px; border: 1px solid #ddd; font-size: 13px;"><b>USERNAME</b></td>
                                    <td style="padding: 8px; border: 1px solid #ddd; font-size: 13px;"><b>DELETE</b></td>
                                    <td style="padding: 8px; border: 1px solid #ddd; font-size: 13px;"><b>EDIT</b></td>
                                </tr>
                            </thead>
                            <tbody style="background-color: #f1f2f6;">
                                <?php
                                    $sql = "SELECT bb.*, a.Area_Name, u.U_Name 
                                            FROM blood_bank bb 
                                            JOIN area a ON bb.Area_Id = a.Area_Id 
                                            JOIN user u ON bb.U_Id = u.U_Id";
                                    $result = mysqli_query($conn, $sql);

                                    while ($row = mysqli_fetch_array($result)) {
                                        echo "<tr style='text-align: center;'>";
                                        echo "<td style='padding: 8px; border: 1px solid #ddd;'>" . $row['B_Id'] . "</td>";
                                        echo "<td style='padding: 8px; border: 1px solid #ddd;'>" . $row['B_Name'] . "</td>";
                                        echo "<td style='padding: 8px; border: 1px solid #ddd;'>" . $row['B_Contact'] . "</td>";
                                        echo "<td style='padding: 8px; border: 1px solid #ddd;'>" . $row['B_Email_Id'] . "</td>";
                                        echo "<td style='padding: 8px; border: 1px solid #ddd;'>" . $row['B_Address'] . "</td>";
                                        echo "<td style='padding: 8px; border: 1px solid #ddd;'>" . $row['Area_Name'] . "</td>";
                                        echo "<td style='padding: 8px; border: 1px solid #ddd;'>" . $row['U_Name'] . "</td>";
                                        echo "<td style='padding: 8px; border: 1px solid #ddd;'>
                                                <a href=\"deletebbd.php?Bid=$row[B_Id]\">  
                                                    <img src='trash.png' style='width: 20px; cursor: pointer;'>
                                                </a>
                                              </td>";
                                        echo "<td style='padding: 8px; border: 1px solid #ddd;'>
                                                <a href=\"updatebbd.php?Bid=$row[B_Id]\"> 
                                                    <img height='30px' width='30px' src='edit-icon.png'>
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
    </div>
</div>

<?php include "footer.php"; ?>
