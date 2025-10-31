<?php
header('Content-Type: application/json');

// Cargar usuarios existentes
$usuariosFile = 'usuarios.json';
$usuarios = json_decode(file_get_contents($usuariosFile), true);

// Obtener datos del cuerpo JSON
$data = json_decode(file_get_contents('php://input'), true);
$usuario = $data['usuario'] ?? '';
$contrasena = $data['contrasena'] ?? '';

// Validar campos
if (empty($usuario) || empty($contrasena)) {
    echo json_encode(['error' => 'Usuario y contraseña son requeridos']);
    exit;
}

// Verificar si el usuario ya existe
foreach ($usuarios as $u) {
    if ($u['usuario'] === $usuario) {
        echo json_encode(['error' => 'El usuario ya existe']);
        exit;
    }
}

// Agregar nuevo usuario
$usuarios[] = ['usuario' => $usuario, 'contrasena' => $contrasena];
file_put_contents($usuariosFile, json_encode($usuarios, JSON_PRETTY_PRINT));

echo json_encode(['mensaje' => 'Registro exitoso', 'usuario' => $usuario]);
?>
