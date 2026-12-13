<?php
//Import PHPMailer classes into the global namespace
//These must be at the top of your script, not inside a function
		require_once('emails/src/PHPMailer.php');
		require_once('emails/src/SMTP.php');
		require_once('emails/src/Exception.php');
//		 use PHPMailer\PHPMailer\PHPMailer;


use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

//Load Composer's autoloader
// require 'vendor/autoload.php';


//require 'vendor/autoload.php';

// use PHPMailer\PHPMailer\PHPMailer;

$mail = new PHPMailer();
$mail->Encoding = "base64";
$mail->SMTPAuth = true;
$mail->Host = "smtp.zeptomail.eu";
$mail->Port = 587;
$mail->Username = "emailapikey";
$mail->Password = 'yA6KbHsM7wukxTlREkQ005XYoo85+K9q3S207iq3fsMgeNPpiKE3hUFqc4OzLzKMj4fXsKxYY4tDcY3r7dwPKJNnZ9EDLJTGTuv4P2uV48xh8ciEYNYjhJ+uBbAQF69Kdx4nCSs4QvgiWA==';
$mail->SMTPSecure = 'TLS';
$mail->isSMTP();
$mail->IsHTML(true);
$mail->CharSet = "UTF-8";
$mail->From = "noreply@xgarant.com";
$mail->addAddress('xgarant.com@gmail.com');
$mail->Body="Test email sent successfully.";
$mail->Subject="Test Email";
$mail->SMTPDebug = 1;
$mail->Debugoutput = function($str, $level) {echo "debug level $level; message: $str"; echo "<br>";};
if(!$mail->Send()) {
    echo "Mail sending failed";
} else {
    echo "Successfully sent";
}
?>