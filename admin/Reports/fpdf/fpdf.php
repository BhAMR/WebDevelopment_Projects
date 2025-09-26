<?php
require('fpdf/fpdf.php'); // Include FPDF library
require_once('config/connection.php'); // Include your database connection

class PDF extends FPDF {
    // Page header
    function Header() {
        // Arial bold 15
        $this->SetFont('Arial', 'B', 15);
        // Title
        $this->Cell(0, 10, 'Blood Request Report', 0, 1, 'C');
        $this->Ln(10); // Line break
    }

    // Page footer
    function Footer() {
        // Position at 1.5 cm from bottom
        $this->SetY(-15);
        // Arial italic 8
        $this->SetFont('Arial', 'I', 8);
        // Page number
        $this->Cell(0, 10, 'Page ' . $this->PageNo(), 0, 0, 'C');
    }

    // Table with blood request data
    function BloodRequestTable($header, $data) {
        // Header
        $this->SetFont('Arial', 'B', 12);
        foreach ($header as $col) {
            $this->Cell(30, 10, $col, 1, 0, 'C');
        }
        $this->Ln();
        
        // Data
        $this->SetFont('Arial', '', 12);
        foreach ($data as $row) {
            foreach ($row as $col) {
                $this->Cell(30, 10, $col, 1, 0, 'C');
            }
            $this->Ln();
        }
    }
}

// Instantiate PDF object
$pdf = new PDF();
$pdf->AddPage();

// Column headings
$header = array('Request ID', 'Description', 'Bottles', 'Date', 'Username', 'Branch', 'Blood Group', 'Status');

// Fetch data from the database
$sql = "SELECT br.R_Id, br.R_Description, br.bottle, br.R_Date, u.U_Name, bd.B_Name, g.Group_Name, br.R_Status 
        FROM blood_request br 
        JOIN user u ON br.U_Id = u.U_Id 
        JOIN blood_bank bd ON br.B_Id = bd.B_Id 
        JOIN blood_group g ON br.Group_Id = g.Group_Id 
        WHERE br.R_Type = 1";
        
$result = mysqli_query($conn, $sql);

$data = [];
while ($row = mysqli_fetch_assoc($result)) {
    // Convert request status to a readable format
    $status = ($row['R_Status'] == 0) ? 'Pending' : (($row['R_Status'] == 1) ? 'Accepted' : 'Rejected');
    $data[] = [
        $row['R_Id'],
        $row['R_Description'],
        $row['bottle'],
        $row['R_Date'],
        $row['U_Name'],
        $row['B_Name'],
        $row['Group_Name'],
        $status
    ];
}

// Add the table to the PDF
$pdf->BloodRequestTable($header, $data);

// Output the generated PDF (force download)
$pdf->Output('D', 'Blood_Request_Report.pdf');
?>
