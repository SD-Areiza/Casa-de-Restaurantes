<?php
session_start();
if (!isset($_SESSION['admin_loggedin']) || !$_SESSION['admin_loggedin']) {
    header("Location: ../../views/error.php?msg=admin");
    exit();
}
?>