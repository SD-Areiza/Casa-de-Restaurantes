<?php
require_once '../config/db_connection.php';
$sql = "SELECT s.comentario_sugerencia, s.fecha_sugerencia, u.nom_user FROM sugerencias s JOIN usuario u ON s.id_user = u.id_user ORDER BY s.fecha_sugerencia DESC";
$result = $mysqli->query($sql);
$sugerencias = array();
while ($row = $result->fetch_assoc()) {
    $sugerencias[] = $row;
}
header('Content-Type: application/json');
echo json_encode($sugerencias);
$mysqli->close();
