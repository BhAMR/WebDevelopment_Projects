<?php
require('libs/fpdf/fpdf.php');  // Ensure this path is correct
require_once('config/connection.php');  // DB connection

// Create a new PDF instance
class PDF extends FPDF
{
    // Header for each page
    function Header()
    {
        $this->SetFont('Arial', 'B', 14);
        $this->Cell(0, 10, 'Appointment Report', 0, 1, 'C');
        $this->Ln(5);
    }

    // Footer for each page
    function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 8);
        $this->Cell(0, 10, 'Page ' . $this->PageNo(), 0, 0, 'C');
    }
}

// Instantiate PDF
$pdf = new PDF();
$pdf->AddPage();
$pdf->SetFont('Arial', '', 12);

// Fetch appointment data
$sql = "SELECT a.A_date, a.time_slot, bg.Group_Name, a.status, u.U_Name 
        FROM appointments a
        JOIN blood_group bg ON a.blood_group = bg.Group_id
        JOIN user u ON a.U_Id = u.U_Id";

$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    // Table Header
    $pdf->SetFont('Arial', 'B', 12);
    $pdf->SetFillColor(200, 220, 255);
    $pdf->Cell(40, 10, 'Date', 1, 0, 'C', true);
    $pdf->Cell(40, 10, 'Time Slot', 1, 0, 'C', true);
    $pdf->Cell(40, 10, 'Blood Group', 1, 0, 'C', true);
    $pdf->Cell(40, 10, 'User', 1, 0, 'C', true);
    $pdf->Cell(30, 10, 'Status', 1, 1, 'C', true);

    // Table Content
    $pdf->SetFont('Arial', '', 12);
    while ($row = $result->fetch_assoc()) {
        $pdf->Cell(40, 10, $row['A_date'], 1);
        $pdf->Cell(40, 10, $row['time_slot'], 1);
        $pdf->Cell(40, 10, $row['Group_Name'], 1);
        $pdf->Cell(40, 10, $row['U_Name'], 1);
        $pdf->Cell(30, 10, $row['status'], 1, 1);
    }
} else {
    $pdf->Cell(0, 10, 'No appointments found.', 1, 1, 'C');
}

// Output the PDF to a new tab
$pdf->Output('I', 'Appointment_Report.pdf');
?>
