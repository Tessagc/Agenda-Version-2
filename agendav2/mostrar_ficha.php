<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mostrar contacto</title>
    <link rel="stylesheet" href="css/estilos_agenda.css">
    <style>
        h2 {
            text-align:center;
        }

        #tablaContacto{
            border: 3px solid black;  
            border-collapse: separate;
            margin: auto;
            width: 80%;
        }
        

        #tablaContacto tr th { 
            background-color:lightgrey;
            border: 3px solid black;  
            color: black;
        }
        
        #tablaContacto tr td {
            border: 3px solid black;  
            text-align: center;
        }
        img {
            border: 3px solid black;  
            border-radius: 50%;
            vertical-align: middle;
            width: 70%;
        }
        a {
            text-align: center;
        }
    </style>
</head>
    
<body>
    
    <?php
        // comprobar si se a recibido un contacto
        if (isset($_GET['contacto'])) {
            // mostrar
            echo "<h2>Aqui esta la informacion del contacto seleccionado</h2>";
            echo "<table border=2 id='tablaContacto'>
                    <tr>
                        <th>NOMBRE</th>
                        <th>APELLIDOS</th>
                        <th>EMAIL</th>
                        <th>TELEFONO</th>
                        <th>OBSERVACIONES</th>
                        <th>IMAGEN</th>
                    </tr>
                    <tr>
                        <td>".$_GET['nombre']."</td>
                        <td>".$_GET['apellidos']."</td>
                        <td>".$_GET['email']."</td>
                        <td>".$_GET['telefono']."</td>
                        <td>".$_GET['observaciones']."</td>
                        <td><img src='media/img/".$_GET['imagen']."' alt=''></td>
                    </tr>
                </table>";

                //echo "";
            
        } else {
            header("location:mostrar_contactos.php?error=6");
        }
        echo "<a href='mostrar_contactos.php'><p>Ver contactos</p></a>";

    ?>
</body>
</html>