// import fs from 'fs';

function borrar(cod_contacto, nombreCompleto){
    if (confirm("¿Borrar contacto " + cod_contacto + ": " + nombreCompleto + "?")) {
        window.location = "borrar_contacto.php?cod_contacto=" + cod_contacto;
    } else {
        alert("Borrado cancelado")
    }
}

function añadirContacto(){
    window.open("añadir_contacto.php");
}

// function confirmarEnvioImagen(formulario) {
//     document.getElementById("foto");
//     if (fs.existsSync('./media/img/' + foto.value)) {
//         if (!confirm("Esta imagen ya existe, ¿quieres actualizarla?")) {
//             formulario.preventDefault();
//             alert("inserte una nueva imagen");
//         }
//     }
// }