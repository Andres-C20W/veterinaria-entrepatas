<?php
require('../fpdf/fpdf.php');
include("../InicioSesion/conexion.php");
session_start();

$idCita = $_SESSION['ultima_cita'];

// Consulta cita
$sql = "SELECT * FROM citas WHERE id = $idCita";
$resultado = mysqli_query($cn, $sql);
$cita = mysqli_fetch_assoc($resultado);

// Consulta mascota
$sqlMascota = "SELECT nombre FROM mascotas WHERE id = ".$cita['id_mascota'];
$resMascota = mysqli_query($cn, $sqlMascota);
$mascota = mysqli_fetch_assoc($resMascota);

$pdf = new FPDF();
$pdf->AddPage();

// 🔹 Encabezado con “Entre Patas”
$pdf->Image('../img/logoveterinaria.png', 10, 10, 30);
$pdf->SetFont('Arial','B',24);
$pdf->SetTextColor(0,128,0); // Verde
$pdf->Cell(0,15,'Entre Patas',0,1,'C');
$pdf->Ln(5);

$pdf->SetFont('Arial','B',16);
$pdf->SetTextColor(0,0,0); // Negro
$pdf->Cell(0,10,'Boleta de Cita',0,1,'C');
$pdf->Ln(10);

// Número de cita
$pdf->SetFont('Arial','B',12);
$pdf->SetFillColor(0,128,0);
$pdf->SetTextColor(255,255,255);
$pdf->Cell(40,10,'N de Cita:',1,0,'L',true);
$pdf->SetFont('Arial','',12);
$pdf->SetTextColor(0,0,0);
$pdf->Cell(0,10,$cita['id'],1,1);

// Mascota
$pdf->SetFont('Arial','B',12);
$pdf->SetFillColor(0,128,0);
$pdf->SetTextColor(255,255,255);
$pdf->Cell(40,10,'Mascota:',1,0,'L',true);
$pdf->SetFont('Arial','',12);
$pdf->SetTextColor(0,0,0);
$pdf->Cell(0,10,$mascota['nombre'],1,1);

// Doctor
$pdf->SetFont('Arial','B',12);
$pdf->SetFillColor(0,128,0);
$pdf->SetTextColor(255,255,255);
$pdf->Cell(40,10,'Doctor:',1,0,'L',true);
$pdf->SetFont('Arial','',12);
$pdf->SetTextColor(0,0,0);
$pdf->Cell(0,10,$cita['doctor'],1,1);

// Motivo
$pdf->SetFont('Arial','B',12);
$pdf->SetFillColor(0,128,0);
$pdf->SetTextColor(255,255,255);
$pdf->Cell(40,10,'Motivo:',1,0,'L',true);
$pdf->SetFont('Arial','',12);
$pdf->SetTextColor(0,0,0);
$pdf->Cell(0,10,$cita['motivo'],1,1);

// Fecha
$pdf->SetFont('Arial','B',12);
$pdf->SetFillColor(0,128,0);
$pdf->SetTextColor(255,255,255);
$pdf->Cell(40,10,'Fecha:',1,0,'L',true);
$pdf->SetFont('Arial','',12);
$pdf->SetTextColor(0,0,0);
$pdf->Cell(0,10,$cita['dia'],1,1);

// Hora
$pdf->SetFont('Arial','B',12);
$pdf->SetFillColor(0,128,0);
$pdf->SetTextColor(255,255,255);
$pdf->Cell(40,10,'Hora:',1,0,'L',true);
$pdf->SetFont('Arial','',12);
$pdf->SetTextColor(0,0,0);
$pdf->Cell(0,10,$cita['hora'],1,1);

// Método de pago
$pdf->SetFont('Arial','B',12);
$pdf->SetFillColor(0,128,0);
$pdf->SetTextColor(255,255,255);
$pdf->Cell(40,10,'Pago:',1,0,'L',true);
$pdf->SetFont('Arial','',12);
$pdf->SetTextColor(0,0,0);
$pdf->Cell(0,10,$cita['metodo_pago'],1,1);

// Total
$pdf->SetFont('Arial','B',12);
$pdf->SetFillColor(0,128,0);
$pdf->SetTextColor(255,255,255);
$pdf->Cell(40,10,'Total:',1,0,'L',true);
$pdf->SetFont('Arial','',12);
$pdf->SetTextColor(0,0,0);
$pdf->Cell(0,10,'S/ 35.00',1,1);

// Pie de página
$pdf->Ln(20);
$pdf->SetFont('Arial','I',10);
$pdf->SetTextColor(0,128,0);
$pdf->Cell(0,10,'© 2026 Veterinaria EntrePatas - Atencion con amor y respeto',0,1,'C');

$pdf->Output();
exit();
?>