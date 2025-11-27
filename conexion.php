<?php
$host = "localhost"; // MYSQL_ADDON_HOST
$dbname = "easyrecyclo";           // MYSQL_ADDON_DB
$user = "root";              // MYSQL_ADDON_USER
$pass = "";              // MYSQL_ADDON_PASSWORD
$port = 3306;                   // MYSQL_ADDON_PORT


$con=new mysqli($host, $user, $pass, $dbname);

if($con->connect_error){
    die("Conexion fallida: ". $con->connect->error );
}
else{
    //echo "Conexion exitosa";
}
