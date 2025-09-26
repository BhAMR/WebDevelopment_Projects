<?php
include('header.php');
require_once("config/connection.php");

// Initialize variables
$Eid = null;
$username = null;
$bottles = null;
$groupName = null; // Initialize group name
$totalAmount = 0;

// Check if the parameters are set
if (isset($_GET['Eid']) && isset($_GET['username']) && isset($_GET['bottles'])) {
    $Eid = $_GET['Eid'];
    $username = $_GET['username'];
    $bottles = (int)$_GET['bottles']; // Cast to integer for safety

    // Validate the values
    if (empty($Eid) || empty($username) || $bottles <= 0) {
        echo "Invalid parameters.";
        exit();
    }

    // Fetch blood group from the database based on the EID
    $sql = "SELECT g.Group_Name FROM emergency br 
            JOIN blood_group g ON br.Group_Id = g.Group_Id 
            WHERE br.E_Id = ?";
    
    // Prepare and execute the statement
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("i", $Eid); // Bind the parameter (Eid as integer)
        $stmt->execute();
        $stmt->bind_result($groupName); // Bind the result
        $stmt->fetch();
        $stmt->close();
    }

    // Calculate the total amount
    $totalAmount = $bottles * 350; // 70 rupees per bottle
} else {
    echo "Invalid request ID.";
    exit();
}
?>



<!-- Design the payment page to display total bill details -->
<!-- Design the payment page to display total bill details -->
<section class="section-payment" style="background-color: #f7f9fc; padding: 30px; border-radius: 15px;">
    <div class="container wow fadeInUp" style="padding: 20px; background-color: #ffffff; border-radius: 10px; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);">
        <u><h3 class="join-heading" style="margin-bottom: 20px; text-align: center;">Payment Details</h3></u>
        
        <div style="display: flex; justify-content: center;"> <!-- Centering the table -->
            <table cellspacing="20px" width="50%" style="border-collapse: collapse; text-align: left;">
                <tr>
                    <th style="padding: 10px; border: 1px solid #ddd;">Request ID</th>
                    <td style="padding: 10px; border: 1px solid #ddd;"><?php echo htmlspecialchars($Eid); ?></td>
                </tr>
                <tr>
                    <th style="padding: 10px; border: 1px solid #ddd;">Username</th>
                    <td style="padding: 10px; border: 1px solid #ddd;"><?php echo htmlspecialchars($username); ?></td>
                </tr>
                <tr>
                    <th style="padding: 10px; border: 1px solid #ddd;">Blood Group</th>
                    <td style="padding: 10px; border: 1px solid #ddd;"><?php echo htmlspecialchars($groupName); ?></td>
                </tr>
                <tr>
                    <th style="padding: 10px; border: 1px solid #ddd;">Number of Bottles</th>
                    <td style="padding: 10px; border: 1px solid #ddd;"><?php echo htmlspecialchars($bottles); ?>(350₹ per Bottles)</td>
                </tr>
                <tr>
                    <th style="padding: 10px; border: 1px solid #ddd;">Total Amount</th>
                    <td style="padding: 10px; border: 1px solid #ddd;">₹<?php echo htmlspecialchars($totalAmount); ?></td>
                </tr>
            </table>
        </div> <!-- Closing the flex container -->

        <div style="margin-top: 30px; text-align: center;">
            <a href="https://pay.google.com/gp/p/ui/pay" target="_blank" style="text-decoration: none;">
                <button style="padding: 10px 20px; border-radius: 5px; background-color: #28a745; color: #fff; border: none; cursor: pointer;"
                    onmouseover="this.style.backgroundColor='#218838';" 
                    onmouseout="this.style.backgroundColor='#28a745';">
                    Pay ₹<?php echo htmlspecialchars($totalAmount); ?> via Google Pay
                </button>
            </a>
        </div>
    </div>
</section>

<?php include "footer.php"; ?>
