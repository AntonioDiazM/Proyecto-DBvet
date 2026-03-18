const mensaje = document.getElementById("mensaje");
const overlay = document.querySelector(".overlay");

export function mostrarOverlay() {
    overlay.style.display = "flex";
    overlay.style.opacity = "1";
    overlay.offsetHeight; // forzar reflow
    overlay.classList.add("visible");
}

export function resetMessaje() {
    mensaje.style.display = "none";
    mensaje.className = "mensaje";
}

let temporizador = null;

export function mostrarMensaje(mensajeTexto, tipo, duracion) {

    mensaje.textContent = mensajeTexto;
    mensaje.style.display = "block";
    mensaje.offsetHeight; // forzar reflow
    mensaje.classList.remove("ok", "error", "visible");
    mensaje.classList.add("visible", tipo);


    // Reiniciar reloj si ya hay uno activo
    if (temporizador) {
        clearTimeout(temporizador);
    }

    temporizador = setTimeout(() => {
        ocultarMensaje();
    }, duracion);

}

function ocultarMensaje() {
    mensaje.classList.remove("visible");
    setTimeout(() => {
        mensaje.style.display = "none";
    }, 500); // Añadir un pequeño retraso para asegurar la transición visual
}