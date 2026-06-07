<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<header class="header">
    <div class="container">

        <div class="logo">
            <p>VETERINARIA</p>
            <h1>ENTREPATAS</h1>
        </div>

        <nav class="nav">

            <a href="/INDEXVETERINARIA/veterinaria.php">
                Inicio
            </a>

            <a href="/INDEXVETERINARIA/FormularioWeb/formulario.php">
                Reservar
            </a>

            <div class="dropdown">

                <?php if(isset($_SESSION['variable'])): ?>

                    <a href="/INDEXVETERINARIA/InicioSesion/iniciosesion.php">
                        👤 <?php echo $_SESSION['variable']; ?> ▾
                    </a>

                <?php else: ?>

                    <a href="/INDEXVETERINARIA/InicioSesion/iniciosesion.php">
                        Mi Cuenta ▾
                    </a>

                <?php endif; ?>

                <div class="dropdown-content">

                    <a href="/INDEXVETERINARIA/InicioSesion/cerrar_sesion.php">
                        Cerrar Sesión
                    </a>

                    <a href="/INDEXVETERINARIA/MisMascotas/mascotas.php">
                        Mis mascotas
                    </a>

                </div>

            </div>

        </nav>

    </div>
</header>