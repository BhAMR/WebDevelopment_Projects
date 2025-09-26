<?php
// Start the session if it's not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Include database connection
require_once("config/connection.php");
include "header.php";
// Check for admin authentication (you may have a different mechanism)
if (!isset($_SESSION['adminname'])) {
    header("Location: login.php"); // Redirect to login if not authenticated
    exit();
}

// Fetch all appointments
$fetchSql = "SELECT a.A_date, a.time_slot, bg.Group_Name, a.status, u.U_Name ,a.A_id
             FROM appointments a 
             JOIN blood_group bg ON a.blood_group = bg.Group_id 
             JOIN user u ON a.U_Id = u.U_Id";

if ($fetchStmt = $conn->prepare($fetchSql)) {
    $fetchStmt->execute();
    $result = $fetchStmt->get_result();

    if ($result && $result->num_rows > 0) {
        // Display appointments
        ?>
        <div class="content"
            style="display: flex; flex-direction: column; margin-top: 5vh; margin-bottom: 5vh; justify-content: center; align-items: center; height: 100%; font-family: 'Poppins', sans-serif;">
            <div class="container-fluid" style="width: 100%; max-width: 1000px;">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card" style="border-radius: 15px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); padding: 20px;">
                            <div class="header" style="text-align: center; margin-bottom: 20px;">
                                <u>
                                    <h2 class="title" style="font-weight: 600; color: #34495e;">APPOINTMENT REQUESTS</h2>
                                </u>
                            </div>
                            <div class="content table-responsive" style="text-align: center;">
                                <table class="table table-hover table-striped"
                                    style="border-radius: 10px; overflow: hidden; margin-top: 20px;">
                                    <thead style="background-color: rgba(0, 128, 0, 0.3); color: white; text-align: center;">
                                        <tr>
                                            <th><b>Date</b></th>
                                            <th><b>Time</b></th>
                                            <th><b>Blood Group</b></th>
                                            <th><b>User</b></th>
                                            <th><b>Status</b></th>
                                            <th><b>Action</b></th>
                                        </tr>
                                    </thead>
                                    <tbody style="background-color: #f1f2f6;">
                                        <?php

                                        while ($row = $result->fetch_assoc()) {
                                            echo "<tr>
                                        <td style='padding: 12px; border: 1px solid #ddd;'>" . htmlspecialchars($row['A_date']) . "</td>
                                        <td style='padding: 12px; border: 1px solid #ddd;'>" . htmlspecialchars($row['time_slot']) . "</td>
                                        <td style='padding: 12px; border: 1px solid #ddd;'>" . htmlspecialchars($row['Group_Name']) . "</td>
                                        <td style='padding: 12px; border: 1px solid #ddd;'>" . htmlspecialchars($row['U_Name']) . "</td>
                                        <td style='padding: 12px; border: 1px solid #ddd;'>" . htmlspecialchars($row['status']) . "</td>
                                        <td style='padding: 12px; border: 1px solid #ddd;'>
                                            <form method='POST' action='process_request.php' style='display:inline-block; margin-right: 5px;'>
                                            <input type='hidden' name='id' value='" . htmlspecialchars($row['A_id']) . "'>
                                            <button type='submit' name='action' value='accept' style='background-color: #28a745; color: white; border: none; padding: 8px 15px; cursor: pointer; border-radius: 5px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);'>
            Accept
        </button>
    </form>
    <form method='POST' action='process_request.php' style='display:inline-block; margin-right: 5px;'>
        <input type='hidden' name='id' value='" . htmlspecialchars($row['A_id']) . "'>
        <button type='submit' name='action' value='reject' style='background-color: #dc3545; color: white; border: none; padding: 8px 15px; cursor: pointer; border-radius: 5px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);'>
            Reject
        </button>
    </form>
    <form method='POST' action='process_request.php' style='display:inline-block;'>
        <input type='hidden' name='id' value='" . htmlspecialchars($row['A_id']) . "'>
        <button type='submit' name='action' value='delete' style='background-color: #ff5733; color: white; border: none; padding: 8px 15px; cursor: pointer; border-radius: 5px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);'>
            Delete
        </button>
    </form>
</td>

                                    </tr>";
                                        }

                                        ?>
                                    </tbody>

                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <?php
    } else {
        echo "<p>No appointment requests found.</p>";
    }
} else {
    echo "Error preparing statement: " . $conn->error;
}
?>
    </div>
</div>

<div style="text-align: center; margin-top: 10px;">
    <form action="Report_Appoinment.php" method="post" target="_blank">
        <button type="submit"
            style="background-color: #3498db; border: none; border-radius: 5px; padding: 10px 20px; color: white; font-size: 16px; font-weight: 600; cursor: pointer; transition: 0.3s;"
            onmouseover="this.style.backgroundColor='#2980b9';" onmouseout="this.style.backgroundColor='#3498db';">
            Generate Report
        </button>
    </form>
</div>

<!-- footer -->
<?php include 'footer.php'; ?>