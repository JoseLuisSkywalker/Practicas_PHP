<?php

    include("conexion_mysql_escuela.php");

    $conexion = new ConexionBDEscuela();

    $con = $conexion->getConexion();

    if(!$con){
        echo ("la conexión no fue posible");
    }else{
        echo("la conexión fue exitosa");
    }

    var_dump($con);

?>