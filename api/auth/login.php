<?php
header("Content-Type: application/json");

session_start();

require "../config/conexion.php";

$dni = $_POST['dni'] ?? '';
$password = $_POST['password'] ?? '';

if (!$dni || !$password) {
    echo json_encode([
        "ok" => false,
        "mensaje" => "Datos incompletos"
    ]);
    exit;
}

$stmt = $conn->prepare("SELECT * FROM usuarios WHERE dni = ?");
$stmt->bind_param("s", $dni);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode([
        "ok" => false,
        "mensaje" => "Usuario no encontrado"
    ]);
    exit;
}

$usuario = $result->fetch_assoc();

if (!password_verify($password, $usuario['Contraseña'])) {
    echo json_encode([
        "ok" => false,
        "mensaje" => "Contraseña incorrecta"
    ]);
    exit;
}

$_SESSION['usuario'] = $usuario['dni'];

echo json_encode([
    "ok" => true,
    "mensaje" => "Login exitoso"
]);
exit;