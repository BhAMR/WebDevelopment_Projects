<?php include "header.php"; ?> 
<?php require_once('config/connection.php'); ?>

<div class="content" style="display: flex; justify-content: center; align-items: center; height: 100vh; font-family: 'Poppins', sans-serif;">
    <div class="container-fluid" style="width: 100%; max-width: 800px;">
        <div class="row">
            <div class="col-md-12">
                <div class="card" style="border-radius: 15px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); padding: 20px;">
                    <div class="header" style="text-align: center;">
                        <u><h2 class="title" style="font-weight: 600; color: #34495e;">ROLE</h2></u>
                    </div>
                    <div class="content table-responsive table-full-width" style="text-align: center;">
                        <div style="text-align: center; margin-bottom: 20px;">
                            <button style="background-color: #3498db; border: none; border-radius: 5px; padding: 10px 15px; color: white; cursor: pointer; font-size: 18px; font-weight: 600; transition: background-color 0.5s;"
                                    onmouseover="this.style.backgroundColor='#2980b9';" 
                                    onmouseout="this.style.backgroundColor='#3498db';">
                                <a href="insertrole.php" style="text-decoration: none; color: white;"> ADD ROLE </a>
                            </button>
                        </div>

                        <table class="table table-hover table-striped" style="border-radius: 10px; overflow: hidden; margin-top: 20px;">
                            <thead style="background-color: rgba(0, 128, 0, 0.3); color: white; text-align: center;">
                                <tr>
                                    <td><b>ID</b></td>
                                    <td style="border-right: 2px solid #ccc;"><b>NAME</b></td>
                                    <td style="border-right: 2px solid #ccc;"><b>DELETE</b></td>
                                    <td><b>EDIT</b></td>
                                </tr>
                            </thead>
                            <tbody style="text-align: center; background-color: #f1f2f6;">
                                <?php
                                    $sql = "SELECT * FROM role ORDER BY Role_Name ASC";
                                    $result = mysqli_query($conn, $sql);
                                    
                                    while ($row = mysqli_fetch_array($result)) {
                                        echo "<tr>";
                                        echo "<td>" . $row['Role_Id'] . "</td>";
                                        echo "<td style='border-right: 2px solid #ccc;'>" . $row['Role_Name'] . "</td>";
                                        echo "<td style='border-right: 2px solid #ccc;'>
                                                <a href=\"deleterole.php?Arid=$row[Role_Id]\">  
                                                    <img src='trash.png' style='width: 24px; cursor: pointer;'>
                                                </a>
                                              </td>";
                                        echo "<td>
                                                <a href=\"updaterole.php?Roid=$row[Role_Id]\"> 
                                                    <img height='38px' width='38px' src='edit-icon.png'>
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
