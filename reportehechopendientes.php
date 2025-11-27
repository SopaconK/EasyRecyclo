<?php
include "conexion.php";

$id=$_REQUEST['id'];

$sql="UPDATE reporte SET estado=0 WHERE id=$id";
$con->query($sql);

header("Location:pendientes.php");


?>