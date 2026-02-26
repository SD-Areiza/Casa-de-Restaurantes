<?php
require_once __DIR__ . '/config/db_connection.php';
$sql = "SELECT id_rest, nom_rest, direc_rest, num_rest, foto FROM restaurante ORDER BY nom_rest ASC";
$result = $mysqli->query($sql);
$restaurantes = array();
while ($row = $result->fetch_assoc()) {
    $restaurantes[] = $row;
}
header('Content-Type: application/json');
echo json_encode($restaurantes);
$mysqli->close();
?>
