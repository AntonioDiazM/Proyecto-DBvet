<?php
header("Content-Type: application/json");

session_start();

// Datos de conexión
$servername = "localhost";
$dbuser = "root";
$dbpass = "";
$dbname = "dbvet";

// Conexión con la base de datos 
$conn = new mysqli($servername, $dbuser, $dbpass, $dbname, 3366);

$dni = $_POST['dni'] ?? '';
$contrasena = $_POST['contrasena'] ?? '';

if (empty($dni)) {
    echo json_encode([ 
        "ok" => false, 
        "mensaje" => "El DNI no fue proporcionado"]);
    exit;
}

$stmt = $conn ->prepare("SELECT * FROM usuarios WHERE dni = ?");
$stmt ->bind_param("s", $dni);
$stmt ->execute();
$result = $stmt ->get_result();

if ($result ->num_rows === 0) {
    echo json_encode([ 
        "ok" => false,
        "mensaje" => "Usuario no encontrado"]);
    exit;
} 

$usuario = $result->fetch_assoc();
$stmt->close();

$hashGuardado = $usuario['Contraseña'] ?? '';

if (password_verify($contrasena, $hashGuardado)) {

    $_SESSION['usuario_dni'] = $usuario['dni'];
    $_SESSION['usuario_nombre'] = $usuario['nombre'];
  
    echo json_encode([ 
        "ok" => true, 
        "mensaje" => "Usuario autenticado correctamente"
    ]);
    exit;

} else {
    echo json_encode([ 
        "ok" => false, 
        "mensaje" => "Contraseña o usuario incorrectos"
    ]);
    exit;
}  
