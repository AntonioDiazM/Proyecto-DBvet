
document.addEventListener("DOMContentLoaded", () => {

    fetch("../api/auth/checksession.php")
        .then(response => response.json())
        .then(data => {
            if (!data.ok) {
                window.location.href = "index.html";
            }
        })
        .catch(err => {
            console.error("Error al verificar la sesión:", err);
            window.location.href = "index.html";
        });
});