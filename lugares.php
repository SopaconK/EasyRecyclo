<?php

include "conexion.php";

$sql="SELECT * FROM lugares";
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
            <th>Lugar</th>
            <th>Reportes Pendientes</th>    
            <th>Ver Reportes</th>
            
        </tr>
        </thead>
        <tbody>
            
            <?php
        while($fila=$result->fetch_assoc()){
          
            $id=$fila['id'];
            $sql2="SELECT COUNT(reporte.id) AS total FROM reporte INNER JOIN lugares ON reporte.ubicacion=lugares.id WHERE lugares.id=$id AND reporte.estado=1";
            $result2=$con->query(($sql2));
            
             $row = $result2->fetch_assoc();
             
               echo '<tr ';
               if($row['total']>0) echo 'class="table-warning"';
               echo '> <td> '.$fila['id'].'</td><td>'.$fila['lugar'].'</td><td>';
               echo $row['total'].'</td><td>';
                if($row['total']>0) {
                     echo '<form action="reportelugar.php" method="post">';
                 echo '<input type="hidden" name="id" value="'.$fila['id'].'">';
                echo '<button type="submit"';
                echo '  class="badge bg-warning">Pendiente ';
                 echo '</button> </form> ';
                }
                echo '</td></tr>';
            
             }
            ?>

        </tbody>
    </table>
    </div>
</div>

</body>
</html>