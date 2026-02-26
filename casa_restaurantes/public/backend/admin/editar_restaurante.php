<?php
session_start();
if (!isset($_SESSION['admin_loggedin']) || !$_SESSION['admin_loggedin']) {
    header("Location: ../../../views/error.php?msg=admin");
    exit();
}
require_once '../config/db_connection.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_rest'])) {
    $id = intval($_POST['id_rest']);
    if (isset($_POST['nom_rest'], $_POST['direc_rest'], $_POST['num_rest'])) {
        $nom_rest = trim($_POST['nom_rest']);
        $direc_rest = trim($_POST['direc_rest']);
        $num_rest = trim($_POST['num_rest']);
        $foto = $_FILES['foto'] ?? null;
        $nombre_archivo = null;
        if ($foto && $foto['error'] === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo($foto['name'], PATHINFO_EXTENSION));
            $permitidas = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            if (in_array($ext, $permitidas)) {
                $nombre_archivo = uniqid('rest_') . '.' . $ext;
                $ruta_destino = '../../../public/img/' . $nombre_archivo;
                move_uploaded_file($foto['tmp_name'], $ruta_destino);
            }
        }
        if ($nombre_archivo) {
            $sql = "UPDATE restaurante SET nom_rest=?, direc_rest=?, num_rest=?, foto=? WHERE id_rest=?";
            $stmt = $mysqli->prepare($sql);
            $stmt->bind_param('ssssi', $nom_rest, $direc_rest, $num_rest, $nombre_archivo, $id);
        } else {
            $sql = "UPDATE restaurante SET nom_rest=?, direc_rest=?, num_rest=? WHERE id_rest=?";
            $stmt = $mysqli->prepare($sql);
            $stmt->bind_param('sssi', $nom_rest, $direc_rest, $num_rest, $id);
        }
        if ($stmt->execute()) {
            header("Location: ../../../views/admin.php?editado=exitoso");
        } else {
            header("Location: ../../../views/admin.php?editado=error");
        }
        $stmt->close();
    } else {
        $sql = "SELECT * FROM restaurante WHERE id_rest=?";
        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($row = $result->fetch_assoc()) {
            ?>
            <!DOCTYPE html>
            <html lang="es">
            <head>
                <meta charset="UTF-8">
                <title>Editar Restaurante</title>
                <link rel="stylesheet" href="../../../public/css/editar_restaurante.css">
            </head>
            <body>
                <div class="editar-rest-container">
                    <h2>Editar Restaurante</h2>
                    <form action="editar_restaurante.php" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="id_rest" value="<?php echo $row['id_rest']; ?>">
                        <label>Nombre:</label>
                        <input type="text" name="nom_rest" value="<?php echo htmlspecialchars($row['nom_rest']); ?>" required>
                        <label>Dirección:</label>
                        <input type="text" name="direc_rest" value="<?php echo htmlspecialchars($row['direc_rest']); ?>" required>
                        <label>Teléfono:</label>
                        <input type="text" name="num_rest" value="<?php echo htmlspecialchars($row['num_rest']); ?>" required>
                        <label>Foto actual:</label><br>
                        <?php if (!empty($row['foto'])): ?>
                            <img src="../../../public/img/<?php echo htmlspecialchars($row['foto']); ?>" alt="Foto actual" style="max-width:120px;max-height:80px;margin-bottom:10px;">
                        <?php else: ?>
                            <span>No hay foto</span>
                        <?php endif; ?><br>
                        <label>Nueva foto (opcional):</label>
                        <input type="file" name="foto" accept="image/*">
                        <button type="submit">Guardar Cambios</button>
                    </form>
                </div>
            </body>
            </html>
            <?php
        } else {
            header("Location: ../../../views/admin.php?editado=error");
        }
        $stmt->close();
    }
} else {
    header("Location: ../../../views/admin.html?editado=error");
}
$mysqli->close();
?>
