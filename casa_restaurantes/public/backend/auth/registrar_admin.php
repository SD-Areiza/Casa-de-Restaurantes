<?php
require_once '../config/db_connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom_admin = trim($_POST['nom_user']);
    $correo_admin = trim($_POST['correo_user']);
    $clave_admin = $_POST['clave_user'];

    if (empty($nom_admin) || empty($correo_admin) || empty($clave_admin)) {
    header("location: ../../../views/error.php?msg=registro");
        exit();
    }

    $sql = "SELECT id_admin FROM admin WHERE correo_admin =?";
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param("s", $correo_admin);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->close();
    header("location: ../../../views/error.php?msg=registro");
        exit();
    } else {
        $hashed_password = password_hash($clave_admin, PASSWORD_DEFAULT);
        $sql_insert = "INSERT INTO admin (nom_admin, correo_admin, clave_admin) VALUES (?,?,?)";
        $stmt_insert = $mysqli->prepare($sql_insert);
        if ($stmt_insert === false) {
            header("location: ../../../views/error.php?msg=registro");
            exit();
        }
        $stmt_insert->bind_param("sss", $nom_admin, $correo_admin, $hashed_password);
        if ($stmt_insert->execute()) {
            session_start();
            $_SESSION['loggedin'] = true;
            $_SESSION['id_admin'] = $mysqli->insert_id;
            $_SESSION['nom_admin'] = $nom_admin;
            $_SESSION['correo_admin'] = $correo_admin;
            $_SESSION['es_admin'] = 1;
            $stmt_insert->close();
            header("location: ../../../views/admin.php?registro=admin");
            exit();
        } else {
            $stmt_insert->close();
            header("location: ../../../views/error.php?msg=registro");
            exit();
        }
    }
}
$mysqli->close();
?>
