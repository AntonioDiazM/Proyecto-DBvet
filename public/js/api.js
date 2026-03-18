export function login(datos) {
    return fetch("../api/auth/login.php", {
        method: "POST",
        body: datos
    })
    .then(res => res.json());
}