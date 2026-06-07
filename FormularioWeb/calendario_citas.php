<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Calendario Veterinaria</title>
<link rel="stylesheet" href="../CSS/calendario.css">
</head>
<body>

<div class="contenedor">

    <div class="calendario">

        <h1>Mayo 2026</h1>

        <div class="dias">

            <div>Dom</div>
            <div>Lun</div>
            <div>Mar</div>
            <div>Mié</div>
            <div>Jue</div>
            <div>Vie</div>
            <div>Sáb</div>

            <?php

            for($i=1; $i<=31; $i++){

                echo "
                <div class='dia'
                     onclick='seleccionarDia($i,this)'>
                    $i
                </div>
                ";
            }

            ?>

        </div>

    </div>

    <div class="panel">

        <h2>Doctores Disponibles</h2>

        <div class="doctor">
            Dra. Amelia Brown
        </div>

        <div class="doctor">
            Dr. Carlos Pérez
        </div>

        <div class="doctor">
            Dra. María López
        </div>

        <hr>

        <div id="info">

            <h2>Disponibilidad</h2>

            Selecciona un doctor y un día

        </div>

        <button class="btn-continuar">
            Continuar
        </button>

    </div>

</div>

<?php

$id_mascota = $_GET['id_mascota'] ?? '';
$motivo = $_GET['motivo'] ?? '';

?>

<script>

// =====================================
// CRONOGRAMA DE CADA DOCTOR
// =====================================

const doctores = {

    "Dra. Amelia Brown": {

        diasNoDisponibles: [1,7,12,18,22,26],

        horarios: [
            "07:00 AM",
            "09:00 AM",
            "10:00 AM",
            "04:00 PM"
        ]

    },

    "Dr. Carlos Pérez": {

        diasNoDisponibles: [5,10,15,20,25],

        horarios: [
            "08:00 AM",
            "11:00 AM",
            "01:00 PM",
            "05:00 PM"
        ]

    },

    "Dra. María López": {

        diasNoDisponibles: [2,8,14,21,28],

        horarios: [
            "07:30 AM",
            "09:30 AM",
            "02:00 PM",
            "03:30 PM"
        ]

    }

};

let doctorSeleccionado = "";
let horaSeleccionada = "";
let diaSeleccionado = "";


// =====================================
// ACTUALIZAR CALENDARIO
// =====================================

function actualizarCalendario(){

    document.querySelectorAll(".dia").forEach(dia => {

        dia.classList.remove("no-disponible");
        dia.classList.remove("seleccionado");

        let numeroDia = parseInt(dia.innerText);

        if(
            doctores[doctorSeleccionado]
            .diasNoDisponibles
            .includes(numeroDia)
        ){
            dia.classList.add("no-disponible");
        }

    });

    diaSeleccionado = "";
    horaSeleccionada = "";

    document.getElementById("info").innerHTML = `
        <h2>Disponibilidad</h2>
        Selecciona un día
    `;
}


// =====================================
// SELECCIONAR DOCTOR
// =====================================

document.querySelectorAll(".doctor").forEach(doctor => {

    doctor.addEventListener("click", function(){

        document.querySelectorAll(".doctor").forEach(d => {
            d.classList.remove("seleccionado");
        });

        this.classList.add("seleccionado");

        doctorSeleccionado = this.innerText.trim();

        console.log("Doctor:", doctorSeleccionado);

        actualizarCalendario();

    });

});


// =====================================
// SELECCIONAR DIA
// =====================================

function seleccionarDia(dia, elemento){

    let info = document.getElementById("info");

    if(doctorSeleccionado === ""){
        alert("Selecciona primero un doctor");
        return;
    }

    diaSeleccionado = dia;

    document.querySelectorAll(".dia").forEach(d => {
        d.classList.remove("seleccionado");
    });

    elemento.classList.add("seleccionado");

    // Día no disponible
    if(elemento.classList.contains("no-disponible")){

        info.innerHTML = `
            <h3 style="color:red;">
                No hay disponibilidad
            </h3>
        `;

        horaSeleccionada = "";

        return;
    }

    let horarios =
        doctores[doctorSeleccionado].horarios;

    let htmlHorarios = "";

    horarios.forEach(hora => {

        htmlHorarios += `
            <div class="hora"
                 onclick="seleccionarHora(this)">
                ${hora}
            </div>
        `;

    });

    info.innerHTML = `
        <h3>Día seleccionado: ${dia}</h3>

        <h4>Horarios disponibles</h4>

        ${htmlHorarios}
    `;
}


// =====================================
// SELECCIONAR HORA
// =====================================

function seleccionarHora(elemento){

    document.querySelectorAll(".hora").forEach(h => {
        h.classList.remove("seleccionado");
    });

    elemento.classList.add("seleccionado");

    horaSeleccionada = elemento.innerText.trim();

    console.log("Hora:", horaSeleccionada);

}


// =====================================
// BOTÓN CONTINUAR
// =====================================

document.querySelector(".btn-continuar")
.addEventListener("click", function(){

    if(doctorSeleccionado == ""){
        alert("Selecciona un doctor");
        return;
    }

    if(diaSeleccionado == ""){
        alert("Selecciona un día");
        return;
    }

    if(horaSeleccionada == ""){
        alert("Selecciona una hora");
        return;
    }

    window.location.href =
    "resumen_cita.php?id_mascota=<?php echo $id_mascota; ?>" +
    "&motivo=<?php echo urlencode($motivo); ?>" +
    "&doctor=" + encodeURIComponent(doctorSeleccionado) +
    "&dia=" + encodeURIComponent(diaSeleccionado) +
    "&hora=" + encodeURIComponent(horaSeleccionada);

});

</script>

</body>
</html>