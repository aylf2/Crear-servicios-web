<?php
header('Content-Type: application/json');

// Cargar usuarios existentes
$usuariosFile = 'usuarios.json';
$usuarios = json_decode(file_get_contents($usuariosFile), true);

// Obtener datos del cuerpo JSON
$data = json_decode(file_get_contents('php://input'), true);
$usuario = $data['usuario'] ?? '';
$contrasena = $data['contrasena'] ?? '';

// Validar autenticación
foreach ($usuarios as $u) {
    if ($u['usuario'] === $usuario && $u['contrasena'] === $contrasena) {
        echo json_encode(['mensaje' => 'Autenticación satisfactoria']);
        exit;
    }
}

echo json_encode(['error' => 'Usuario o contraseña incorrectos']);
?>
