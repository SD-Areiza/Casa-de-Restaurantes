<?php
$msg = isset($_GET['msg']) ? $_GET['msg'] : 'error';
$mensaje = 'Ha ocurrido un error.';
switch($msg) {
    case 'login':
        $mensaje = 'Error al iniciar sesión. Usuario o contraseña incorrectos.';
        break;
    case 'registro':
        $mensaje = 'Error al crear la cuenta. El correo ya está registrado o los datos son inválidos.';
        break;
    case 'sugerencia':
        $mensaje = 'Debes iniciar sesión para enviar una sugerencia.';
        break;
    case 'admin':
        $mensaje = 'Acceso denegado. No tienes permisos de administrador.';
        break;
    case 'nologin':
        $mensaje = 'No hay sesión activa que cerrar.';
        break;
    default:
        $mensaje = 'Ha ocurrido un error.';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Error</title>
    <link rel="stylesheet" href="../public/css/error.css">
</head>
<body>
    <div class="error-container">
        <h2>Error</h2>
        <p><?= htmlspecialchars($mensaje) ?></p>
    <a href="index.html"><button>Ir al inicio</button></a>
    </div>
</body>
</html>
