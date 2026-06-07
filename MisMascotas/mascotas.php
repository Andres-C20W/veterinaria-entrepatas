<?php
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de Mascotas</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../CSS/mascotas.css"> 
    <link rel="stylesheet" href="CSS/header.css">
    <link rel="stylesheet" href="../CSS/header.css">

</head>

<body>

<?php
require_once($_SERVER['DOCUMENT_ROOT'] . '/INDEXVETERINARIA/header_modularizado.php');
?>

<section class="contenedor-principal">

    <!-- FORMULARIO -->
    <div class="barra-agregar">
        <h3>Agregar Nueva Mascota</h3>

        <form action="mascotas.php" method="POST" enctype="multipart/form-data" class="formulario-horizontal">

            <input type="text" name="nombre" placeholder="Nombre" required>
            <input type="text" name="especie" placeholder="Especie (Ej: Perro)" required>
            <input type="text" name="raza" placeholder="Raza" required>

            <select name="genero" required>
                <option value="">Género...</option>
                <option value="Macho">Macho</option>
                <option value="Hembra">Hembra</option>
            </select>

            <label class="label-fecha">
                F. Nacimiento:
                <input type="date" name="edad" required>
            </label>

            <label class="label-file">
                <span>Seleccionar Foto</span>
                <input type="file" name="imagen" accept="image/*" required>
            </label>

            <button type="submit" name="btn_registrar">Agregar Mascota</button>
        </form>
    </div>

<?php
// INSERTAR MASCOTA
if (isset($_POST['btn_registrar'])) {

    $conexion = mysqli_connect("localhost", "root", "", "veterinaria");

    if ($conexion) {

        $nombre  = $_POST['nombre'];
        $especie = $_POST['especie'];
        $raza    = $_POST['raza'];
        $genero  = $_POST['genero'];
        $edad    = $_POST['edad'];
        $id_usuario = $_SESSION['id_usuario'];

        $nombre_foto = $_FILES['imagen']['name'];
        $ruta_temporal = $_FILES['imagen']['tmp_name'];

        $carpeta_destino = "../img/mascotas/" . $nombre_foto;

        if (move_uploaded_file($ruta_temporal, $carpeta_destino)) {

            $sql = "INSERT INTO mascotas
                    (imagen, nombre, raza, especie, edad, genero, id_usuario)
                    VALUES
                    ('$nombre_foto', '$nombre', '$raza', '$especie', '$edad', '$genero', '$id_usuario')";

            if (mysqli_query($conexion, $sql)) {
                echo "<script>window.location='mascotas.php';</script>";
            } else {
                echo "<p class='error'>Error BD: " . mysqli_error($conexion) . "</p>";
            }

        } else {
            echo "<p class='error'>Error al subir imagen.</p>";
        }

        mysqli_close($conexion);
    }
}
?>

<!-- MASCOTAS -->
<section class="trabajos">
    <div class="contenedor">
        <h3 class="titulo">Últimas mascotas inscritas</h3>

        <div class="contenedor-trabajos">

            <?php include("mostrarMascotas.php"); mostrar_mascotas(); ?>

        </div>
    </div>
</section>

</section>

<!-- JS ELIMINAR -->
<script>
function eliminarMascota(boton, id){

    if(!confirm("¿Seguro que deseas eliminar esta mascota?")) return;

    fetch("eliminarMascota.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body: "id=" + id
    })
    .then(res => res.text())
    .then(data => {

        if(data === "ok"){
            boton.closest(".trabajo").remove();
        } else {
            alert("Error al eliminar la mascota");
        }

    });

}
</script>

</body>
</html>