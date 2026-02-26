<?php

require_once '../config/db_connection.php';

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom_user = trim($_POST['nom_user']);
    $correo_user = trim($_POST['correo_user']);
    $clave_user = $_POST['clave_user'];

    if (empty($nom_user) ||
        empty($correo_user) ||
        empty($clave_user)) {
        header("Location: ../../../views/error.php?msg=registro");
        exit();
    } else {
        $sql = "SELECT id_user FROM usuario WHERE correo_user =?";
        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param("s", $correo_user);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            header("Location: ../../../views/error.php?msg=registro");
            exit();
        } else {
            $hashed_password = password_hash($clave_user, PASSWORD_DEFAULT);

            $sql_insert = "INSERT INTO usuario (nom_user, correo_user, clave_user, es_admin) VALUES (?,?,?,0)";
            $stmt_insert = $mysqli->prepare($sql_insert);
            if ($stmt_insert === false) {
                header("Location: ../../../views/error.php?msg=registro");
                exit();
            } else {
                $stmt_insert->bind_param("sss", $nom_user, $correo_user, $hashed_password);
                if ($stmt_insert->execute()) {

                    $_SESSION['flash_registrook'] = true;
                    header("Location: ../../../views/crear_usuario.php");
                    exit();
                } else {
                    header("Location: ../../../views/error.php?msg=registro");
                    exit();
                }
            }
        }
    }
}
$mysqli->close();
?>