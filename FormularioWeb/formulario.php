<?php
// Inicia o reanuda la sesión del usuario.
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario de Cita Médica en Línea</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../CSS/style.css">
    <link rel="stylesheet" href="../CSS/header.css">
</head>

<body>

<?php
require_once($_SERVER['DOCUMENT_ROOT'] . '/INDEXVETERINARIA/header_modularizado.php');
?>

    <div class="container my-5">
        <div class="row align-items-center">

            <!-- FORMULARIO -->
            <div class="col-md-6">
                <div class="form-container p-4 bg-white rounded shadow-sm">
                    <h2 class="text-center mb-4">FORMULARIO DE CITA MÉDICA EN LÍNEA</h2>

                    <form action="procesar_cita.php" method="POST">

                        <!-- MASCOTAS DEL USUARIO -->
                        <div class="mb-4">
                            <label for="id_mascota" class="form-label fw-bold">Selecciona la mascota:</label>

                            <select class="form-select" id="id_mascota" name="id_mascota" required>
                                <option value="">-- Elige un compañero --</option>

                                <?php
// Evalúa una condición para decidir qué acciones ejecutar.
                                if (isset($_SESSION['id_usuario'])) {

                                    $conexion = mysqli_connect("localhost", "root", "", "veterinaria");

// Evalúa una condición para decidir qué acciones ejecutar.
                                    if ($conexion) {

                                        $id_usuario = $_SESSION['id_usuario'];

                                        // 🔥 SOLO MASCOTAS DEL USUARIO LOGUEADO
// Consulta SQL utilizada para interactuar con la base de datos.
                                        $consulta = "SELECT id, nombre FROM mascotas WHERE id_usuario = $id_usuario";

                                        $resultado = mysqli_query($conexion, $consulta);

// Recorre datos mientras la condición sea verdadera.
                                        while ($fila = mysqli_fetch_assoc($resultado)) {
                                            echo "<option value='" . $fila['id'] . "'>" . $fila['nombre'] . "</option>";
                                        }

                                        mysqli_close($conexion);
                                    }
                                }
                                ?>
                            </select>
                        </div>

                        <!-- MOTIVO -->
                        <div class="mb-4">
                            <label for="motivo" class="form-label fw-bold">Motivo de la consulta</label>

                            <select class="form-select" id="motivo" name="motivo" required>
                                <option value="">-- Selecciona el motivo --</option>
                                <option value="Revision General">Revisión General</option>
                                <option value="Vacunacion">Vacunación / Desparasitación</option>
                                <option value="Cirugia">Cirugía / Esterilización</option>
                                <option value="Urgencia">Urgencia Médica</option>
                            </select>
                        </div>

                        <!-- BOTÓN -->
                        <div class="text-center mt-5">
                            <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">
                                Siguiente: Seleccionar Horario
                            </button>
                        </div>

                    </form>
                </div>
            </div>

            <!-- IMAGEN -->
            <div class="col-md-6 image-container">
                <div class="border p-3 rounded-4 bg-light text-center">
                    <img src="perro.jpg" alt="Perro y Gato" class="img-fluid rounded-4">
                    <h2 class="mt-3 fs-4 text-secondary">
                        "Ser veterinario es amar la vida en todas sus formas"
                    </h2>
                </div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>