<?php
require('libs/fpdf/fpdf.php'); // Ensure this path is correct
require_once('config/connection.php'); // DB connection

class PDF extends FPDF {
    // Page header
    function Header() {
        $this->SetFont('Arial', 'B', 12);
        $this->Cell(0, 10, 'Feedback Report', 0, 1, 'C');
        $this->Ln(10);
    }

    // Table header
    function headerTable() {
        $this->SetFont('Arial', 'B', 10);
        $this->Cell(15, 10, 'F ID', 1, 0, 'C');
        $this->Cell(80, 10, 'Detail', 1, 0, 'C');
        $this->Cell(25, 10, 'Date', 1, 0, 'C');
        $this->Cell(30, 10, 'Username', 1, 0, 'C');
        $this->Cell(35, 10, 'Blood Bank', 1, 0, 'C');
        $this->Ln();
    }

    // Table rows
    function viewTable($conn) {
        $this->SetFont('Arial', '', 10);
        $sql = "SELECT f.*, u.U_Name, bd.B_Name 
                FROM feedback f 
                JOIN user u ON f.U_Id = u.U_Id 
                JOIN blood_bank bd ON f.B_Id = bd.B_Id";
        $result = mysqli_query($conn, $sql);

        while ($row = mysqli_fetch_assoc($result)) {
            $this->Cell(15, 10, $row['F_ID'], 1, 0, 'C');
            $this->Cell(80, 10, $row['F_Detail'], 1, 0, 'C');
            $this->Cell(25, 10, $row['F_Date'], 1, 0, 'C');
            $this->Cell(30, 10, $row['U_Name'], 1, 0, 'C');
            $this->Cell(35, 10, $row['B_Name'], 1, 0, 'C');
            $this->Ln();
        }
    }
}

// Create a PDF instance
$pdf = new PDF();
$pdf->AddPage();
$pdf->headerTable();
$pdf->viewTable($conn);

// Output the PDF
$pdf->Output('I', 'feedback_report.pdf');
?>
