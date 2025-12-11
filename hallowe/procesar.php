<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = htmlspecialchars($_POST['nombre']);
    $apellidos = htmlspecialchars($_POST['apellidos']);
    $email = htmlspecialchars($_POST['email']);
    $motivo = htmlspecialchars($_POST['motivo']);
    $mensaje = htmlspecialchars($_POST['mensaje']);
} else {
    echo "Error: acceso no válido.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mensaje recibido</title>
</head>
<body style="background-color:black; color:orange; text-align:center; font-family:Arial, sans-serif;">

    <h1>Gracias, <?php echo "$nombre $apellidos"; ?></h1>
    <p>Hemos recibido tu mensaje sobre: <strong><?php echo $motivo; ?></strong></p>
    <p>Te responderemos a <strong><?php echo $email; ?></strong> lo antes posible.</p>
    <p>Mensaje enviado:</p>
    <blockquote><?php echo $mensaje; ?></blockquote>

    <br>
    <a href="index.html" style="color:orange;">Volver</a>

</body>
</html>
