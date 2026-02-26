<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (isset($_SESSION['loggedin']) || isset($_SESSION['admin_loggedin'])) {
    // Usar cookie temporal para mostrar el modal de logout
    setcookie('show_logout_modal', '1', time() + 30, '/');
    $_SESSION = array();
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    session_destroy();
    // Redirigir al index correcto (subir 3 niveles desde public/backend/auth)
    header("Location: ../../../views/index.php");
    exit();
} else {
    header("Location: ../../../views/error.php?msg=nologin");
    exit();
}
