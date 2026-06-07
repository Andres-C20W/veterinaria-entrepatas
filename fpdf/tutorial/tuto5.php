<?php
// Archivo comentado automáticamente: explicación básica de bloques y secciones.
// Incluye dependencias o archivos necesarios para el funcionamiento.
require('../fpdf.php');

class PDF extends FPDF
{
// Cargar los datos
// Función: LoadData. Encapsula una tarea específica.
function LoadData($file)
{
	// Leer las lneas del fichero
	$lines = file($file);
	$data = array();
// Itera sobre cada elemento de una colección o arreglo.
	foreach($lines as $line)
		$data[] = explode(';',trim($line));
	return $data;
}

// Tabla simple
// Función: BasicTable. Encapsula una tarea específica.
function BasicTable($header, $data)
{
	// Cabecera
// Itera sobre cada elemento de una colección o arreglo.
	foreach($header as $col)
		$this->Cell(40,7,$col,1);
	$this->Ln();
	// Datos
// Itera sobre cada elemento de una colección o arreglo.
	foreach($data as $row)
	{
// Itera sobre cada elemento de una colección o arreglo.
		foreach($row as $col)
			$this->Cell(40,6,$col,1);
		$this->Ln();
	}
}

// Una tabla ms completa
// Función: ImprovedTable. Encapsula una tarea específica.
function ImprovedTable($header, $data)
{
	// Anchuras de las columnas
	$w = array(40, 35, 45, 40);
	// Cabeceras
	for($i=0;$i<count($header);$i++)
		$this->Cell($w[$i],7,$header[$i],1,0,'C');
	$this->Ln();
	// Datos
// Itera sobre cada elemento de una colección o arreglo.
	foreach($data as $row)
	{
		$this->Cell($w[0],6,$row[0],'LR');
		$this->Cell($w[1],6,$row[1],'LR');
		$this->Cell($w[2],6,number_format($row[2]),'LR',0,'R');
		$this->Cell($w[3],6,number_format($row[3]),'LR',0,'R');
		$this->Ln();
	}
	// Lnea de cierre
	$this->Cell(array_sum($w),0,'','T');
}

// Tabla coloreada
// Función: FancyTable. Encapsula una tarea específica.
function FancyTable($header, $data)
{
	// Colores, ancho de lnea y fuente en negrita
	$this->SetFillColor(255,0,0);
	$this->SetTextColor(255);
	$this->SetDrawColor(128,0,0);
	$this->SetLineWidth(.3);
	$this->SetFont('','B');
	// Cabecera
	$w = array(40, 35, 45, 40);
	for($i=0;$i<count($header);$i++)
		$this->Cell($w[$i],7,$header[$i],1,0,'C',true);
	$this->Ln();
	// Restauracin de colores y fuentes
	$this->SetFillColor(224,235,255);
	$this->SetTextColor(0);
	$this->SetFont('');
	// Datos
	$fill = false;
// Itera sobre cada elemento de una colección o arreglo.
	foreach($data as $row)
	{
		$this->Cell($w[0],6,$row[0],'LR',0,'L',$fill);
		$this->Cell($w[1],6,$row[1],'LR',0,'L',$fill);
		$this->Cell($w[2],6,number_format($row[2]),'LR',0,'R',$fill);
		$this->Cell($w[3],6,number_format($row[3]),'LR',0,'R',$fill);
		$this->Ln();
		$fill = !$fill;
	}
	// Lnea de cierre
	$this->Cell(array_sum($w),0,'','T');
}
}

$pdf = new PDF();
// Ttulos de las columnas
$header = array('Pas', 'Capital', 'Superficie (km2)', 'Pobl. (en miles)');
// Carga de datos
$data = $pdf->LoadData('paises.txt');
$pdf->SetFont('Arial','',14);
$pdf->AddPage();
$pdf->BasicTable($header,$data);
$pdf->AddPage();
$pdf->ImprovedTable($header,$data);
$pdf->AddPage();
$pdf->FancyTable($header,$data);
$pdf->Output();
?>