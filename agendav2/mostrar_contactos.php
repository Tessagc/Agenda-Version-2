<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis Contactos</title>
    <link rel="stylesheet" href="css/estilos_agenda.css">
    <script src="js/agenda.js"></script>
</head>
<body>
    <section id='contenedor'>
        <header>
            <nav></nav>
        </header>
        <main>
            <h1>Listado de contactos</h1>
            <button type="button" onclick='añadirContacto()' id='añadir'>Añadir un nuevo contacto</button>
            <?php
                // datos de borrar_contactos.php
                if (isset($_GET['error'])) { // llego algo
                    if ($_GET['error'] == 0) { // todo bien al borrar
                        echo "<p id='exito'>Contacto borrado con exito.</p>";
                    } elseif ($_GET['error'] == 1) { // hubo un error al borrar
                        echo "<p id='fallo'>Hubo un error durante el borrado y no se pudo realizar.</p>";
                    } elseif ($_GET['error'] == 2) { // reenvio directo desde el archivo borrar_contacto.php
                        echo "<p id='fallo'>Debes seleccionar un contacto para borrarlo.</p>";
                    }elseif ($_GET['error'] == 3) { // todo bien al actualizar
                        echo "<p id='exito'>Contacto actualizado con exito.</p>";
                    }elseif ($_GET['error'] == 4) { // hubo un error al actualizar
                        echo "<p id='fallo'>Hubo un error y no se pudo actualizar el usuario.</p>";
                    } elseif ($_GET['error'] == 5) { // reenvio directo desde los archivos editar_contacto.php o procesar_actualizacion.php
                        echo "<p id='fallo'>Debes seleccionar un contacto para actualizarlo.</p>";
                    } elseif ($_GET['error'] == 6) { // se entro directamente a mostrar_ficha.php
                        echo "<p id='fallo'>Debes seleccionar un contacto para ver su informacion.</p>";
                    } 
                }


                require("conexion_agenda.php");
                // 1. establecer al conexion
                $conexion = mysqli_connect($servidor, $usuario, $contraseña, $bbdd);
                mysqli_query($conexion, "SET NAMES 'UTF8'"); // caracteres en español

                // 2. seleccionar BBDD
                mysqli_select_db($conexion, $bbdd);

                // 3. definir la consulta
                $consulta = "SELECT * FROM contactos ORDER BY nombre, apellidos;";
                // 4. ejecutar la consulta
                $resultado = mysqli_query($conexion, $consulta);

                // 5. mostrar por pantalla la informacin obtenida
                $dato = mysqli_fetch_array($resultado);
                $contador = 0;
                while ($dato=mysqli_fetch_array($resultado)) {
                    $contador++;

                    // ruta imagen
                    $ruta = "media/img/".$dato['imagen'];
                    // ver contacto si es impar o par
                    if ($contador % 2 == 0) {
                        echo "<section class='contacto-par'>";
                    } else {
                        echo "<section class='contacto-impar'>";
                    }

                    // ver si imagen existe
                    if (file_exists($ruta)) { // la imagen existe
                        $imagen = "<img class='foto' src='".$ruta."' alt='' title='".$dato['nombre']." ".$dato['apellidos']."'>";
                    } else {
                        $imagen = "<img class='foto' src='media/img/error.jpg' alt='' title='Imagen no disponible'>";
                    }

                    echo "<a href='mostrar_ficha.php?contacto=$dato[cod_contacto]&nombre=$dato[nombre]&apellidos=$dato[apellidos]
                            &email=$dato[mail]&telefono=$dato[telefono]&observaciones=$dato[observaciones]&imagen=$dato[imagen]'>
                            ".$imagen." ".$dato['nombre']." ".$dato['apellidos']."  
                            </a>";
                    echo "<a title='Eliminar $dato[nombre] $dato[apellidos]' class='borrar' onclick='borrar($dato[cod_contacto], 
                    \"$dato[nombre] $dato[apellidos]\")'>Eliminar </a>";
                    echo "<a title='Actualizar $dato[nombre] $dato[apellidos]' class='actualizar' 
                    href='editar_contacto.php?cod_contacto=$dato[cod_contacto]'>Actualizar</a>";
                    echo "</section>";
                }

                // 6. cerrar conexion 
                mysqli_close($conexion);
            ?>
        </main>
        <aside>

        </aside>
        <footer>

        </footer>
    </section>
</body>
</html>

