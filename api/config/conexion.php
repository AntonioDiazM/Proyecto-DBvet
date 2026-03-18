<?php
$servername = "localhost";
$dbuser = "root";
$dbpass = "";
$dbname = "dbvet";

$conn = new mysqli($servername, $dbuser, $dbpass, $dbname, 3366);

if ($conn->connect_error) {
    echo json_encode([
        "ok" => false,
        "mensaje" => "Error de conexión"
    ]);
    exit;
}