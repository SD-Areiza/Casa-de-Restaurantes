<?php

session_start();
require_once '../config/db_connection.php';

if (!isset($_SESSION['loggedin']) && !isset($_SESSION['admin_loggedin'])) {
    header("location: ../../../views/error.php?msg=sugerencia");
    $mysqli->close();
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $comentario = trim($_POST['comentario_sugerencia']);

    if (empty($comentario)) {
        header("location: ../../../views/sugerencias.html?error=comentario_vacio");
        exit();
    }

    $id_user = isset($_SESSION['id_user']) ? $_SESSION['id_user'] : 0;
    $check = $mysqli->prepare("SELECT id_user FROM usuario WHERE id_user = ?");
    $check->bind_param("i", $id_user);
    $check->execute();
    $check->store_result();
    if ($check->num_rows === 0) {
        $check->close();
        header("location: ../../../views/error.php?msg=sugerencia");
        $mysqli->close();
        exit();
    }
    $check->close();

    $sql = "INSERT INTO sugerencias (comentario_sugerencia, id_user) VALUES (?,?)";
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param("si", $comentario, $id_user);

    if ($stmt->execute()) {
        $stmt->close();
        header("location: ../../../views/sugerencias.html?envio=exitoso");
        exit();
    } else {
        $stmt->close();
        header("location: ../../../views/error.php?msg=sugerencia");
        exit();
    }
}
$mysqli->close();
?>