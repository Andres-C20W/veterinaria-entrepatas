<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Resumen de Cita</title>
 <link rel="stylesheet" href="../CSS/resumen.css">

</head>
<body>

<?php

// Obtiene parámetros enviados en la URL mediante GET.
$id_mascota = $_GET['id_mascota'] ?? '';
// Obtiene parámetros enviados en la URL mediante GET.
$motivo = $_GET['motivo'] ?? '';
// Obtiene parámetros enviados en la URL mediante GET.
$doctor = $_GET['doctor'] ?? '';
// Obtiene parámetros enviados en la URL mediante GET.
$dia = $_GET['dia'] ?? '';
// Obtiene parámetros enviados en la URL mediante GET.
$hora = $_GET['hora'] ?? '';

$nombreMascota = '';

$conexion = mysqli_connect("localhost", "root", "", "veterinaria");

// Evalúa una condición para decidir qué acciones ejecutar.
if($conexion && $id_mascota != ''){

// Consulta SQL utilizada para interactuar con la base de datos.
    $consulta = "SELECT nombre FROM mascotas WHERE id = $id_mascota";
    $resultado = mysqli_query($conexion, $consulta);

// Evalúa una condición para decidir qué acciones ejecutar.
    if($fila = mysqli_fetch_assoc($resultado)){
        $nombreMascota = $fila['nombre'];
    }

    mysqli_close($conexion);
}

?>

<div class="resumen">

    <h1>Resumen de la Cita</h1>

    <div class="dato">
    <strong>Mascota:</strong>
    <span><?php echo $nombreMascota; ?></span>
    </div>

    <div class="dato">
        <strong>Motivo:</strong>
        <span><?php echo $motivo; ?></span>
    </div>

    <div class="dato">
        <strong>Doctor:</strong>
        <span><?php echo $doctor; ?></span>
    </div>

    <div class="dato">
        <strong>Día:</strong>
        <span><?php echo $dia; ?></span>
    </div>

    <div class="dato">
        <strong>Hora:</strong>
        <span><?php echo $hora; ?></span>
    </div>

    <form action="../sistemaPago/pagoVeterinaria.php" method="POST">

        <input type="hidden" name="id_mascota" value="<?php echo $id_mascota; ?>">
        <input type="hidden" name="motivo" value="<?php echo $motivo; ?>">
        <input type="hidden" name="doctor" value="<?php echo $doctor; ?>">
        <input type="hidden" name="dia" value="<?php echo $dia; ?>">
        <input type="hidden" name="hora" value="<?php echo $hora; ?>">

        <button type="submit" class="btn">
            Confirmar Cita
        </button>

    </form>

</div>

</body>
</html>