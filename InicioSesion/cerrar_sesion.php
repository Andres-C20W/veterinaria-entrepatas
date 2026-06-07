<?php
// Inicia o reanuda la sesión del usuario.
session_start();
session_unset(); // Borra las variables de sesión
session_destroy(); // Destruye la sesión en el servidor

// Redirecciona al formulario de inicio de sesión
header("Location: iniciosesion.php");
exit();
?>