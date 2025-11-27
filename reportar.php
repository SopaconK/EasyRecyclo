<?php

include "conexion.php";



$sql="SELECT * from lugares";
$result=$con->query($sql);
$sql2="SELECT * from material";
$result2=$con->query($sql2);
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
<?php include 'navbar.php'; 

 if (isset($_GET['ok']) && $_GET['ok'] == '1'){
    echo "Reporte hecho <br>";
 }?>
<div class="container mt-4">
  <h4>Formulario sencillo</h4>

  <form action="subirreporte.php" method="post">
    <div class="mb-3">
    <label class="form-label">Ubicación</label>
    <select class="form-select" name="ubi" required>
      <option value="">-- Elige una opcion --</option>
      <?php
        while($fila=$result->fetch_assoc()){
            echo '<option value="'.$fila['id'].'">'.$fila['lugar'].'</option>';
        }
      ?>
    </select>
  </div>
  <div class="mb-3">
    <label class="form-label">Material</label>
    <select class="form-select" name="mat" required>
      <option value="">-- Elige una opcion --</option>
      <?php
        while($fila=$result2->fetch_assoc()){
            echo '<option value="'.$fila['id'].'">'.$fila['material'].'</option>';
        }
      ?>
    </select>
  </div>
    <div class="mb-3">
      <label class="form-label">Detalles</label>
      <input type="text" class="form-control" name="Detalles" placeholder="Escribe detalles">
    </div>

 

    <button type="submit" class="btn btn-warning">Enviar</button>
  </form>
</div>


</body>
</html>