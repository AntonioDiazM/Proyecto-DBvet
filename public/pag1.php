<?php
    session_start();
    if(!isset($_SESSION['usuario'])) {
        header("Location: index.html");
        exit();
    }
?>
<!DOCTYPE html>
<html lang="es">

    <head>
        <title>DBVET</title>
        <meta charset = 'UTF8'>
        <link rel="stylesheet" href="css/estilos.css" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    </head>

    <body id="bg-web">
    
        <section class="encabezado">

            <section id="redirecciones">
                
                <a href="index.html">
                    <img src="img/logo.png" class="logo" id="imagenDBVet"/>
                </a>
                
                <a class="redireccionesEncabezado" href="consultarHistorial.html"><button class="header-button" id="redirection-button"><i class="fa-solid fa-magnifying-glass"></i> Consultar historial </button></a>
                <a class="redireccionesEncabezado" href="subirDatos.html"><button class="header-button" id="redirection-button"><i class="fa-solid fa-calendar-check"></i> Agendar cita </button></a>
                <a class="redireccionesEncabezado" href="crearMascota.html"><button class="header-button" id="redirection-button"><i class="fa-solid fa-house-chimney-medical"></i> Crear paciente </button></a>

            </section>

            <button id="logout-button" class="header-button"> Cerrar sesión </button>
            
        </section>
        
        <footer> 
            <div id="final">
                <p>Copyright &copy 2026 </p>
                <p> | </p>
                <a id="contact" href="https://www.youtube.com/watch?v=dQw4w9WgXcQ&list=RDdQw4w9WgXcQ&start_radio=1"> Contáctanos </a>
            </div>
        </footer>
    </body>
    <script src="js/checkSession.js"></script>
    <script src="js/logout.js"></script>

</html>