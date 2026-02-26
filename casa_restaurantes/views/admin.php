<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de Administración</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../public/css/admin.css">
    <link rel="stylesheet" href="../public/css/admin_menu.css">
</head>
<body>
    <?php 
    session_start();
    if (!isset($_SESSION['admin_loggedin']) || !$_SESSION['admin_loggedin']) {
        header("Location: usuario.html?error=acceso_denegado");
        exit();
    }
    ?>

    <?php include '../public/backend/admin/menu_admin.php'; ?>
    <div class="admin-container" style="margin-left:240px;">
        <h2>Panel de Administración de Restaurantes</h2>
        <p>Bienvenido, solo los administradores pueden ver y editar esta sección.</p>

        <h3>Agregar Restaurante</h3>
        <form action="../public/backend/admin/agregar_restaurante.php" method="POST" enctype="multipart/form-data">
            <input type="text" name="nom_rest" placeholder="Nombre del restaurante" required>
            <input type="text" name="direc_rest" placeholder="Dirección" required>
            <input type="text" name="num_rest" placeholder="Teléfono" required>
            <input type="file" name="foto" accept="image/*" required>
            <button type="submit">Agregar</button>
        </form>

        <h3>Restaurantes Registrados</h3>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Dirección</th>
                    <th>Teléfono</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php
                require_once '../public/backend/config/db_connection.php';
                $sql = "SELECT id_rest, nom_rest, direc_rest, num_rest, foto FROM restaurante";
                $result = $mysqli->query($sql);
                while ($result && $row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['id_rest']); ?></td>
                        <td><?php echo htmlspecialchars($row['nom_rest']); ?></td>
                        <td><?php echo htmlspecialchars($row['direc_rest']); ?></td>
                        <td><?php echo htmlspecialchars($row['num_rest']); ?></td>
                        <td>
                            <form action="../public/backend/admin/editar_restaurante.php" method="POST" style="display:inline;">
                                <input type="hidden" name="id_rest" value="<?php echo htmlspecialchars($row['id_rest']); ?>">
                                <button type="submit">Editar</button>
                            </form>
                            <form action="../public/backend/admin/borrar_restaurante.php" method="POST" style="display:inline;" onsubmit="return confirm('¿Seguro que deseas borrar este restaurante?')">
                                <input type="hidden" name="id_rest" value="<?php echo htmlspecialchars($row['id_rest']); ?>">
                                <button type="submit">Borrar</button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; $mysqli->close(); ?>
            </tbody>
        </table>
    </div>
</body>
</html>
