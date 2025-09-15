<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

if(!empty($_GET['email'])&& $_GET['email'] != ''){
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP(); // Configurar el uso de SMTP (Simple Mail Transfer Protocol)
        $mail->Host = 'smtp.gmail.com'; // Servidor SMTP de Gmail
        $mail->SMTPAuth = true; // Habilitar autenticación SMTP (Simple Mail Transfer Protocol)
        $mail->Username = 'xxx@gmail.com'; // Tu dirección de correo electrónico de Gmail
        $mail->Password = 'xxxx xxxx xxxx xxxx'; //contraseña de aplicacion. En caso de que no se use mas BORRAR desde la cuenta de google
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; // Habilitar encriptación TLS (Transport Layer Security)
        $mail->Port = 587; // Puerto TCP para conectarse al servidor SMTP de Gmail (587 para TLS, 465 para SSL)
        $mail->setFrom('xxx@gmial.com', 'Nombre'); // Tu dirección de correo electrónico y nombre
        $mail->addAddress($_GET['email']); // Dirección de correo electrónico del destinatario
        $mail->isHTML(true); // Establecer el formato del correo electrónico a HTML
        $mail->Subject = $_GET['asunto']; // Asunto del correo electrónico
        $mail->Body = $_GET['mensaje']; // Cuerpo del correo electrónico en formato HTML
        $mail->send(); // Enviar el correo electrónico
        echo 'El mensaje ha sido enviado';
        
    } catch (Exception $e) {
        echo "El mensaje no pudo ser enviado. Mailer Error: {$mail->ErrorInfo}";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=">
    <title>Document</title>
</head>
<body>
    <form action="" method="get">
    Email: <input type="text" name="email" required>
    Asunto: <input type="text" name="asunto">
    Mensaje: <input type="text" name="mensaje">
    <input type="submit" value="Enviar">
</form>

</body>
</html>
