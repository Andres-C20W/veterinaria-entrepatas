<?php
// Incluye dependencias o archivos necesarios para el funcionamiento.
include("../InicioSesion/conexion.php");
// Inicia o reanuda la sesión del usuario.
session_start();

// Obtiene datos enviados desde un formulario mediante POST.
$id_mascota = $_POST['id_mascota'];
// Obtiene datos enviados desde un formulario mediante POST.
$motivo = $_POST['motivo'];
// Obtiene datos enviados desde un formulario mediante POST.
$doctor = $_POST['doctor'];
// Obtiene datos enviados desde un formulario mediante POST.
$dia = $_POST['dia'];
// Obtiene datos enviados desde un formulario mediante POST.
$hora = $_POST['hora'];
// Obtiene datos enviados desde un formulario mediante POST.
$metodo = $_POST['metodo'];

$monto = 35.00;

// guardar cita
// Consulta SQL utilizada para interactuar con la base de datos.
$sql = "INSERT INTO citas (id_mascota, motivo, doctor, dia, hora, metodo_pago, monto)
VALUES ('$id_mascota', '$motivo', '$doctor', '$dia', '$hora', '$metodo', '$monto')";

// Consulta SQL utilizada para interactuar con la base de datos.
mysqli_query($cn, $sql);

$idCita = mysqli_insert_id($cn);

// guardar en sesión
$_SESSION['ultima_cita'] = $idCita;

// 👉 IR A CONFIRMACIÓN
header("Location: ../sistemaPago/confirmacion.php");
exit();
?>