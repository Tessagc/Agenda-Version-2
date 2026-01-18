<?php
    if (isset($_GET['cod_contacto'])) {
        try {
            require("conexion_agenda.php");
            $codigoBorrado = $_GET['cod_contacto'];
            // establecer al conexion
            $conexion = mysqli_connect($servidor, $usuario, $contraseña, $bbdd);

            // base de datos
            mysqli_select_db($conexion, $bbdd);

            // consulta
            $borrado = mysqli_query($conexion, "DELETE FROM contactos WHERE cod_contacto = $codigoBorrado");

            // cerrar
            mysqli_close($conexion);

            // informar que se borro correctamente
            header("location:mostrar_contactos.php?error=0");
            exit();
        } catch (mysqli_sql_exception $esq) { // algo fallo
            header("location:mostrar_contactos.php?error=1");
            exit();
        } 
    } else { // se entro directamente a este archivo
        header("location:mostrar_contactos.php?error=2");
        exit();
    }

?>