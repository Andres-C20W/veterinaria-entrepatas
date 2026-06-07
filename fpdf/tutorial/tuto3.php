<?php
// Archivo comentado automáticamente: explicación básica de bloques y secciones.
// Incluye dependencias o archivos necesarios para el funcionamiento.
require('../fpdf.php');

class PDF extends FPDF
{
// Función: Header. Encapsula una tarea específica.
function Header()
{
	global $title;

	// Arial bold 15
	$this->SetFont('Arial','B',15);
	// Calculamos ancho y posicin del ttulo.
	$w = $this->GetStringWidth($title)+6;
	$this->SetX((210-$w)/2);
	// Colores de los bordes, fondo y texto
	$this->SetDrawColor(0,80,180);
	$this->SetFillColor(230,230,0);
	$this->SetTextColor(220,50,50);
	// Ancho del borde (1 mm)
	$this->SetLineWidth(1);
	// Ttulo
	$this->Cell($w,9,$title,1,1,'C',true);
	// Salto de lnea
	$this->Ln(10);
}

// Función: Footer. Encapsula una tarea específica.
function Footer()
{
	// Posicin a 1,5 cm del final
	$this->SetY(-15);
	// Arial itlica 8
	$this->SetFont('Arial','I',8);
	// Color del texto en gris
	$this->SetTextColor(128);
	// Nmero de pgina
	$this->Cell(0,10,'Pgina '.$this->PageNo(),0,0,'C');
}

// Función: ChapterTitle. Encapsula una tarea específica.
function ChapterTitle($num, $label)
{
	// Arial 12
	$this->SetFont('Arial','',12);
	// Color de fondo
	$this->SetFillColor(200,220,255);
	// Ttulo
	$this->Cell(0,6,"Captulo $num : $label",0,1,'L',true);
	// Salto de lnea
	$this->Ln(4);
}

// Función: ChapterBody. Encapsula una tarea específica.
function ChapterBody($file)
{
	// Leemos el fichero
	$txt = file_get_contents($file);
	// Times 12
	$this->SetFont('Times','',12);
	// Imprimimos el texto justificado
	$this->MultiCell(0,5,$txt);
	// Salto de lnea
	$this->Ln();
	// Cita en itlica
	$this->SetFont('','I');
	$this->Cell(0,5,'(fin del extracto)');
}

// Función: PrintChapter. Encapsula una tarea específica.
function PrintChapter($num, $title, $file)
{
	$this->AddPage();
	$this->ChapterTitle($num,$title);
	$this->ChapterBody($file);
}
}

$pdf = new PDF();
$title = '20000 Leguas de Viaje Submarino';
$pdf->SetTitle($title);
$pdf->SetAuthor('Julio Verne');
$pdf->PrintChapter(1,'UN RIZO DE HUIDA','20k_c1.txt');
$pdf->PrintChapter(2,'LOS PROS Y LOS CONTRAS','20k_c2.txt');
$pdf->Output();
?>