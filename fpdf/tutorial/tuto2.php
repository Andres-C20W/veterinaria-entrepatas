<?php
// Archivo comentado automáticamente: explicación básica de bloques y secciones.
// Incluye dependencias o archivos necesarios para el funcionamiento.
require('../fpdf.php');

class PDF extends FPDF
{
// Cabecera de pgina
// Función: Header. Encapsula una tarea específica.
function Header()
{
	// Logo
	$this->Image('logo.png',10,8,33);
	// Arial bold 15
	$this->SetFont('Arial','B',15);
	// Movernos a la derecha
	$this->Cell(80);
	// Ttulo
	$this->Cell(30,10,'Title',1,0,'C');
	// Salto de lnea
	$this->Ln(20);
}

// Pie de pgina
// Función: Footer. Encapsula una tarea específica.
function Footer()
{
	// Posicin: a 1,5 cm del final
	$this->SetY(-15);
	// Arial italic 8
	$this->SetFont('Arial','I',8);
	// Nmero de pgina
	$this->Cell(0,10,'Page '.$this->PageNo().'/{nb}',0,0,'C');
}
}

// Creacin del objeto de la clase heredada
$pdf = new PDF();
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetFont('Times','',12);
for($i=1;$i<=40;$i++)
	$pdf->Cell(0,10,'Imprimiendo lnea nmero '.$i,0,1);
$pdf->Output();
?>