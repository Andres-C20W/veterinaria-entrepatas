<?php
// Incluye dependencias o archivos necesarios para el funcionamiento.
include("conexion.php");

// Obtiene datos enviados desde un formulario mediante POST.
$nombre = trim($_POST['nombre']);
// Obtiene datos enviados desde un formulario mediante POST.
$dni = trim($_POST['dni']);
// Obtiene datos enviados desde un formulario mediante POST.
$telefono = trim($_POST['telefono']);
// Obtiene datos enviados desde un formulario mediante POST.
$correo = trim($_POST['correo']);
// Obtiene datos enviados desde un formulario mediante POST.
$contraseña = trim($_POST['contraseña']);

// Validar DNI (8 números)
// Evalúa una condición para decidir qué acciones ejecutar.
if (!preg_match('/^[0-9]{8}$/', $dni)) {
    die("<script>alert('DNI inválido'); window.location.href='iniciosesion.php';</script>");
}

// Validar teléfono (9 números)
// Evalúa una condición para decidir qué acciones ejecutar.
if (!preg_match('/^[0-9]{9}$/', $telefono)) {
    die("<script>alert('Teléfono inválido'); window.location.href='iniciosesion.php';</script>");
}

// Validar correo
// Evalúa una condición para decidir qué acciones ejecutar.
if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
    die("<script>alert('Correo inválido'); window.location.href='iniciosesion.php';</script>");
}

// Consulta SQL utilizada para interactuar con la base de datos.
$sql = "INSERT INTO usuarios (nombre, dni, telefono, correo, clave)
        VALUES ('$nombre', '$dni', '$telefono', '$correo', '$contraseña')";

// Consulta SQL utilizada para interactuar con la base de datos.
$resultado = mysqli_query($cn, $sql);

// Evalúa una condición para decidir qué acciones ejecutar.
if ($resultado) {
    echo "<script>alert('Usuario registrado correctamente'); window.location.href='iniciosesion.php';</script>";
} else {
    echo "<script>alert('Error al registrar usuario'); window.location.href='iniciosesion.php';</script>";
}
?>