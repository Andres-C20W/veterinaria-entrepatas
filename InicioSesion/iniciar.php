<?php
// Inicia o reanuda la sesión del usuario.
session_start();
// Incluye dependencias o archivos necesarios para el funcionamiento.
include("conexion.php");

// Obtiene datos enviados desde un formulario mediante POST.
$correo = $_POST['correo'];
// Obtiene datos enviados desde un formulario mediante POST.
$contraseña = $_POST['contraseña'];

// Buscamos en la tabla de tu compañero usando correo y contraseña
// Consulta SQL utilizada para interactuar con la base de datos.
$sql = "SELECT * FROM usuarios WHERE correo='$correo' AND clave='$contraseña'";
// Consulta SQL utilizada para interactuar con la base de datos.
$resultado = mysqli_query($cn, $sql);

// Evalúa una condición para decidir qué acciones ejecutar.
if (mysqli_num_rows($resultado) > 0) {
    // Obtenemos los datos del usuario para extraer el nombre
    $usuario_datos = mysqli_fetch_assoc($resultado);
    
    // Guardamos la sesión
    $_SESSION['variable'] = $usuario_datos['nombre'];
    $_SESSION['id_usuario'] = $usuario_datos['id'];
    
    // Salimos de la carpeta InicioSesion para ir a la principal
    header("Location: ../veterinaria.php");
    exit();
} else {
    echo "<script>alert('Correo o contraseña incorrectos'); window.location.href='iniciosesion.php';</script>";
    exit();
}
?>