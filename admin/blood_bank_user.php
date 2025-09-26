<?php include "header.php"; ?> 
<?php require_once('config/connection.php'); ?>   

<div class="content" style="display: margin top 40vh; flex; justify-content: center; align-items: center; height: 100vh; font-family: 'Poppins', sans-serif;">
    <div class="container-fluid" style="width: 100%; max-width: 1000px;">
        <div class="row">
            <div class="col-md-12">
                <div class="card" style="border-radius: 15px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); padding: 20px;">
                    <div class="header" style="text-align: center;">
                        <u><h1 class="title" style="font-weight: 600; color: #34495e;">LIST OF BLOOD BANK USERS</h1></u>
                    </div>
                    <div class="content table-responsive table-full-width">
                        <div style="text-align: center; margin-bottom: 20px;">
                            <button style="background-color: #3498db; border: none; border-radius: 5px; padding: 10px 15px; color: white; cursor: pointer; font-size: 18px; font-weight: 600; transition: background-color 0.5s;">
                                <a href="insertuser.php" style="text-decoration: none; color: white;"> Add User </a>
                            </button>
                        </div>

                        <table class="table table-hover table-striped" style="border-radius: 10px; overflow: hidden; margin-top: 20px;">
                            <thead style="background-color: rgba(0, 128, 0, 0.3); color: white; text-align: center;">
                                <tr>
                                    <td><b>ID</b></td>
                                    <td><b>NAME</b></td>
                                    <td><b>CONTACT NO.</b></td>
                                    <td><b>EMAIL</b></td>
                                    <td><b>ADDRESS</b></td>
                                    <td><b>AGE</b></td>
                                    <td><b>AERA</b></td>
                                    <td><b>ROLE</b></td>
                                    <td><b>ACTION</b></td>
                                </tr>
                            </thead>
                            <tbody style="text-align: center; background-color: #f1f2f6;">
                                <?php
                                    $sql = "SELECT u.*, a.Area_Name, g.Group_Name, r.Role_Name 
                                            FROM user u 
                                            JOIN area a ON u.Area_Id = a.Area_Id 
                                            JOIN blood_group g ON u.Group_Id = g.Group_Id 
                                            JOIN role r ON r.Role_Id = u.Role_Id 
                                            HAVING Role_Id BETWEEN 2 AND 3 
                                            ORDER BY Role_Name ASC";
                                    
                                    $result = mysqli_query($conn, $sql);
                                    
                                    while ($row = mysqli_fetch_array($result)) {
                                        echo "<tr>";
                                        echo "<td>" . $row['U_Id'] . "</td>";
                                        echo "<td>" . $row['U_Name'] . "</td>";
                                        echo "<td>" . $row['U_Contactno'] . "</td>";
                                        echo "<td>" . $row['U_Email_id'] . "</td>";
                                        echo "<td>" . $row['U_Address'] . "</td>";
                                        echo "<td>" . $row['U_Age'] . "</td>";
                                        echo "<td>" . $row['Area_Name'] . "</td>";
                                        echo "<td>" . $row['Role_Name'] . "</td>";
                                        echo "<td style='position: relative;'>"; // Positioning for the vertical line
                                        if ($row['Role_Id'] == 3) {
                                            echo "<a href=\"deleteuser.php?uid={$row['U_Id']}\"> <img src='trash.png' style='width: 24px; cursor: pointer;'> </a>
                                                  <div style='height: 30px; width: 1px; background-color: black; position: absolute; top: 50%; left: 100%; transform: translateY(-50%);'></div> 
                                                  &nbsp;&nbsp;&nbsp;
                                                  <a href=\"updateuser.php?uid={$row['U_Id']}\"> <img height='38px' width='38px' src='edit-icon.png'> </a>";
                                        } else if ($row['Role_Id'] == 2) {
                                            echo "<a href=\"updateuser.php?uid={$row['U_Id']}\"> <img height='38px' width='38px' src='edit-icon.png'> </a>";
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
<!--<div style="text-align: center; margin-left:40px; margin-top: 10px; margin-bottom:10vh;">
            <form action="Report_BloodBankUsers.php" method="post">
                <button type="submit" style="background-color: #8a2be2; border: none; border-radius: 5px; padding: 10px 15px; color: white; cursor: pointer; font-size: 18px; font-weight: 600; transition: background-color 0.5s;"
                        onmouseover="this.style.backgroundColor='#2980b9';" 
                        onmouseout="this.style.backgroundColor='#8a2be2';">
                    Generate Report
                </button>
            </form>
        </div> -->
<?php include "footer.php"; ?>
