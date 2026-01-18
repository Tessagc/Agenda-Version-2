<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Contacto</title>
    <link rel="stylesheet" href="css/estilos_agenda.css">
    <script src="js/agenda.js"></script>
</head>
<body>
    <h1 id='encabezadoContacto'>Actualizar contacto</h1>
    <div class="contenedor">
        <?php
            if (isset($_GET['cod_contacto'])) { // llego un codigo de contacto

                // formulario para la actualizacion
                // acceso a la base de datos
                try {
                    require("conexion_agenda.php");
                    // Conexion
                    $conexion = mysqli_connect($servidor, $usuario, $contraseña, $bbdd);

                    // Base de Datos
                    mysqli_select_db($conexion, $bbdd);

                    // Consulta
                    $codigo = $_GET['cod_contacto'];
                    $consulta = "SELECT * FROM contactos WHERE cod_contacto = $codigo ;";
                    $resultado = mysqli_query($conexion, $consulta);


                    // datos para el formulario
                    $dato = mysqli_fetch_array($resultado);

                    $nombre = $dato['nombre'];
                    $apellidos = $dato['apellidos'];
                    $mail = $dato['mail'];
                    $telefono = $dato['telefono'];
                    $observaciones = $dato['observaciones'];
                    
                    // Formulario con los datos a actualizar
                    echo "<form action='procesar_editar.php' method='post' id='formulario' name='formulario' enctype='multipart/form-data'>
                        <input type='hidden' name='cod_contacto' value='$codigo'>
                        <label for='nombre' class='nuevoContacto'>Nombre: </label>
                        <input type='text' id='nombre' name='nombre' required value='$nombre'>

                        <label for='apellidos' class='nuevoContacto'>Apellidos:</label>
                        <input type='text' id='apellidos' name='apellidos' value='$apellidos'>

                        <label for='mail' class='nuevoContacto'>Correo Electronico: </label>
                        <input type='email' id='mail' name='mail' value='$mail'>

                        <label for='telefono' class='nuevoContacto'>Telefono: </label>
                        <input type='text' id='telefono' name='telefono' value='$telefono'>

                        <label for='foto' class='nuevoContacto'>Foto: </label>
                        <input type='file' id='foto' name='foto'>

                        <label for='observaciones' class='nuevoContacto'>Observaciones:</label>
                        <textarea type='text' id='observaciones' name='observaciones' placeholder='En un lugar de la mancha...'
                        rows='5' cols='30'>$observaciones</textarea>

                        
                        <div id='botonForm'>
                            <button type='submit' name='enviar'>Actualizar</button>
                        </div>
                    </form>";
                } catch (mysqli_sql_exception $esq) {
                    header("location:mostrar_contactos.php?error=4");
                    exit();
                }
            } else {
                header("location:mostrar_contactos.php?error=5");
                exit();
            }
        ?>
    </div>
    <?php
        // comprobar si hubo algun error
        if (isset($_GET['error'])) {
            if ($_GET['error'] == 1) { // la imagen no es valida
                echo "<p class='error'>Formato de imagen no valido.</p>";
            } elseif ($_GET['error'] == 2) { // la imagen ya existe en la BBDD
                echo "<p class='error'>la imagen ya existe.</p>";
            }
        }
    ?>
    <script>
        // variables que usaremos para comprobar el gmail y el telefono
        const formulario = document.getElementById("formulario");
        const telefono = document.getElementById("telefono");
        const mail = document.getElementById("mail");
        const avisoParrafo = document.getElementById("avisoParrafo");
        let enviar = true;

        // funcion para verificar si hay un gmail o un telefono
        function comprobarContacto() {
            if (telefono.value == "" && mail.value == "") {
                return false;
            }
            return true;
        }

        // envio del formulario al pulsar el boton submit
        formulario.addEventListener("submit", (ev) => {
            // asegurar que se envia minimo un gmail o un telefono
            if (!comprobarContacto()) {
                alert("Debe incluir un telefono, un gmail o los dos");
                enviar = false;
            } else {
                enviar = true;
            }

            // comprobar si se enviara el parrafo
            if (!enviar) {
                ev.preventDefault();
            }
        })  
    </script>
</body>
</html>