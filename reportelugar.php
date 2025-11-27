<?php

include "conexion.php";

$id=$_REQUEST['id'];

$sql="SELECT reporte.id AS IDR, material.material AS mat, lugar,hora,Detalles, estado FROM reporte INNER JOIN lugares ON reporte.ubicacion=lugares.id INNER JOIN material ON reporte.Material=material.id WHERE lugares.id=$id ORDER BY reporte.id";
$result=$con->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EasyRecyclo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>
<?php include 'navbar.php'; ?>
<div class="m-5">

    <div class="table-responsive">
    <table class="table table-striped table-hover table-bordered">
        <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Ubicación</th>
            <th>Material</th>
            <th>Fecha</th>
            <th>Detalles</th>
            <th> Estado</th>
            
        </tr>
        </thead>
        <tbody>
            
            <?php
        while($fila=$result->fetch_assoc()){
            echo '<tr>'.'<td>'.$fila['IDR'].'</td><td>'.$fila['lugar'].'</td><td>'.$fila['mat'].'</td><td>'.$fila['hora'].'</td><td>'.$fila['Detalles'].'</td><td>';
           
            if($fila['estado']==1){
                 echo '<form action="reportehecho.php" method="post">';
                 echo '<input type="hidden" name="id" value="'.$fila['IDR'].'">';
                echo '<button type="submit"';
                echo '  class="badge bg-warning">Pendiente ';
                 echo '</button> </form> </td> </tr>';
            }
            else{
                echo ' <span class="badge bg-success">Hecho</span> </td></tr>';
            }
       
           
        }
            ?>

        </tbody>
    </table>
    </div>
</div>

</body>
</html>