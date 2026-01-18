<?php
        // ver si se envio informacion para actualizar un contacto
        if (isset($_POST['enviar'])) {
            try {
                require('conexion_agenda.php');
                
                // recoger los datos enviados
                $cod_contacto = $_POST['cod_contacto'];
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
                        // si la imagen ya existe, se borra y se vuelve a actualizar
                        if (file_exists("media/img/".$_FILES['foto']['name'])) { // actualizar la imagen

                            unlink($_FILES['foto']['name']); // borrar
                            if (move_uploaded_file($archivo, $destino)) { // crear imagen
                                $fotoNuevo = $_FILES['foto']['name'];
                            }
                        } else { // imagen ya existe, mensaje de error
                            header("location:editar_contacto.php?error=2&cod_contacto=$cod_contacto");
                            exit();
                        }
                    } else {
                        header("location:editar_contacto.php?error=1&cod_contacto=$cod_contacto");
                        exit();
                    }
                } // comprobacion realizada
                
                
                // enviar los datos procesados
                // conectar con la base de datos
                $conectar = mysqli_connect($servidor, $usuario, $contraseña, $bbdd);
                mysqli_select_db($conectar, $bbdd);

                // diferentes consultas en funcion de si se añade foto nueva o no
                if ($fotoNuevo == "") { // no hay foto
                    $consultaActualizar = "UPDATE contactos SET
                    nombre = '$nombreNuevo',
                    apellidos = '$apellidosNuevo',
                    mail = '$emailNuevo',
                    telefono = $telefonoNuevo,
                    observaciones = '$observacionNuevo'
                    WHERE cod_contacto = $cod_contacto;";
                } else { // hay nueva foto
                    $consultaActualizar = "UPDATE contactos SET
                    nombre = '$nombreNuevo',
                    apellidos = '$apellidosNuevo',
                    mail = '$emailNuevo',
                    telefono = $telefonoNuevo,
                    observaciones = '$observacionNuevo',
                    imagen = '$fotoNuevo'
                    WHERE cod_contacto = $cod_contacto;";
                }

                // hacer consulta
                mysqli_query($conectar, $consultaActualizar);

                // cerrar conexion
                mysqli_close($conectar);
                header("location:mostrar_contactos.php?error=3");
                exit();

            } catch (mysqli_sql_exception $sql) {
                header("location:mostrar_contactos.php?error=4");
                exit();
            }
        } else {
            header("location:mostrar_contactos.php?error=5");
            exit();
        }
    
?>