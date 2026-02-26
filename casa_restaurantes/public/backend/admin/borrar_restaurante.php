<?php
session_start();
if (!isset($_SESSION['admin_loggedin']) || !$_SESSION['admin_loggedin']) {
    header("Location: ../../../views/error.php?msg=admin");
    exit();
}
require_once '../config/db_connection.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_rest'])) {
    $id = intval($_POST['id_rest']);
    $sql = "DELETE FROM restaurante WHERE id_rest = ?";
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param('i', $id);
    if ($stmt->execute()) {
        header("Location: ../../../views/admin.php?borrado=exitoso");
    } else {
        header("Location: ../../../views/admin.php?borrado=error");
    }
    $stmt->close();
} else {
    header("Location: ../../../views/admin.php?borrado=error");
}
$mysqli->close();
?>
