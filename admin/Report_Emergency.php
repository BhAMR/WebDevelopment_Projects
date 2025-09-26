<?php
require('libs/fpdf/fpdf.php');  // Ensure this is the correct path to FPDF
require_once('config/connection.php');

// Start output buffering
ob_start();

class PDF extends FPDF {
    // Page header
    function Header() {
        $this->SetFont('Arial', 'B', 14);
        $this->Cell(0, 10, 'Emergency Report', 0, 1, 'C');
        $this->Ln(10);
    }

    // Table header
    function headerTable() {
        $this->SetFont('Arial', 'B', 10);
        $this->Cell(20, 12, 'ID', 1, 0, 'C'); // Increased height to 12
        $this->Cell(65, 12, 'Description', 1, 0, 'C'); // Increased width to 65
        $this->Cell(30, 12, 'Bottles', 1, 0, 'C');
        $this->Cell(30, 12, 'Username', 1, 0, 'C');
        $this->Cell(30, 12, 'Blood Group', 1, 0, 'C');
        $this->Cell(20, 12, 'Status', 1, 0, 'C');
        $this->Ln();
    }

    // Table rows
    function viewTable($conn) {
        $this->SetFont('Arial', '', 10);
        $sql = "SELECT br.*, u.U_Name, g.Group_Name 
                FROM emergency br 
                JOIN user u ON br.U_Id = u.U_Id 
                JOIN blood_group g ON br.Group_Id = g.Group_Id";
        $result = mysqli_query($conn, $sql);

        while ($row = mysqli_fetch_assoc($result)) {
            $status = ($row['E_Status'] == 1) ? 'Accepted' : 'Pending';
            $this->Cell(20, 12, $row['E_Id'], 1, 0, 'C'); // Increased height to 12
            $this->Cell(65, 12, $row['E_Description'], 1, 0, 'C'); // Increased width to 65
            $this->Cell(30, 12, $row['bottle'], 1, 0, 'C');
            $this->Cell(30, 12, $row['U_Name'], 1, 0, 'C');
            $this->Cell(30, 12, $row['Group_Name'], 1, 0, 'C');
            $this->Cell(20, 12, $status, 1, 0, 'C');
            $this->Ln();
        }
    }
}

// Generate PDF
$pdf = new PDF();
$pdf->AddPage();
$pdf->headerTable();
$pdf->viewTable($conn);

// Clean the output buffer
ob_end_clean();

// Output the PDF to the browser
$pdf->Output('I', 'emergency_report.pdf');
?>
