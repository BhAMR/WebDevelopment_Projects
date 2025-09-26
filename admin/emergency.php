<?php include "header.php"; ?>
<?php require_once('config/connection.php'); 
$_SESSION['id'] = ['E_id'];
?>

<div class="content" style="display: flex; flex-direction: column; margin-top: 15vh; margin-bottom: 10vh; justify-content: center; align-items: center; height: 100%; font-family: 'Poppins', sans-serif;">
    <div class="container-fluid" style="width: 100%; max-width: 1000px;">
        <div class="row">
            <div class="col-md-12">
                <div class="card" style="border-radius: 15px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); padding: 20px;">
                    <div class="header" style="text-align: center; margin-bottom: 20px;">
                        <u><h2 class="title" style="font-weight: 600; color: #34495e;">EMERGENCY REQUESTS</h2></u>
                    </div>
                    <div class="content table-responsive" style="text-align: center;">
                        <table class="table table-hover table-striped" style="border-radius: 10px; overflow: hidden; margin-top: 20px;">
                            <thead style="background-color: rgba(0, 128, 0, 0.3); color: white; text-align: center;">
                                <tr>
                                    <th><b>ID</b></th>
                                    <th><b>Description</b></th>
                                    <th><b>No. of Bottles</b></th>
                                    <th><b>Username</b></th>
                                    <th><b>Blood Group</b></th>
                                    <th><b>Status</b></th>
                                    <th><b>Action</b></th>
                                </tr>
                            </thead>
                            <tbody style="background-color: #f1f2f6;">
                                <?php
                                    $sql = "SELECT br.*, u.U_Name, g.Group_Name 
                                            FROM emergency br 
                                            JOIN user u ON br.U_Id = u.U_Id 
                                            JOIN blood_group g ON br.Group_Id = g.Group_Id";

                                    $result = mysqli_query($conn, $sql);

                                    while($row = mysqli_fetch_array($result)) {
                                        echo "<tr>";
                                        echo "<td>" . $row['E_Id'] . "</td>";
                                        echo "<td>" . $row['E_Description'] . "</td>";
                                        echo "<td>" . $row['bottle'] . "</td>";
                                        echo "<td>" . $row['U_Name'] . "</td>";
                                        echo "<td>" . $row['Group_Name'] . "</td>";
                                        echo "<td>";
                                        if ($row['E_Status'] == 0) {
                                            echo "<span style='color: orange; font-weight: 600;'>Pending</span>";
                                        } else if ($row['E_Status'] == 1) {
                                            echo "<span style='color: green; font-weight: 600;'>Accepted</span>";
                                        } else if ($row['E_Status'] == 2) {
                                            echo "<span style='color: red; font-weight: 600;'>Rejected</span>";
                                        }
                                        echo "</td>";
                                        echo "<td>";
                                        if ($row['E_Status'] == 1) { // Accepted
                                            echo "<a href='deleteEme.php?Eid={$row['E_Id']}' title='Delete'>
                                                    <img src='trash.png' style='width: 24px; cursor: pointer;'>
                                                  </a>";
                                        } elseif ($row['E_Status'] == 0) { // Pending
                                            echo "<a href='deleteEme.php?Eid={$row['E_Id']}' title='Delete'>
                                                    <img src='trash.png' style='width: 24px; cursor: pointer;'>
                                                  </a>
                                                  &nbsp;&nbsp;&nbsp;
                                                  <a href='AcceptEme.php?Eid={$row['E_Id']}' title='Accept'>
                                                    <img height='38px' width='38px' src='accept.png'>
                                                  </a>
                                                  &nbsp;&nbsp;&nbsp;
                                                  <a href='RejectEme.php?Eid={$row['E_Id']}' title='Reject'>
                                                    <img height='38px' width='38px' src='reject.png'>
                                                  </a>";
                                        } elseif ($row['E_Status'] == 2) { // Rejected
                                            echo "<a href='deleteEme.php?Eid={$row['E_Id']}' title='Delete'>
                                                    <img src='trash.png' style='width: 24px; cursor: pointer;'>
                                                  </a>";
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
        <div style="text-align: center; margin-top: 20px;">
            <form action="Report_Emergency.php" method="post" target="_blank">
            <button type="submit" style="background-color: #3498db; border: none; border-radius: 5px; padding: 10px 20px; color: white; font-size: 16px; font-weight: 600; cursor: pointer; transition: 0.3s;"
                        onmouseover="this.style.backgroundColor='#2980b9';" 
                        onmouseout="this.style.backgroundColor='#3498db';">
                    Generate Report
                </button>
            </form>
        </div>
    </div>
</div>
<br/>
<?php include "footer.php"; ?>
