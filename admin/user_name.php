<?php include "header.php" ?>
<?php require_once('config/connection.php') ; ?>   

<div class="content" style="font-family: 'Poppins', sans-serif; background-color: #f8f9fa; padding: 30px; border-radius: 15px;">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card" style="background-color: #ffffff; border-radius: 15px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); padding: 20px;">
                    <div class="header" style="text-align: center;">
                        <u><h1 class="title" style="font-weight: 600; color: #34495e;">List of Users</h1></u>
                    </div>
                    <div class="content table-responsive table-full-width">
                        <table class="table table-hover table-striped" style="border-radius: 10px; overflow: hidden; margin-top: 20px;">
                            <thead style="background-color: rgba(0, 128, 0, 0.3); opacity: 100%; color: white; text-align: center;">
                                <tr>
                                    <th>User Id</th>
                                    <th>User Name</th>
                                    <th>User Contact</th>
                                    <th>User Email</th>
                                    <th>User Address</th>
                                    <th>User Age</th>
                                    <th>Area Name</th>
                                    <th>Group Name</th>
                                    <th style="border-right: 2px solid #ddd;">Role Name</th> <!-- Adding vertical line -->
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody style="text-align: center; background-color: #f1f2f6;">
                                <?php
                                    $sql = "SELECT u.*, a.Area_Name, g.Group_Name, r.Role_Name 
                                            FROM user u 
                                            JOIN area a ON u.Area_Id = a.Area_Id 
                                            JOIN blood_group g ON u.Group_Id = g.Group_Id 
                                            JOIN role r ON u.Role_Id = r.Role_Id 
                                            ORDER BY Role_Id DESC";
                                    $result = mysqli_query($conn, $sql);
                                    while($row = mysqli_fetch_array($result)) {
                                        echo "<tr>";
                                        echo "<td>" . $row['U_Id'] . "</td>";
                                        echo "<td>" . $row['U_Name'] . "</td>";
                                        echo "<td>" . $row['U_Contactno'] . "</td>";
                                        echo "<td>" . $row['U_Email_id'] . "</td>";
                                        echo "<td>" . $row['U_Address'] . "</td>";
                                        echo "<td>" . $row['U_Age'] . "</td>";
                                        echo "<td>" . $row['Area_Name'] . "</td>";
                                        echo "<td>" . $row['Group_Name'] . "</td>";
                                        echo "<td style='border-right: 2px solid #ddd;'>" . $row['Role_Name'] . "</td>"; // Adding vertical line
                                        echo "<td><a href=\"deleteuser.php?uid=$row[U_Id]\"> 
                                                <img src='trash.png' style='width: 24px; cursor: pointer;'></a></td>";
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
<?php include "footer.php" ?>
