<?php
require('../fpdf.php');

class PDF extends FPDF
{
// Page header
function Header()
{
	// Logo
	$this->Image('../gift.png',0, 0, $fpdf->w, 100);
	// Arial bold 15
	$this->SetFont('Arial','B',15);
	// Move to the right
//	$this->Cell(80);
// STATUS
	$this->SetDrawColor(0,159,0);
	$this->SetTextColor(0,159,0);
	$this->Cell(10,10,'123',1,0,'C');
// NUMBER 
$this->Ln(25);
$this->MultiCell(180,10,'0023',0,'C');
	
	// Line break
	$this->Ln(20);
}

// Page footer
function Footer()
{
	// Position at 1.5 cm from bottom
	$this->SetY(-15);
	// Arial italic 8
	$this->SetFont('Arial','I',8);
	// Page number
//	$this->Cell(0,10,'Page '.$this->PageNo().'/{nb}',0,0,'C');
}
}

// Instanciation of inherited class
$pdf = new PDF('P','mm','A5');
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetFont('Times','',12);

$pdf->Output();
?>
