<?php
        require('conexion_agenda.php');
        // ver si se envio un contacto para añadirlo
        if (isset($_POST['enviar'])) {
            // recoger los datos
           $nombreNuevo = $_POST['nombre'];
           $apellidosNuevo = $_POST['apellidos'];
           $emailNuevo = $_POST['mail'];
           $telefonoNuevo = $_POST['telefono'];
           $fotoNuevo = ""; // se le cambiara el contenido si hay foto
           $observacionNuevo = $_POST['observaciones'];

            // ver si envio una imagen
            if ($_FILES['foto']['error'] == 0) {
                // comprobar si la carpeta de las fotos NO existe, si no existe se crea
                if (!file_exists("media/img/")) {
                    mkdir("media/img", 0777);
                }

                // recoger los datos de la foto
                $archivo = $_FILES['foto']['tmp_name'];
                $tipo = $_FILES['foto']['type'];
                $size = $_FILES['foto']['size'];
                $destino = "media/img/".$_FILES['foto']['name'];

                // comprobar si la foto tiene un formato valido antes de subirla
                if (($tipo == "image/jpeg" or $tipo == "image/png") and $size <= 102400) {
                    // archivo permitido
                    // comprobar si la imagen ya existe
                    if (!file_exists("media/img/".$_FILES['foto']['name'])) { // imagen no existe, se crea
                        if (move_uploaded_file($archivo, $destino)) { // crear imagen
                            $fotoNuevo = $_FILES['foto']['name'];
                        }
                    } else { // imagen ya existe, mensaje de error
                        header("location:añadir_contacto.php?error=2");
                        exit();
                    }
                } else {
                    header("location:añadir_contacto.php?error=1");
                    exit();
                }
            } 

            // enviar los datos procesados
            // conectar con la base de datos
            $conectar = mysqli_connect($servidor, $usuario, $contraseña, $bbdd);
            mysqli_select_db($conectar, $bbdd);

            // crear consulta
            $añadir = "INSERT INTO `contactos` (`nombre`, `apellidos`, `mail`, `telefono`, `observaciones`,`imagen`)
            VALUES ('$nombreNuevo', '$apellidosNuevo', '$emailNuevo', '$telefonoNuevo', '$observacionNuevo','$fotoNuevo');";

            $consultaAñadir = mysqli_query($conectar, $añadir);

            // cerrar conexion
            mysqli_close($conectar);
            header("location:añadir_contacto.php?hecho=hecho");
            exit();

        } else {
            header("location:añadir_contacto.php?error=3");
            exit();
        }
?>