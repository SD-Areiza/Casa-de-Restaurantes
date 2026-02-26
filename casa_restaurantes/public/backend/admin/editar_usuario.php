<?php
session_start();
if (!isset($_SESSION['admin_loggedin']) || !$_SESSION['admin_loggedin']) {
    header("Location: usuario.html?error=acceso_denegado");
    exit();
}
require_once '../config/db_connection.php';
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $res = $mysqli->query("SELECT * FROM usuario WHERE id_user=$id");
    if ($u = $res->fetch_assoc()) {
        ?>
        <!DOCTYPE html>
        <html lang="es">
        <head>
            <meta charset="UTF-8">
            <title>Editar Usuario</title>
            <link rel="stylesheet" href="../../css/admin_menu.css">
            <link rel="stylesheet" href="../../css/editar_restaurante.css">
        </head>
        <body>
            <?php include 'menu_admin.php'; ?>
            <div class="editar-rest-container" style="margin-left:240px;">
                <h2>Editar Usuario</h2>
                <form action="editar_usuario.php" method="POST">
                    <input type="hidden" name="id" value="<?= $u['id_user'] ?>">
                    <label>Nombre:</label>
                    <input type="text" name="nom_user" value="<?= htmlspecialchars($u['nom_user']) ?>" required>
                    <label>Correo:</label>
                    <input type="text" name="correo_user" value="<?= htmlspecialchars($u['correo_user']) ?>" required>
                    <button type="submit">Guardar Cambios</button>
                </form>
            </div>
        </body>
        </html>
        <?php
        exit();
    }
}
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['id'], $_POST['nom_user'], $_POST['correo_user'])) {
    $id = intval($_POST['id']);
    $nombre = trim($_POST['nom_user']);
    $correo = trim($_POST['correo_user']);
    $stmt = $mysqli->prepare("UPDATE usuario SET nom_user=?, correo_user=? WHERE id_user=?");
    $stmt->bind_param('ssi', $nombre, $correo, $id);
    $stmt->execute();
    header("Location: usuarios_admin.php?editado=exitoso");
    exit();
}
header("Location: usuarios_admin.php?editado=error");
