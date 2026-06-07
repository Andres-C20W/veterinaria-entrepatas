<?php 
// Obtiene datos enviados desde un formulario mediante POST.
$id_mascota = $_POST['id_mascota'] ?? '';
// Obtiene datos enviados desde un formulario mediante POST.
$motivo = $_POST['motivo'] ?? '';
// Obtiene datos enviados desde un formulario mediante POST.
$doctor = $_POST['doctor'] ?? '';
// Obtiene datos enviados desde un formulario mediante POST.
$dia = $_POST['dia'] ?? '';
// Obtiene datos enviados desde un formulario mediante POST.
$hora = $_POST['hora'] ?? '';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pago Veterinaria</title> 
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body class="bg-info-subtle">

<div class="container mt-5">

    <div class="bg-white p-4 rounded-4 shadow">
        <div class="row g-0">
            <div class="col-md-3">
                <div class="bg-info p-4 rounded-start-4 text-center h-100 d-flex flex-column justify-content-around">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/0/0c/MasterCard_logo.png" class="img-fluid px-2" alt="Mastercard">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/9/98/Visa_Inc._logo_%282005%E2%80%932014%29.svg" class="img-fluid px-2" alt="Visa">
                    <img src="https://brandemia.org/contenido/subidas/2019/04/logo-bbva-960x640.jpg" class="img-fluid px-2" alt="BBVA">
                    <img src="https://marketingperu.beglobal.biz/wp-content/uploads/2024/10/bcp-logo.png" class="img-fluid px-2" alt="BCP">
                </div>
            </div>

            <div class="col-md-9">
                <div class="bg-info p-4 rounded-end-4 h-100">
                    <div class="bg-white rounded-4 p-2 text-center mb-4 shadow-sm">
                        <h1 class="fw-bold text-dark m-0">Actualizar método de pago</h1>
                    </div>

                    <form action="../boleta/boleta.php" method="POST">

                            <input type="hidden" name="id_mascota" value="<?php echo $id_mascota; ?>">
                            <input type="hidden" name="motivo" value="<?php echo $motivo; ?>">
                            <input type="hidden" name="doctor" value="<?php echo $doctor; ?>">
                            <input type="hidden" name="dia" value="<?php echo $dia; ?>">
                            <input type="hidden" name="hora" value="<?php echo $hora; ?>">

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-white fw-bold">Método de pago</label>
                                <select class="form-select border-0 shadow-sm" name="metodo" required>
                                    <option value="" selected disabled>Seleccione...</option>
                                    <option>VISA</option>
                                    <option>MasterCard</option>
                                    <option>BBVA</option>
                                    <option>BCP</option>
                                </select>
                            </div>

                            <div class="col-md-3 mb-3">
                                <label class="form-label text-white fw-bold">Mes</label>
                                <select class="form-select border-0 shadow-sm" name="mes" required>
                                    <?php for($i=1; $i<=12; $i++) printf("<option>%02d</option>", $i); ?>
                                </select>
                            </div>

                            <div class="col-md-3 mb-3">
                                <label class="form-label text-white fw-bold">Año</label>
                                <select class="form-select border-0 shadow-sm" name="anio" required>
                                    <option>2026</option><option>2027</option><option>2028</option><option>2029</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-white fw-bold">Número de tarjeta</label>
                            <input type="text" name="tarjeta" class="form-control border-0 shadow-sm" placeholder="0000 0000 0000 0000" maxlength="19" required> 
                        </div>

                        <h4 class="mt-4 text-white fw-bold border-bottom pb-2 mb-3">Información de facturación</h4>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-white fw-bold">Nombre</label>
                                <input type="text" name="nombre" class="form-control border-0 shadow-sm" placeholder="Tu nombre" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label text-white fw-bold">Apellidos</label>
                                <input type="text" name="apellidos" class="form-control border-0 shadow-sm" placeholder="Tus apellidos" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label text-white fw-bold">Número de cuenta</label>
                            <input type="text" name="cuenta" class="form-control border-0 shadow-sm" placeholder="191-000000-0-00" required>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 rounded-4 fs-2 fw-bold shadow-lg">
                            Confirmar pago
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>