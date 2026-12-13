<?php

// ERROR DISPLAY
 error_reporting(E_ALL);
 ini_set('display_errors', 1);
  
// }
// echo $_COOKIE['formus'];

	if (!empty($user_id)) { echo "<script> window.location.replace('?dashboard') </script> "; die(); }



//------ AUTHORISE FUNCTION ---------
function UserAuthorise($email) {
			$u_file = "_users/access_pin.txt";
			$all_data = file($u_file);
			$time_now = time();
			$i=0;
			foreach ($all_data as $line) {
			$user_data = explode("|", $line);
			  if ($user_data[0] == $email) {
			  	$time_dif = $time_now-$user_data[2];
		//	echo "$time_now - $user_data[2]"; exit;
			  		if ($time_dif < 120) { $rest = 120-$time_dif; return $rest;  }
			  	if ($time_dif > 120) { unset ($all_data[$i]); file_put_contents($u_file, $all_data);  //return $user_data[0]; 
			  	}				
}
		$i++;	
}
// return $email;
}

// ======== USER NEW TOKEN ===========
function UserNewToken($id, $hash) {
				$token_file = "_users/access_pin.txt"; 	
				$all_tokens = file($token_file);
				$i = 0;		
				$six_digit_random_number = random_int(100000, 999999);
				foreach($all_tokens as $token_id) {
			$token_data = explode('|', $token_id);
			$email = $token_data[0];
			$check_token = $token_data[1];
			$token_time = $token_data[3];
				if ($email == $id) {
				  $all_tokens[$i] = $id."|".$hash."|".time()."|$six_digit_random_number|0|\n";
				file_put_contents($token_file, $all_tokens, LOCK_EX);	
				return $six_digit_random_number;  				  
				}				
				$i++;			
	}
					  $new_line = $id."|".$hash."|".time()."|$six_digit_random_number|0|\n";
					  file_put_contents($token_file, $new_line, FILE_APPEND | LOCK_EX );
					  return $six_digit_random_number;
}


function ValidateToken($token)	{
			$token_file = "_users/access_pin.txt";
			$all_tokens = file($token_file);
			foreach ($all_tokens as $token_id)  {
						$token_data = explode('|', $token_id);
					//	$email = $token_data[0];
						$check_token = $token_data[1];
						$token_time = $token_data[2];
			//			echo "TOKEN_TIME = $token_time";
							if ($check_token == $token) {
								$now_time = time();
							  $expiry_token = ($now_time - $token_time);
			//				 echo "<hr>".$expiry_token."- TIME DIFF";
							  if ($expiry_token <= "600") { 
						//	  	$id = $email;  
							  	$id = "ok"; 
							//  	$user = $email; 
							//  	$pin_gen = $token_data[3];
							  	}
							  else { $id = "expired";  //$auth_status = "0"; 
							  }
							  return $id;
							}					
}
}

function ValidatePin ($token, $pin)	{
			$token_file = "_users/access_pin.txt";
			$all_tokens = file($token_file);
			foreach ($all_tokens as $token_id) 
					{
						$token_data = explode('|', $token_id);
						$email = $token_data[0];
						$check_token = $token_data[1];
						$token_time = $token_data[2];
			//			echo "TOKEN_TIME = $token_time";
							if ($email == $token) {
								$now_time = time();
							  $expiry_token = ($now_time - $token_time);
					//		 echo "<hr>".$expiry_token."- TIME DIFF $pin == $token_data[3] ||| ";
							  if (($expiry_token <= "600") && ($pin == $token_data[3])) { 
							  	$id = "ok";  
							  return $id;	

							  	}
							  
							}			
}
$id = "no";
						return $id;	

}	

function AddPinCount ($token) {
		$token_file = "_users/access_pin.txt";
			$all_tokens = file($token_file);
			$i=0;
			foreach ($all_tokens as $token_id) 
					{
						$token_data = explode('|', $token_id);
					if ($token_data[1] == $token) {
						$token_data[4]--;
						$all_tokens[$i] = implode("|", $token_data);
						file_put_contents($token_file, $all_tokens);
						return $i;
						}
					$i++;
					}
			}		



// ==================== end functions =============================

// ------- CHECK 1 STEP --------
if ((!empty($_POST['eml'])) && (!empty($_POST['form_id'])) &&  (filter_var($_POST['eml'], FILTER_VALIDATE_EMAIL)) && (isset($_COOKIE['formus'])))  {
// echo "GOOD EMAIL";
$time = time();

$form_check = DeCription($_POST['form_id']);
$cookie_id = $_COOKIE['formus'];
$diff = ($time - $form_check);
$user = $_POST['eml'];
// echo "<hr>$form_check == $cookie_id | $diff<hr>";
if (($form_check == $cookie_id) && ($diff < 100)) {

// ----- Get + save ne PIN -------
$new_pin = UserNewToken($user, 'hash');
// ----- SEND EMAIL ----------
// echo "SEND EMAIL!";
// exit;
 include('_emails/email_pin.php');

}
} // ----- END SEND EMAIL WITH PIN ------- 


// ------- CHECK 2 STEP --------
if ((!empty($_POST['pin'])) && (isset($_COOKIE['formus'])) && (!empty($_GET['id'])))  {
$user = DeCription($_GET['id']);
$pin = $_POST['pin'];
$time_now = time();
$form_time = $_COOKIE['formus'];
$difference = ($time_now - $form_time);

// -----  CHECK number of attempts 
$u_file = "_users/access_pin.txt";
			$all_data = file($u_file);
			$time_now = time();
			$i=0;
			foreach ($all_data as $line) {
			$user_data = explode("|", $line);
			  if ($user_data[0] == $user) {
			  $attempt = $user_data[4]+1;
			  $all_data[$i] = $user_data[0]."|".$user_data[1]."|".$user_data[2]."|".$user_data[3]."|".$attempt."|\n";  
			$ress =  file_put_contents($u_file, $all_data);
			
	//		echo "<hr>WRITTEN DATA $all_data[$i] ||$ress <hr>";
		
			$attempts_left = 3-$attempt;
			
			
			
}
		$i++;	
}

	$all_data = file($u_file);
			var_dump($all_data);

// echo "<hr>ATTEMPT = $attempt<hr>";

if (($difference < 300) && ($attempt < 3)) {
 echo "VALIDATING PIN $user, $pin<hr>";
$pin_check = ValidatePin ($user, $pin);

if ($pin_check == "ok") {
	echo $pin_check."-status <hr> $user = USR <hr>";
   $data_to_encrypt = $pin."|".$user."|";
    $cookie_user_data = EnCription1($data_to_encrypt);
    setcookie('hash_user_id', $cookie_user_data, time() + (86400 * 2000), "/");
	}
}
else { $pin_check = "no";  echo "PIN NO";}

if ($difference > 300) $error = "timeout";
if ($attempts_left < 1) $error = "attempts";

}

?>


<div class="col-12">
                        <div class="card">
                            <div class="card-body text-center">
                                <h4 class="card-title">LOG-IN</h4>
   <?php 
// ========  1 STEP ===============
if ((empty($_POST['eml'])) && (empty($_POST['pin'])))  {
	 $now = time();
  $cookie_name = "formus";
   
if (isset($_COOKIE['formus'])) {
	$cookie_diff = ($now - $_COOKIE['formus']);
	if ($cookie_diff < 120) $error = "timespan";
	}
   
   
 if (empty($error))   setcookie($cookie_name, $now, time() + (86400 * 1), "/");


// ====== GENERATE FORM ID ======
$now=time();
$form_id = EnCription($now);
// echo "<hr>$form_id - id";

if (!empty($error))  {
$timer_time = 120 - $cookie_diff;
$timer_time1 = $timer_time*1000;

?>
<script>
function startTimer(duration, display) {
    var timer = duration, minutes, seconds;
    setInterval(function () {
        minutes = parseInt(timer / 60, 10);
        seconds = parseInt(timer % 60, 10);

        minutes = minutes < 10 ? "0" + minutes : minutes;
        seconds = seconds < 10 ? "0" + seconds : seconds;

        display.textContent = minutes + ":" + seconds;

        if (--timer < 0) {
            timer = duration;
        }
    }, 1000);
}

window.onload = function () {
    var fiveMinutes = <?php echo $timer_time;?>,
        display = document.querySelector('#time');
    startTimer(fiveMinutes, display);
};

window.setTimeout( function() {
  window.location.reload();
}, <?php echo $timer_time1;?>);
</script>


<?php
	echo "<p> You can send another email in <span id=\"time\">00:00</span> minutes! </p>";

}
 if (empty($error)) {
 ?>                            
                               
                                <p class="text-muted">Use your contact email to log-in.</p>
                                <div class="basic-form text-center">
                                    <form action="?login" method="POST">
                                         <div class="form-group ">
                                            <div class="col-lg-6 mx-auto">
                                                <input type="email" name="eml" class="form-control text-center" placeholder="Email">
                                            </div>
                                         </div>   
                                        <div class="col-lg-6 mx-auto">
                                             <input type="hidden" name="form_id" value="<?php echo $form_id; ?>">
                                            <input type="submit" class="btn btn-outline-primary form-control col-6" value="SEND">
                                        </div>
                                    </form>
                                </div>
                           
<?php 
}
			}
			
// ------ 2 STEP ----------------------			
if ((!empty($_POST['pin'])) || (!empty($_POST['eml'])))   {
   // -------- CHECK EMAIL ------
	if ((empty($_POST['pin'])) && (!empty($_POST['eml']))) echo "<p class=\"text-muted\">Check the pin-code sent to Your e-mail.</p>";
   // -------- CHECK PIN ERROR------
	if ((!empty($_POST['pin'])) && ($pin_check !== "ok")) echo "<p class=\" text-danger h6\">The PIN is wrong. Please try again.</p>";
 // -------- CHECK PIN OK------
	if ((!empty($_POST['pin'])) && ($pin_check == "ok")) { echo "<script> window.location.replace('?dashboard') </script> "; die(); }
 // -------- CHECK attempts------
	if ((!empty($error)) && ($error == "attempts")) { echo "<p class=\"text-danger h6\">NO ATTEMPTS LEFT. Try from the very beggining.</p>"; }
 // -------- CHECK attempts------
	if ((!empty($error)) && ($error == "timout")) { echo "<p class=\"text-danger h6\">NO TIME LEFT. Try from the very beggining.</p>"; }


// --------- ENCRYPT EMAIL for FORM ----------
if (!empty($_GET['id'])) $user_id = $_GET['id'];
if (empty($_GET['id'])) $user_id = EnCription($_POST['eml']);

// ---- SHOW PIN FORM -------

?>
                                
               <?php        if ((empty($_POST['pin'])) ||  ($attempt < 4)) { ?>
                                <div class="basic-form text-center">
                                    <form action="?login&id=<?php echo $user_id; ?>" method="POST">
                                         <div class="form-group">
                                            <div class="col-lg-6 mx-auto">
                                                <input type="text" name="pin" class="form-control text-center" placeholder="PIN">
                                
                        <?php        if ((!empty($attempts_left)) &&  ($attempts_left > 0))     echo "<p class=\"small text-warning\">Attempts left: <span class=\"text-danger\"> $attempts_left </span></p>"; ?>
                                           
                                            </div>
                                         </div>   
                                        <div class="col-lg-6 mx-auto">
                                            <input type="submit" class="btn btn-outline-primary form-control col-6 " value="CONFIRM">
                                        </div>
                                        <input type="hidden" name="user_id" value="<?php echo $user_id; ?>">
                                    </form>
                          <?php  } ?>          
                                    <p class="mt-3 h6"><a href="?login">Try new E-mail</a></p>
                                </div>
              



<?php
}
?>






   							 </div>
                        </div>
                    </div>       
          
                    
        