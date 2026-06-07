<?php
function mostrar_mascotas() {

    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $id_usuario = $_SESSION['id_usuario'];

    $conexion = mysqli_connect("localhost", "root", "", "veterinaria");

    if (!$conexion) {
        die("Error de conexión: " . mysqli_connect_error());
    }

    $consulta = "SELECT * FROM mascotas WHERE id_usuario = '$id_usuario'";
    $resultado = mysqli_query($conexion, $consulta);

    while ($fila = mysqli_fetch_assoc($resultado)) {

        $edad_real = "No especificada";

        if (!empty($fila['edad']) && $fila['edad'] != '0000-00-00') {
            try {
                $fecha_nacimiento = new DateTime($fila['edad']); 
                $hoy = new DateTime();
                $diferencia = $hoy->diff($fecha_nacimiento);

                if ($diferencia->y > 0) {
                    $edad_real = $diferencia->y . " años";
                } else {
                    $edad_real = $diferencia->m . " meses";
                }
            } catch (Exception $e) {
                $edad_real = "Error en fecha";
            }
        }

        $foto = !empty($fila['imagen']) ? $fila['imagen'] : 'default.jpg';
        ?>

        <div class="trabajo">

            <div class="thumb">
                <img src="../img/mascotas/<?php echo $foto; ?>" 
                     alt="<?php echo $fila['nombre'] ?? 'Mascota'; ?>">
            </div>

            <div class="descripcion">

                <p class="nombre">
                    <?php echo $fila['nombre'] ?? 'Sin nombre'; ?>
                </p>

                <p class="categoria">
                    <strong>Especie:</strong> <?php echo $fila['especie'] ?? '—'; ?><br>
                    <strong>Raza:</strong> <?php echo $fila['raza'] ?? '—'; ?><br>
                    <strong>Género:</strong> <?php echo $fila['genero'] ?? '—'; ?><br>
                    <strong>Edad:</strong> <?php echo $edad_real; ?>
                </p>

                <!-- 🔥 AHORA ENVÍA EL ID -->
                <button class="btn-eliminar"
                        onclick="eliminarMascota(this, <?php echo $fila['id']; ?>)">
                    Eliminar
                </button>

            </div>
        </div>

        <?php
    }

    mysqli_close($conexion);
}
?>