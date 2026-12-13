<?php

//$email = "climanso@gmail.com";
// $email = $_POST['email'];
// $id = "reg";
// $key ="SOME KEY";

// ============== REGISTRATION EMAIL FUNCTION ===============
// function RegistrationEmail ($email, $id, $key) {
		// echo "START";
		require_once('emails/phpmail/PHPMailer.php');
		require_once('emails/phpmail/SMTP.php');
		require_once('emails/phpmail/Exception.php');
		 use PHPMailer\PHPMailer\PHPMailer;
// CREATE TEXT MESSAGES
// $intro_lost_pass = "HELLO! <br>
//You have recieved this email because You have indicated this email at X-GARANT.com. Someone, we hope You have asked to change password from Your account: 
//<br> IP: $ip <br> Please follow the link below to reset Your passsword: <br> $link <br>";

$header = "emails/header_template.html";
$footer = "emails/footer_template.html";
$header = file_get_contents($header);
$footer = file_get_contents($footer);

$header = $header."<p><img src='https://bestofblockchain.org/assets/img/LOGO_blue.png'></p>
                        <p>ПРИВЕТ!</p>
                         <p>Спасибо, за доверие в наш опыт и знания!</p>

                        <p>Для получения доступа к материалам используйте ссылку:</p>
                        <h3>  https://bestofblockchain.org/course_access.php ";
$footer = $footer."</h3>
						<p> Надеемся новые знания помогут вам в реализации ваших планов!   </p>  !";	
	
//Create a new PHPMailer instance
		$mail = new PHPMailer;
//Tell PHPMailer to use SMTP
		 $mail->isSMTP();
	//	$mail->isSMTP(true);
//Enable SMTP debugging
// 0 = off (for production use)
// 1 = client messages
// 2 = client and server messages
		$mail->SMTPDebug = 0;
//Set the hostname of the mail server
		// $mail->Host = 'smtp.zoho.com';
		$mail->Host = 'smtp.zoho.eu';
//Set the SMTP port number - likely to be 25, 465 or 587
		$mail->Port = 587; // 587
		$mail->SMTPSecure = 'tls';
		$mail->CharSet = 'UTF-8';
		
		
//Whether to use SMTP authentication
		$mail->SMTPAuth = true;
//Username to use for SMTP authentication
		// $mail->Username = 'no_reply@x-garant.com';
					$mail->Username = 'admin@bestofblockchain.org';
//Password to use for SMTP authentication
		//$mail->Password = 'NO_Reply#456';
				$mail->Password = 'ZOHOadmin#44';
//Set who the message is to be sent from
		$mail->setFrom('no_reply@bestofblockchain.org', 'BESTofBLOCKCHAIN');
//Set an alternative reply-to address
		$mail->addReplyTo('no_reply@bestofblockchain.org', 'BESTofBLOCKCHAIN');
//Set who the message is to be sent to
		$mail->addAddress($email, $email);
//Set the subject line
		$mail->Subject = 'BESTofBLOCKCHAIN.ORG (РЕГИСТРАЦИЯ).';
//Read an HTML message body from an external file, convert referenced images to embedded,
//convert HTML into a basic plain-text alternative body
// $mail->msgHTML(file_get_contents('registration_email.html'), __DIR__);

		// if ($id = "reg") $mail->Body "$intro_reg $key $end";
		$mail->Body = "$header $link  $footer";
		
//Replace the plain text body with one created manually
	$mail->AltBody = 'YOUR PROGRAMM DOESNT SUPPORT HTML FORMAT :(';
//Attach an image file
// $mail->addAttachment('images/phpmailer_mini.png');
//send the message, check for errors
$sent = $mail->Send();