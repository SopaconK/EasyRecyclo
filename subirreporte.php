<?php
include "conexion.php";
date_default_timezone_set("America/Mexico_City");
$ubicacion=$_REQUEST['ubi'];
$material=$_REQUEST['mat'];
$detalles=$_REQUEST['Detalles'];

$sql="INSERT INTO reporte (hora, estado, Material, ubicacion, Detalles) VALUES (NOW(),1,?,?,?)";

$stmt =$con->prepare($sql);
$stmt->bind_param("iis", $material, $ubicacion, $detalles);

$stmt->execute();


if (!$stmt) {
    die("Error en prepare: " . $con->error);
}


header("Location: reportar.php?ok=1");
?>