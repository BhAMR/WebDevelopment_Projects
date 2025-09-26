<?php
include 'header.php'; // Include header
error_reporting(E_ERROR | E_PARSE);
include 'config/connection.php'; // Include database connection

session_start();
$message = '';

// Handle appointment booking
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $A_date = $_POST['A_date'];
    $time_slot = $_POST['time_slot'];
    $blood_group = $_POST['blood_group'];
    $U_Id = $_SESSION['user_id'];

    $checkUserSql = "SELECT U_Id FROM user WHERE U_Id = ?";
    if ($stmt = $conn->prepare($checkUserSql)) {
        $stmt->bind_param("i", $U_Id);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $insertSql = "INSERT INTO appointments (A_date, time_slot, blood_group, U_Id, status) VALUES (?, ?, ?, ?, 'pending')";
            if ($insertStmt = $conn->prepare($insertSql)) {
                $insertStmt->bind_param("ssii", $A_date, $time_slot, $blood_group, $U_Id);
                if ($insertStmt->execute()) {
                    $message = "Appointment booked successfully.";
                } else {
                    $message = "Error: " . $insertStmt->error;
                }
                $insertStmt->close();
            } else {
                $message = "Error preparing insert statement: " . $conn->error;
            }
        } else {
            $message = "Error: User not found.";
        }
        $stmt->close();
    } else {
        $message = "Error preparing check user statement: " . $conn->error;
    }
}

// Fetch user's appointments
if (isset($_SESSION['user_id'])) {
    $U_Id = $_SESSION['user_id'];
    $fetchSql = "SELECT a.A_date, a.time_slot, bg.Group_Name, a.status 
                 FROM appointments a 
                 JOIN blood_group bg ON a.blood_group = bg.Group_id 
                 WHERE a.U_Id = ?";
    if ($fetchStmt = $conn->prepare($fetchSql)) {
        $fetchStmt->bind_param("i", $U_Id);
        $fetchStmt->execute();
        $result = $fetchStmt->get_result();
    } else {
        $message = "Error preparing fetch statement: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Appointment</title>
</head>
<body style="font-family: Arial, sans-serif; margin: 0; background-color: #f4f4f9; color: #333;">

    <div style="max-width: 900px; margin: auto; padding: 20px;">
        <h3 style="text-align: center;">Book an Appointment</h3>
        <form method="POST" action="" style="background: #fff; padding: 15px; border-radius: 8px; box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);">
            <label for="A_date" style="font-weight: bold; font-size: 14px;">Appointment Date:</label>
            <input type="date" name="A_date" required style="width: 100%; padding: 8px; margin-bottom: 10px; border: 1px solid #ccc; border-radius: 4px; font-size: 14px;">

            <label for="time_slot" style="font-weight: bold; font-size: 14px;">Time Slot:</label>
            <input type="time" name="time_slot" required style="width: 100%; padding: 8px; margin-bottom: 10px; border: 1px solid #ccc; border-radius: 4px; font-size: 14px;">

            <label for="blood_group" style="font-weight: bold; font-size: 14px;">Blood Group:</label>
            <select name="blood_group" required style="width: 100%; padding: 8px; margin-bottom: 10px; border: 1px solid #ccc; border-radius: 4px; font-size: 14px;">
                <?php
                $bloodGroupSql = "SELECT Group_id, Group_Name FROM blood_group";
                $bloodGroupResult = $conn->query($bloodGroupSql);
                while ($bg = $bloodGroupResult->fetch_assoc()) {
                    echo '<option value="' . $bg['Group_id'] . '">' . htmlspecialchars($bg['Group_Name']) . '</option>';
                }
                ?>
            </select>

            <div style="text-align:center; margin-top:5vh; margin-bottom:5vh;">
            <button type="submit" style="width: 50%;align-items:center; padding: 8px; background-color: #007bff; color: white; border: none; border-radius: 4px; font-size: 14px; cursor: pointer;">
                Book Appointment
            </button>
            </div>
        </form>

        <h4 style="text-align: center; margin-top: 30px;">Your Appointments</h4>
        <?php if (isset($result) && $result->num_rows > 0): ?>
            <table style="width: 100%; border-collapse: collapse; margin-top: 20px;">
                <tr>
                    <th style="background-color: #f2f2f2; padding: 8px; border: 1px solid #ddd; font-size: 12px;">Date</th>
                    <th style="background-color: #f2f2f2; padding: 8px; border: 1px solid #ddd; font-size: 12px;">Time</th>
                    <th style="background-color: #f2f2f2; padding: 8px; border: 1px solid #ddd; font-size: 12px;">Blood Group</th>
                    <th style="background-color: #f2f2f2; padding: 8px; border: 1px solid #ddd; font-size: 12px;">Status</th>
                </tr>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td style="padding: 8px; border: 1px solid #ddd; font-size: 12px;"><?php echo htmlspecialchars($row['A_date']); ?></td>
                        <td style="padding: 8px; border: 1px solid #ddd; font-size: 12px;"><?php echo htmlspecialchars($row['time_slot']); ?></td>
                        <td style="padding: 8px; border: 1px solid #ddd; font-size: 12px;"><?php echo htmlspecialchars($row['Group_Name']); ?></td>
                        <td style="padding: 8px; border: 1px solid #ddd; font-size: 12px;"><?php echo htmlspecialchars($row['status']); ?></td>
                    </tr>
                <?php endwhile; ?>
            </table>
        <?php else: ?>
            <p style="text-align: center; margin-top: 20px; font-size: 14px;">You have no appointments booked.</p>
        <?php endif; ?>
    </div>

    <?php include 'footer.php'; // Include footer ?>
</body>
</html>
