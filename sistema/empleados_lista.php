<?php
    //sistema/empleados_lista.php
    require "<funciones/conecta.php";
    $con = conecta();
    $sql = "SELECT *
            FROM empleados
            WHERE eliminado = 0";
    $res = $con->query($sql);
    $num = $res->num_rows;

    echo "Lista de empleados ($num) <br><br>";
    echo " <a href='empleados_alta.php'>Regresar</a><br><br>";

    while($row = $res->fetch_array())
    {
        $id         = $row["id"];   
        $nombre     = $row["nombre"];
        $apellidos  = $row["apellidos"];
        echo "$id $nombre $apellidos -- ";
        echo "<a href= 'empleados_elimina.php?id=$id'>ELIMINAR</a> = |";
        echo "<br>";
    }
?>