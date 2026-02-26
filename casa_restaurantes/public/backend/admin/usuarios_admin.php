<?php
session_start();
if (!isset($_SESSION['admin_loggedin']) || !$_SESSION['admin_loggedin']) {
    header("Location: usuario.html?error=acceso_denegado");
    exit();
}
require_once '../config/db_connection.php';
$usuarios = $mysqli->query("SELECT * FROM usuario");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Administrar Usuarios</title>
    <link rel="stylesheet" href="../../css/admin_menu.css">
    <link rel="stylesheet" href="../../css/admin.css">
</head>
<body>
    <?php include 'menu_admin.php'; ?>
    <div class="admin-container" style="margin-left:240px;">
        <h2>Usuarios registrados</h2>
        <table>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Correo</th>
                <th>Acciones</th>
            </tr>
            <?php while($u = $usuarios->fetch_assoc()): ?>
            <tr>
                <td><?= $u['id_user'] ?></td>
                <td><?= htmlspecialchars($u['nom_user']) ?></td>
                <td><?= htmlspecialchars($u['correo_user']) ?></td>
                <td>
                    <form action="editar_usuario.php" method="GET" style="display:inline;">
                        <input type="hidden" name="id" value="<?= $u['id_user'] ?>">
                        <button type="submit">Editar</button>
                    </form>
                    <form action="borrar_usuario.php" method="POST" style="display:inline;" onsubmit="return confirm('¿Seguro que deseas borrar este usuario?');">
                        <input type="hidden" name="id" value="<?= $u['id_user'] ?>">
                        <button type="submit">Borrar</button>
                    </form>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
</body>
</html>
