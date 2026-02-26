<?php

define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', ''); // Contraseña por defecto para XAMPP
define('DB_NAME', 'casa_restaurantes');

$mysqli = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

if ($mysqli->connect_error) {
    die("ERROR: No se pudo conectar a la base de datos. ". $mysqli->connect_error);
}

else {
    $mysqli->set_charset("utf8mb4");
}


?>