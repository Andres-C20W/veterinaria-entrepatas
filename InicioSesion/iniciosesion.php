<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Inicia Sesión - Entrepatas</title>
    <link rel="stylesheet" href="../CSS/header.css">
</head>
<body class="bg-light">

<?php
require_once($_SERVER['DOCUMENT_ROOT'] . '/INDEXVETERINARIA/header_modularizado.php');
?>

<div class="container d-flex justify-content-center align-items-center vh-100">
    <div class="card shadow p-5" style="width: 500px; border-radius:20px;">
        <h1 class="text-center mb-4">Entrepatas</h1>

        <form method="POST">

            <!-- Nombre -->
            <div class="mb-3">
                <label class="form-label">Nombre</label>
                <input type="text" name="nombre" class="form-control" required>
            </div>

            <!-- DNI -->
            <div class="mb-3">
                <label class="form-label">DNI</label>
                <input
                    type="text"
                    name="dni"
                    class="form-control"
                    maxlength="8"
                    pattern="[0-9]{8}"
                    oninput="this.value=this.value.replace(/[^0-9]/g,'')"
// Incluye dependencias o archivos necesarios para el funcionamiento.
                    required>
            </div>

            <!-- Teléfono -->
            <div class="mb-3">
                <label class="form-label">Teléfono</label>
                <input
                    type="text"
                    name="telefono"
                    class="form-control"
                    maxlength="9"
                    pattern="[0-9]{9}"
                    oninput="this.value=this.value.replace(/[^0-9]/g,'')"
// Incluye dependencias o archivos necesarios para el funcionamiento.
                    required>
            </div>

            <!-- Correo -->
            <div class="mb-3">
                <label class="form-label">Correo electrónico</label>
                <input type="email" name="correo" class="form-control" required>
            </div>

            <!-- Contraseña -->
            <div class="mb-4">
                <label class="form-label">Contraseña</label>
                <input type="password" name="contraseña" class="form-control" required>
            </div>

            <!-- Botones -->
            <div class="d-flex justify-content-between">
                <button type="submit" formaction="iniciar.php" class="btn btn-warning w-50 me-2">
                    Iniciar sesión
                </button>

                <button type="submit" formaction="registrar.php" class="btn btn-primary w-50">
                    Registrarse
                </button>
            </div>

        </form>
    </div>
</div>

</body>
</html>