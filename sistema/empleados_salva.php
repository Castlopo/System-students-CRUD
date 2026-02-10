<?php
//salva.php
require "funciones/conecta.php";
$con = conecta();

// Cachar los datos enviados por el formulario
$nombre     = $_REQUEST['nombre'];
$apellidos  = $_REQUEST['apellidos'];
$correo     = $_REQUEST['correo'];
$pass       = $_REQUEST['pass'];
$rol        = $_REQUEST['rol'];
$passEnc    = md5 ($pass);
$imagen     = '';

$sql = "INSERT INTO empleados
        (nombre, apellidos, correo, pass, rol, imagen)
        VALUES ('$nombre', '$apellidos', '$correo', '$passEnc', '$rol', '$imagen')";
$res = $con->query($sql);

header("Location: empleados_lista.php");
?>