<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = htmlspecialchars($_POST['nombre']);
    $comentario = htmlspecialchars($_POST['comentario']);
    $estrellas = isset($_POST['estrellas']) ? $_POST['estrellas'] : "No seleccionado";

    // Correo donde quieres recibir los comentarios
    $para = "dolcevittacoffee@gmail.com";  
    $asunto = "Nuevo comentario en la página";
    $mensaje = "Nombre: $nombre\n";
    $mensaje .= "Comentario: $comentario\n";
    $mensaje .= "Calificación: $estrellas estrellas\n";

    $cabeceras = "From: no-reply@tusitio.com\r\n";
    $cabeceras .= "Reply-To: $para\r\n";
    $cabeceras .= "X-Mailer: PHP/" . phpversion();

    if (mail($para, $asunto, $mensaje, $cabeceras)) {
        echo "<h2>✅ ¡Gracias por tu comentario, $nombre! Se envió correctamente.</h2>";
    } else {
        echo "<h2>❌ Error al enviar el comentario. Intenta más tarde.</h2>";
    }
}
?>