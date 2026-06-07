<?php
include("../InicioSesion/conexion.php");
session_start();

// Recuperar la última cita guardada
$idCita = $_SESSION['ultima_cita'];

$sql = "SELECT c.id_cita, c.motivo, c.doctor, c.dia, c.hora, c.metodo_pago, c.monto, m.nombre AS mascota
        FROM citas c
        INNER JOIN mascotas m ON c.id_mascota = m.id_mascota
        WHERE c.id_cita = '$idCita'";
$result = mysqli_query($cn, $sql);
$cita = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Confirmación de Cita</title>
    <link rel="stylesheet" href="../CSS/estilos.css"> <!-- tu hoja de estilos -->
</head>
<body>

    <!-- 🔹 Aquí incluyes el header -->
    <?php include("../sistemaPago/header_modularizado.php"); ?>

    <div class="boleta">
        <h2>Boleta de Cita</h2>
        <div class="detalle">
            <p><strong>N° Cita:</strong> <?php echo $cita['id_cita']; ?></p>
            <p><strong>Mascota:</strong> <?php echo $cita['mascota']; ?></p>
            <p><strong>Motivo:</strong> <?php echo $cita['motivo']; ?></p>
            <p><strong>Doctor:</strong> <?php echo $cita['doctor']; ?></p>
            <p><strong>Fecha:</strong> <?php echo $cita['dia']; ?></p>
            <p><strong>Hora:</strong> <?php echo $cita['hora']; ?></p>
            <p><strong>Método de Pago:</strong> <?php echo $cita['metodo_pago']; ?></p>
            <p><strong>Monto:</strong> S/. <?php echo number_format($cita['monto'], 2); ?></p>
        </div>
    </div>

    <!-- Botón para descargar PDF -->
    <a href="boletaPDF.php" class="btn">Descargar Boleta en PDF</a>

</body>
</html>