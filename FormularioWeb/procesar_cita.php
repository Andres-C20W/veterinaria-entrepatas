<?php
// Evalúa una condición para decidir qué acciones ejecutar.
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 1. Recoger únicamente los dos datos que viajan desde el formulario
// Obtiene datos enviados desde un formulario mediante POST.
    $id_mascota = $_POST['id_mascota'];
// Obtiene datos enviados desde un formulario mediante POST.
    $motivo     = $_POST['motivo'];

    // 2. CORRECCIÓN: Agregamos ../ para salir de la carpeta 'includes'
    header("Location: /indexveterinaria/FormularioWeb/calendario_citas.php?id_mascota=" . urlencode($id_mascota) . "&motivo=" . urlencode($motivo));
    exit();

} else {
    // 3. CORRECCIÓN: También agregamos ../ aquí por seguridad
    header("Location: ../formulario.php"); 
    exit();
}
?>