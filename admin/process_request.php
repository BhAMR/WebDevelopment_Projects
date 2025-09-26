<?php
// Include database connection and start session if necessary
require_once("config/connection.php");
session_start();

// Check for admin authentication (you may have a different mechanism)
if (!isset($_SESSION['adminname'])) {
    header("Location: login.php"); // Redirect to login if not authenticated
    exit();
}

echo "id is ".$_POST['id'];
echo "action is ".$_POST['action'];

// Check if appointment_id is set in the POST request
if (!empty($_POST['id']) && isset($_POST['action'])) {
    // Sanitize the appointment_id to prevent SQL injection
    $appointment_id = (int) $_POST['id'];  // Ensure this is an integer
    $action = $_POST['action'];

    // Debug: Check if the appointment_id and action are correctly passed
    error_log("Appointment ID: " . $appointment_id);  // Log the appointment ID for debugging
    error_log("Action: " . $action);  // Log the action for debugging

    // Prepare SQL based on action (Accept, Reject, or Delete)
    if ($action === 'accept') {
        $updateSql = "UPDATE appointments SET status = 'Success' WHERE A_id = ?";
    } elseif ($action === 'reject') {
        $updateSql = "UPDATE appointments SET status = 'Rejected' WHERE A_id = ?";
    } elseif ($action === 'delete') {
        $deleteSql = "DELETE FROM appointments WHERE A_id = ?";
    } else {
        echo "Invalid action.";
        exit();
    }

    // Choose the appropriate SQL query (update or delete)
    $query = isset($deleteSql) ? $deleteSql : $updateSql;

    if ($stmt = $conn->prepare($query)) {
        // Bind the appointment_id parameter to the statement
        $stmt->bind_param("i", $appointment_id);

        // Execute the statement
        if ($stmt->execute()) {
            // Redirect to the appointments page after successful operation
            header("Location: appoinment.php");
            exit();
        } else {
            echo "Error processing the appointment: " . $conn->error;
        }
    } else {
        echo "Error preparing the statement: " . $conn->error;
    }
} else {
    echo "Invalid appointment request. Please ensure the appointment ID and action are provided.";
    // Optional: Log the error to server logs for debugging
    error_log("No appointment ID or action received in POST data.");
}

?>
