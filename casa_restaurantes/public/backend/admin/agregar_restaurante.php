<?php
session_start();
if (!isset($_SESSION['admin_loggedin']) || !$_SESSION['admin_loggedin']) {
    header("Location: ../../../views/error.php?msg=admin");
    exit();
}
require_once '../config/db_connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom_rest = trim($_POST['nom_rest']);
    $direc_rest = trim($_POST['direc_rest']);
    $num_rest = trim($_POST['num_rest']);
    $foto = $_FILES['foto'];
    $nombre_archivo = '';
    $errores = [];

    if ($foto['error'] === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($foto['name'], PATHINFO_EXTENSION));
        $permitidas = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        if (in_array($ext, $permitidas)) {
            $nombre_archivo = uniqid('rest_') . '.' . $ext;
            $ruta_destino = '../../../public/img/' . $nombre_archivo;
            if (!move_uploaded_file($foto['tmp_name'], $ruta_destino)) {
                $errores[] = 'Error al guardar la imagen.';
            }
        } else {
            $errores[] = 'Formato de imagen no permitido.';
        }
    } else {
        $errores[] = 'Error al subir la imagen.';
    }

    if (empty($errores)) {
        $sql = "INSERT INTO restaurante (nom_rest, direc_rest, num_rest, foto) VALUES (?, ?, ?, ?)";
        $stmt = $mysqli->prepare($sql);
        if ($stmt) {
            $stmt->bind_param('ssss', $nom_rest, $direc_rest, $num_rest, $nombre_archivo);
            if ($stmt->execute()) {
                header('Location: ../../../views/admin.php?agregado=exitoso');
                exit();
            } else {
                $errores[] = 'Error al guardar en la base de datos.';
            }
            $stmt->close();
        } else {
            $errores[] = 'Error en la consulta SQL.';
        }
    }
    $msg = urlencode(implode(' ', $errores));
    header('Location: ../../../views/admin.php?error=' . $msg);
    exit();
}
$mysqli->close();
?>
