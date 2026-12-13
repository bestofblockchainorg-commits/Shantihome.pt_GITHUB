<?php

//if (!isset($_COOKIE['formus'])) {
  
// }
// ================= ENCRYPTION ===============
function EnCription($data) {
			$ciphering = "AES-128-CTR";
			$options = 0;
			$encryption_iv = '1234567891011121';// Non-NULL Initialization Vector for encryption 
			$encryption_key = "d65df7yf8g9"; // Store the encryption key
			$encryption = openssl_encrypt($data, $ciphering, $encryption_key, $options, $encryption_iv); 
         //   return urlencode($encryption);
          return $encryption;				
  }
 
//------ DECRYPTION FUNCTION ---------
function DeCription($data) {
		//	$data = urldecode($data);
			$ciphering = "AES-128-CTR";
			$options = 0;
			$decryption_iv = '1234567891011121';// Non-NULL Initialization Vector for encryption 
			$decryption_key = "d65df7yf8g9"; // Store the encryption key
		$decryption=openssl_decrypt ($data, $ciphering, $decryption_key, $options, $decryption_iv);
        return $decryption;			
  }

// ================= ENCRYPTION ===============
function EnCription1($data) {
			$ciphering = "AES-128-CTR";
			$options = 0;
			$encryption_iv = '1234567891011121';// Non-NULL Initialization Vector for encryption 
			$encryption_key = "d65df7yf8g9sed"; // Store the encryption key
			$encryption = openssl_encrypt($data, $ciphering, $encryption_key, $options, $encryption_iv); 
         //   return urlencode($encryption);
          return $encryption;				
  }
 
//------ DECRYPTION FUNCTION ---------
function DeCription1($data) {
		//	$data = urldecode($data);
			$ciphering = "AES-128-CTR";
			$options = 0;
			$decryption_iv = '1234567891011121';// Non-NULL Initialization Vector for encryption 
			$decryption_key = "d65df7yf8g9sed"; // Store the encryption key
		$decryption=openssl_decrypt ($data, $ciphering, $decryption_key, $options, $decryption_iv);
        return $decryption;			
  }

// -------- NO DASH FUNCTION --------
function NoDash($string_dash){
          $new_val = str_replace('|', '', $string_dash);
          return $new_val;
}
