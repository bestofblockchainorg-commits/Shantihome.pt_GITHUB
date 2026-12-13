<?php


// $email = $_POST['email'];
// $id = "reg";
// $key ="SOME KEY";

// ============== REGISTRATION EMAIL FUNCTION ===============
// function RegistrationEmail ($email, $id, $key) {
 		use PHPMailer\PHPMailer\PHPMailer;

		require_once('emails/phpmail/PHPMailer.php');
		require_once('emails/phpmail/SMTP.php');
		require_once('emails/phpmail/Exception.php');
// CREATE TEXT MESSAGES
$intro_lost_pass = "HELLO! <br>
You have recieved this email because You have indicated this email at X-GARANT.com. Someone, we hope You have asked to change password from Your account: 
<br> IP: $ip <br> Please follow the link below to reset Your passsword: <br> $link <br>";

$end = "If this letter is a mistake, please ignore it or contact X-GARANT.com team! \n
Thanks!";
		
	
//Create a new PHPMailer instance
	//	use PHPMailer\PHPMailer\PHPMailer;
		$mail = new PHPMailer;
//Tell PHPMailer to use SMTP
		$mail->isSMTP();
//Enable SMTP debugging
// 0 = off (for production use)
// 1 = client messages
// 2 = client and server messages
		$mail->SMTPDebug = 0;
//Set the hostname of the mail server
		$mail->Host = 'smtp.zoho.com';
//Set the SMTP port number - likely to be 25, 465 or 587
		$mail->Port = 587;
//Whether to use SMTP authentication
		$mail->SMTPAuth = true;
//Username to use for SMTP authentication
		// $mail->Username = 'no_reply@x-garant.com';
					$mail->Username = 'climanso@gmail.com';
//Password to use for SMTP authentication
		//$mail->Password = 'NO_Reply#456';
				$mail->Password = 'ZOHOadmin#123';
//Set who the message is to be sent from
		$mail->setFrom('no_reply@x-garant.com', 'X-GARANT');
//Set an alternative reply-to address
		$mail->addReplyTo('no_reply@x-garant.com', 'X-GARANT');
//Set who the message is to be sent to
		$mail->addAddress($email, $email);
//Set the subject line
		$mail->Subject = 'X-GARANT.com (LOST PASSWORD e-mail)';
//Read an HTML message body from an external file, convert referenced images to embedded,
//convert HTML into a basic plain-text alternative body
// $mail->msgHTML(file_get_contents('registration_email.html'), __DIR__);

		// if ($id = "reg") $mail->Body "$intro_reg $key $end";
		$mail->Body = "$intro_lost_pass <br>  <br> $end";
		
//Replace the plain text body with one created manually
	$mail->AltBody = 'This is a plain-text message body';
//Attach an image file
// $mail->addAttachment('images/phpmailer_mini.png');
//send the message, check for errors
$sent = $mail->Send();
//if (!$mail->send()) {
// 				   echo 'Mailer Error: ' . $mail->ErrorInfo;
//						} 
//	else 	{
//    		echo 'OK';
//			}

// $data = "$email  $id | $key ";
// return ($data);	
//}
