<?php
include('config.php');
$database = new Database();
$result = $database->runQuery("SELECT u.U_Name,u.U_Contactno,b.Group_Name from user u join blood_group b where u.Group_Id = b.Group_Id");

require('fpdf/fpdf.php');
$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial','B',10);
$pdf->Image('add.jpg',7,-1,25);
$pdf->cell(60);
$pdf->cell(60,10,'USER LIST',1,0,'C');
$pdf->ln(20);
/*
foreach($header as $heading) {
	foreach($heading as $column_heading)
		
}*/
$pdf->Cell(50,10,"Name",1);
$pdf->Cell(50,10,"Contact No.",1);
$pdf->Cell(50,10,"Blood Group",1);

foreach($result as $row) {
	$pdf->Ln();
	foreach($row as $column)
		$pdf->Cell(50,10,$column,1);
}

$pdf->Output();

?>