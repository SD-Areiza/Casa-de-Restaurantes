<?php
session_start();
if (!isset($_SESSION['admin_loggedin']) || !$_SESSION['admin_loggedin']) {
    header("Location: usuario.html?error=acceso_denegado");
    exit();
}
require_once '../config/db_connection.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = intval($_POST['id']);

    // Usar transacción para asegurar integridad: borrar sugerencias y luego usuario
    try {
        if ($mysqli->begin_transaction()) {
            // Borrar sugerencias asociadas al usuario (si existen)
            $stmtSug = $mysqli->prepare("DELETE FROM sugerencias WHERE id_user = ?");
            if ($stmtSug === false) throw new Exception('prepare_sugerencias_failed');
            $stmtSug->bind_param('i', $id);
            if (!$stmtSug->execute()) throw new Exception('execute_sugerencias_failed');
            $stmtSug->close();

            // Borrar usuario
            $stmt = $mysqli->prepare("DELETE FROM usuario WHERE id_user = ?");
            if ($stmt === false) throw new Exception('prepare_usuario_failed');
            $stmt->bind_param('i', $id);
            if (!$stmt->execute()) throw new Exception('execute_usuario_failed');

            // Verificar que un registro fue eliminado (opcional)
            if ($stmt->affected_rows === 0) {
                // usuario no encontrado: rollback
                $stmt->close();
                $mysqli->rollback();
                header("Location: usuarios_admin.php?borrado=notfound");
                exit();
            }

            $stmt->close();
            $mysqli->commit();
            header("Location: usuarios_admin.php?borrado=exitoso");
            exit();
        } else {
            // Si no se pudo iniciar transacción, intentar borrado simple
            $stmtSug = $mysqli->prepare("DELETE FROM sugerencias WHERE id_user = ?");
            $stmtSug->bind_param('i', $id);
            $stmtSug->execute();
            $stmtSug->close();

            $stmt = $mysqli->prepare("DELETE FROM usuario WHERE id_user = ?");
            $stmt->bind_param('i', $id);
            $stmt->execute();
            $stmt->close();
            header("Location: usuarios_admin.php?borrado=exitoso");
            exit();
        }
    } catch (Exception $e) {
        // Intentar rollback si está en transacción
        if ($mysqli->connect_errno === 0) {
            @$mysqli->rollback();
        }
        // Registrar error (si se desea) y redirigir con error
        header("Location: usuarios_admin.php?borrado=error");
        exit();
    }
}
header("Location: usuarios_admin.php?borrado=error");
