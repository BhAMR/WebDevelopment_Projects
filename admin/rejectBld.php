<?php
require_once('config/connection.php');

if (isset($_GET['Rid'])) {
    $R_Id = $_GET['Rid'];
    $sql = "UPDATE blood_request SET R_Status = 2 WHERE R_Id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $R_Id);
    
    if ($stmt->execute()) {
        echo "<script>alert('Request has been rejected successfully.');</script>";
        echo "<script>window.location.href = 'bloodbank.php';</script>";
    } else {
        echo "<script>alert('Failed to reject the request.');</script>";
    }
    $stmt->close();
}
$conn->close();
?>
