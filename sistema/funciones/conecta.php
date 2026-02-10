<?php
    //sistema/funciones/conecta.php
    define("HOST", 'localhost:3305');
    define("BD", 'admin');
    define("USER_BD", 'root');
    define("PASS_BD", '');

    function conecta()
    {
        $con = new mysqli(HOST, USER_BD, PASS_BD, BD);
        return $con;
    }
?>