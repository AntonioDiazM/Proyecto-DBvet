
const logoutBtn = document.getElementById("logout-button");

logoutBtn.addEventListener("click", () => {

    fetch("../api/auth/logout.php") 
    
    .then(response => response.json())
    .then(data => {
        if (data.ok) {
            window.location.href = "index.html";
        }
    })
    
    .catch(err => {
        alert("Error al cerrar sesión.", err);
    });

});
