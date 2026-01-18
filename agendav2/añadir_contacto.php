<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inserta un nuevo contacto</title>
    <link rel="stylesheet" href="css/estilos_agenda.css">
</head>
<body>
    <h1 id='encabezadoContacto'>Agregar un nuevo contacto</h1>
    <div class="contenedor">
        <form action='procesar_añadir.php' method='post' id='formulario' name='formulario' enctype="multipart/form-data">
            <label for='nombre' class='nuevoContacto'>Nombre: </label>
            <input type='text' id='nombre' name='nombre' required>

            <label for='apellidos' class='nuevoContacto'>Apellidos:</label>
            <input type='text' id='apellidos' name='apellidos'>

            <label for='mail' class='nuevoContacto'>Correo Electronico: </label>
            <input type='email' id='mail' name='mail' >

            <label for='telefono' class='nuevoContacto'>Telefono: </label>
            <input type='text' id='telefono' name='telefono' >

            <label for='foto' class='nuevoContacto'>Foto: </label>
            <input type='file' id='foto' name='foto'>

            <label for='observaciones' class='nuevoContacto'>Observaciones:</label>
            <textarea type='text' id='observaciones' name='observaciones' placeholder='En un lugar de la mancha...'
            rows='5' cols='30'></textarea>

            
            <div id='botonForm'>
                <button type="submit" name='enviar'>Enviar</button>
            </div>
        </form>
    </div>
    <p id='avisoParrafo'></p>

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
    <?php
        // ver si se envio un contacto para añadirlo
        if (isset($_GET['hecho'])) { // se guardo el contacto correctamente
            echo "<p class='info'>Contacto guardado con exito.</p>";
        } elseif (isset($_GET['error'])) { // hubo un fallo en el registro del contacto
            if ($_GET['error'] == 1) { // la imagen no es valida
                echo "<p class='error'>Formato de imagen no valido.</p>";
            } elseif ($_GET['error'] == 2) { // la imagen ya existe en la BBDD
                echo "<p class='error'>la imagen ya existe.</p>";
            } elseif ($_GET['error'] == 3) { // se entro desde el procesar_contacto.php
                echo "<p class='error'>Por favor, envie datos para añadir un contacto.</p>";
            }
        }
    ?>
</body>
</html>


<?php


?>