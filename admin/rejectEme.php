<?php
// Include database connection
require_once('config/connection.php');

// Check if the 'Eid' parameter is passed
if (isset($_GET['Eid'])) {
    $Eid = intval($_GET['Eid']); // Get the Emergency ID and ensure it's an integer

    // SQL query to update the status to 'Rejected' (Assuming 2 represents "Rejected")
    $sql = "UPDATE emergency SET E_Status = 2 WHERE E_Id = ?";

    // Prepare the statement
    if ($stmt = mysqli_prepare($conn, $sql)) {
        // Bind the parameter
        mysqli_stmt_bind_param($stmt, "i", $Eid);

        // Execute the query
        if (mysqli_stmt_execute($stmt)) {
            // If successful, redirect back to the emergency list page
            header("Location: emergency.php?status=rejected");
            exit();
        } else {
            echo "Error: Could not execute the query. " . mysqli_error($conn);
        }
    } else {
        echo "Error: Could not prepare the statement. " . mysqli_error($conn);
    }

    // Close the statement
    mysqli_stmt_close($stmt);
} else {
    // If no 'Eid' parameter is passed, redirect with an error
    header("Location: emergency.php?status=error");
    exit();
}

// Close the database connection
mysqli_close($conn);
?>
