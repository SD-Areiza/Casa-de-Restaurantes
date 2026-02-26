
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once '../config/db_connection.php';


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $correo_user = trim($_POST['correo_user']);
    $clave_user = $_POST['clave_user'];


    if (empty($correo_user) || empty($clave_user)) {
        header("location: ../../../views/error.php?msg=login");
        exit();
    }

    if (isset($_POST['admin_login']) && $_POST['admin_login'] === '1') {
        $sql_admin = "SELECT id_admin, nom_admin, clave_admin FROM admin WHERE correo_admin = ?";
        $stmt_admin = $mysqli->prepare($sql_admin);
        $stmt_admin->bind_param("s", $correo_user);
        $stmt_admin->execute();
        $result_admin = $stmt_admin->get_result();
        if ($result_admin->num_rows == 1) {
            $admin = $result_admin->fetch_assoc();
            if (password_verify($clave_user, $admin['clave_admin'])) {
                $_SESSION['admin_loggedin'] = true;
                $_SESSION['id_admin'] = $admin['id_admin'];
                $_SESSION['nom_admin'] = $admin['nom_admin'];
                $stmt_admin->close();
                header("location: ../../../views/admin.php");
                exit();
            } else {
                $stmt_admin->close();
                header("location: ../../../views/error.php?msg=login");
                exit();
            }
        } else {
            $stmt_admin->close();
            header("location: ../../../views/error.php?msg=login");
            exit();
        }
    } else {
        $sql = "SELECT id_user, nom_user, clave_user FROM usuario WHERE correo_user =?";
        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param("s", $correo_user);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows == 1) {
            $user = $result->fetch_assoc();
            if (password_verify($clave_user, $user['clave_user'])) {
                // Eliminar cookie de logout si existe
                if (isset($_COOKIE['show_logout_modal'])) {
                    setcookie('show_logout_modal', '', time() - 3600, '/');
                }
                $_SESSION['loggedin'] = true;
                $_SESSION['id_user'] = $user['id_user'];
                $_SESSION['nom_user'] = $user['nom_user'];
                // Mostrar modal de éxito UNA vez en index.php luego del login
                $_SESSION['show_success_modal'] = true;
                header("location: ../../../views/index.php");
                $stmt->close();
                exit();
            } else {
                $stmt->close();
                header("location: ../../../views/error.php?msg=login");
                exit();
            }
        } else {
            $stmt->close();
            header("location: ../../../views/error.php?msg=login");
            exit();
        }
    }
}
$mysqli->close();
?>