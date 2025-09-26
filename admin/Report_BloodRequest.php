<?php
require('libs/fpdf/fpdf.php');  // Ensure this path is correct
require_once('config/connection.php');  // DB connection

class PDF extends FPDF {
    // Page header
    function Header() {
        // Arial bold 15
        $this->SetFont('Arial', 'B', 12);
        // Title
        $this->Cell(0, 10, 'Blood Request Report', 0, 1, 'C');
        $this->Ln(10);
    }

    // Table header
    function headerTable() {
        $this->SetFont('Arial', 'B', 10);
        $this->Cell(13, 10, 'Req ID', 1, 0, 'C');
        $this->Cell(60, 10, 'Description', 1, 0, 'C');
        $this->Cell(14, 10, 'Bottles', 1, 0, 'C');
        $this->Cell(20, 10, 'Date', 1, 0, 'C');
        $this->Cell(25, 10, 'Username', 1, 0, 'C');
        $this->Cell(30, 10, 'Branch', 1, 0, 'C');
        $this->Cell(15, 10, 'Group', 1, 0, 'C');
        $this->Cell(20, 10, 'Status', 1, 0, 'C');
        $this->Ln();
    }

    // Table rows
    function viewTable($conn) {
        $this->SetFont('Arial', '', 10);

        $sql = "SELECT br.*, u.U_Name, bd.B_Name, g.Group_Name 
                FROM blood_request br 
                JOIN user u ON br.U_Id = u.U_Id 
                JOIN blood_bank bd ON br.B_Id = bd.B_Id 
                JOIN blood_group g ON br.Group_Id = g.Group_Id 
                WHERE br.R_Type = 1";
        $result = mysqli_query($conn, $sql);

        while ($row = mysqli_fetch_assoc($result)) {
            $this->Cell(13, 10, $row['R_Id'], 1, 0, 'C');
            $this->Cell(60, 10, $row['R_Description'], 1, 0, 'C');
            $this->Cell(14, 10, $row['bottle'], 1, 0, 'C');
            $this->Cell(20, 10, $row['R_Date'], 1, 0, 'C');
            $this->Cell(25, 10, $row['U_Name'], 1, 0, 'C');
            $this->Cell(30, 10, $row['B_Name'], 1, 0, 'C');
            $this->Cell(15, 10, $row['Group_Name'], 1, 0, 'C');
            $status = ($row['R_Status'] == 1) ? 'Accepted' : 'Pending';
            $this->Cell(20, 10, $status, 1, 0, 'C');
            $this->Ln();
        }
    }
}

// Create a PDF instance
$pdf = new PDF();
$pdf->AddPage();
$pdf->headerTable();
$pdf->viewTable($conn);
$pdf->Output('I', 'blood_request_report.pdf');
?>
