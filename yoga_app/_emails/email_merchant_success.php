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

$message1 = $emails_17."<br>".$emails_18.":".$who_paid."<br>".$emails_20.":".$order_link;

$header = "emails/header_template.html";
$footer = "emails/footer_template.html";
$header = file_get_contents($header);
$footer = file_get_contents($footer);
$header = $header."<p><img src='https://xgarant.com/img/Logo_long1.png'></p>".$message1;                  
$footer = $end_message.$footer;

//Load Composer's autoloader
// require 'vendor/autoload.php';

//Create an instance; passing `true` enables exceptions
$mail = new PHPMailer(true);

try {
    //Server settings
    $mail->SMTPDebug = SMTP::DEBUG_CLIENT;                      //SMTP::DEBUG_OFF (0) SMTP::DEBUG_CLIENT (1) SMTP::DEBUG_SERVER (2) SMTP::DEBUG_CONNECTION (3)SMTP::DEBUG_LOWLEVEL   Enable verbose debug output
    $mail->isSMTP();                                            //Send using SMTP
    $mail->Host       = 'smtp.zeptomail.eu';                     //Set the SMTP server to send through
    $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
    $mail->Username   = 'emailapikey';                     //SMTP username
 //  X-garant.com@gmail.com
 //   $mail->Password   = 'wSsVR60i+BOjWKwoyDT5LuxumA8AVVj1Rh90ilbzviCtHfnEp8c8kUPKBAP1SPlLFDVgHDtDrb54kBsIh2Zd29otnA5SDiiF9mqRe1U4J3x17qnvhDzMXG5ZkReML48MwAVsnWZhG8sj+g==';     //SMTP password
 //  xgarant.com@gmail.com
    $mail->Password   = 'yA6KbHsM7wukxTlREkQ005XYoo85+K9q3S207iq3fsMgeNPpiKE3hUFqc4OzLzKMj4fXsKxYY4tDcY3r7dwPKJNnZ9EDLJTGTuv4P2uV48xh8ciEYNYjhJ+uBbAQF69Kdx4nCSs4QvgiWA==';     //SMTP password
 
  //  $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;            //Enable implicit TLS encryption
  	$mail->SMTPSecure = 'TLS';
    $mail->Port       = 587;                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`
	$mail->Encoding = "base64";
	$mail->CharSet = "UTF-8";
    //Recipients
  //  	$mail->setFrom('no_reply@x-garant.com', 'X-garant');
 		$mail->setFrom('noreply@xgarant.com', 'Xgarant');  
   // $mail->addAddress($user);     //Add a recipient
    $mail->addAddress($user);               //Name is optional
 //   $mail->addReplyTo('no_reply@x-garant.com', 'X-Garant');
	  $mail->addReplyTo('noreply@x-garant.com', 'X-Garant'); 

 //   $mail->addCC('cc@example.com');
 //   $mail->addBCC('bcc@example.com');

    //Attachments
 //   $mail->addAttachment('/var/tmp/file.tar.gz');         //Add attachments
 //   $mail->addAttachment('/tmp/image.jpg', 'new.jpg');    //Optional name

    //Content
    $mail->isHTML(true);                                  //Set email format to HTML
    $mail->Subject = 'XGARANT.com (Payment confirmed).';
    $mail->Body    = "$header   $footer";
    $mail->AltBody = $simple_text;

    $mail->send();
    $rr = "ok";
  //  return $okst; 
} catch (Exception $e) {
    $rr = "Mailer Error: {$mail->ErrorInfo}";
  //  return $errr;
}