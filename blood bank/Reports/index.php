<?php
include('config.php');
$database = new Database();
$result = $database->runQuery("select bb.*,a.Area_Name,u.U_Name from blood_bank bb join area a join user u  where bb.Area_Id = a.Area_Id and bb.U_Id = u.U_Id ");
$header = $database->runQuery("SELECT UCASE(`COLUMN_NAME`) 
FROM `INFORMATION_SCHEMA`.`COLUMNS` 
WHERE `TABLE_SCHEMA`='blood bank' 
AND `TABLE_NAME`='blood_bank'
and `COLUMN_NAME` in ('B_Id','B_Name','B_Contact','B_Email_Id','B_Address','Area_Name','U_Name')");
require('fpdf/fpdf.php');
$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial','B',10);
$pdf->Image('add.jpg',7,-1,25);
$pdf->cell(60);
$pdf->cell(60,10,'BLOOD BANK LIST',1,0,'C');
$pdf->ln(20);
foreach($header as $heading) {
	foreach($heading as $column_heading)
		$pdf->Cell(35,10,$column_heading,1);
}
foreach($result as $row) {
foreach($result as $row) {
	$pdf->Ln();
	foreach($row as $column)
		$pdf->Cell(35,10,$column,1);
}
}
$pdf->Output();

?>