<?php 
use PHPMailer\PHPMailer\PHPMailer;

require 'vendor/autoload.php';
$mail = new PHPMailer(true);

$mail->SMTPDebug = 2;
$mail->isSMTP();
$mail->Host = 'smtp.gmail.com';
$mail->SMTPAuth = true;
$mail->Username = 'tutormubatekno@gmail.com';
$mail->Password = '1SAMPAI8';
$mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
$mail->Port = 465;


if (isset($_POST['kirim'])) {
    $mail->setFrom('tutormubatekno@gmail.com', 'Tutorial Muba Teknologi');
    $mail->addAddress($_POST['email_penerima']);
    $mail->addReplyTo('tutormubatekno@gmail.com', 'Tutorial Muba Teknologi');

    $mail->Subject = $_POST['subject'];
    $mail->Body = $_POST['pesan'];

    if ($mail->send()) {
        echo "<script>
            alert('Email Berhasil Dikirimkan');
            document.location.href = 'email.php';
        </script>";
    } else {
        echo "<script>
            alert('Email Gagal Dikirimkan');
            document.location.href = 'email.php';
        </script>";
    }
    exit();
}


?>