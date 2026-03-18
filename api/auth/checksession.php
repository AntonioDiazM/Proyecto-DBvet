<?php

session_start();

if (!isset($_SESSION['usuario'])) {
    echo json_encode([
        "ok" => false,
        "mensaje" => "No hay sesión activa"
    ]);
    exit;
} else {
    echo json_encode([
        "ok" => true,
        "mensaje" => "Sesión activa",
        "usuario" => $_SESSION['usuario']
    ]);
    exit;
}

?>