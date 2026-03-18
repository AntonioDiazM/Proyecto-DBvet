import { login } from "./api.js";
import { mostrarMensaje, resetMessaje, mostrarOverlay } from "./ui.js";  

let duracionMensaje = 3000; // Duración por defecto
const form = document.getElementById("logInForm");

form.addEventListener("submit", manejarSubmit);

async function manejarSubmit(event) {

    event.preventDefault();
    resetMessaje();
    
    try {
        const datos = new FormData(form);
        const data = await login(datos);
        procesarRespuesta(data);
    } catch (error) {
        mostrarError(error);
    }

}

function procesarRespuesta(data) {

    mostrarMensaje(data.mensaje, data.ok ? "ok" : "error", duracionMensaje);

    if (data.ok) {
        mostrarOverlay();
        redirigir();
    }

}

function redirigir() {
    setTimeout(() => {
        window.location.href = "pag1.php";
    }, 5000); 
}

function mostrarError() {
    mostrarMensaje("Error en la conexión con el servidor", "error");
}
