<?php
// Archivo comentado automáticamente: explicación básica de bloques y secciones.
// Incluye dependencias o archivos necesarios para el funcionamiento.
require('../fpdf.php');

$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial','B',16);
$pdf->Cell(40,10,'Hola, Mundo!');
$pdf->Output();
?>