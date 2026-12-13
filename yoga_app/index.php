<?php

// ERROR DISPLAY
 error_reporting(E_ALL);
 ini_set('display_errors', 1);

// -------- CHECK IF NOT BOT ---------
/* if (isset($_SERVER['HTTP_X_FORWARDED_FOR'] ) ) {
	$http_x_headers = explode( ',', $_SERVER['HTTP_X_FORWARDED_FOR'] );

	$_SERVER['REMOTE_ADDR'] = $http_x_headers[0];
}
 $ip = $_SERVER["REMOTE_ADDR"];
 $validip = filter_var($ip, FILTER_VALIDATE_IP);
// echo $validip;
 if ($validip == FALSE) { 
			header("Location: https://storage.googleapis.com/support-forums-api/attachment/thread-9468468-13732603866593374138.png");
			die();
		} */	

require('_functions.php');		
		
// LANGUAGE
$cookie_name = "language_default";

if (isset($_GET['language'])) { 
// echo "OK!!";
	$language = ($_GET['language']); 
	$cookie_value = $language;
    setcookie($cookie_name, $cookie_value, time() + (86400 * 2000), "/");
 	$lang_file = $language.".php";
 	}

if((!isset($_COOKIE[$cookie_name])) && (!isset($_GET['language']))) {
	$language = "ru";
    $cookie_value = $language;
    setcookie($cookie_name, $cookie_value, time() + (86400 * 2000), "/");
    $lang_file = "ru.php";
 //   $header_file = "header_ru.php";
   
} 
if ((isset($_COOKIE[$cookie_name])) && (!isset($_GET['language']))) {
$language = $_COOKIE[$cookie_name];
$lang_file = "$language.php";
//$header_file = "header_$language.php";
}


// require ("$lang_file");

 $actual_link = "$_SERVER[HTTP_HOST] $_SERVER[REQUEST_URI]";
//echo  $actual_link;
$user_cookie_name = "hash_user_id";

// ====== LOGOUT ========
 if (stripos($actual_link, 'logout') !== false) { 
 	 setcookie("hash_user_id", "oeiouhdowie", time() + (86400 * 2000), "/");
 //	 $user_id = DeCription1($_COOKIE[$user_cookie_name]);
 	 unset($_COOKIE["hash_user_id"]);
 //	 $not_active_email = DellActiveEmail($user_id);

// 	echo "KOKY DEAD!";
include('index_top.php');
include('login.php');
include('index_bottom.php');
exit;	}

// echo "COOKIE =  -$user_cookie_name - ".$_COOKIE[$user_cookie_name]."<hr>";

// print_r($_COOKIE);
// ======= GET LOGIN PAGE =========



if (!isset($_COOKIE[$user_cookie_name])) {
// echo "NOT SET";
include('index_top.php');
include('login.php');
include('index_bottom.php');
exit;
}



// ======= USER AUTHORISED ==========
if (isset($_COOKIE[$user_cookie_name])) {
$user_id1 = DeCription1($_COOKIE[$user_cookie_name]);
$user_id2 = explode("|", $user_id1);
if (!empty($user_id2[1])) { $user_id = $user_id2[1];
// echo "USER_ID = $user_id";

if (filter_var($user_id, FILTER_VALIDATE_EMAIL)) {
// ====== GET THE PAGE =========

 $page = "dashboard.php";
 if (stripos($actual_link, 'register') !== false) $page = "register.php";
 if (stripos($actual_link, 'login') !== false) $page = "login.php";
 if (stripos($actual_link, 'dashboard') !== false) $page = "dashboard.php";
 if (stripos($actual_link, 'profile') !== false) $page = "profile.php";
 if (stripos($actual_link, 'proimage') !== false) $page = "proimage.php";
 if (stripos($actual_link, 'eventimage') !== false) $page = "eventimage.php";
 if (stripos($actual_link, 'geoimage') !== false) $page = "geoimage.php";
 if (stripos($actual_link, 'listmasters') !== false) $page = "listmasters.php";
 if (stripos($actual_link, 'listevents') !== false) $page = "listevents.php";
 if (stripos($actual_link, 'listgeo') !== false) $page = "listgeo.php";
 if (stripos($actual_link, 'listoperations') !== false) $page = "listoperations.php";
 if (stripos($actual_link, 'addevent') !== false) $page = "addevent.php";
 if (stripos($actual_link, 'editevent') !== false) $page = "editevent.php";
 if (stripos($actual_link, 'newgeo') !== false) $page = "addgeo.php";
 if (stripos($actual_link, 'test') !== false) $page = "test.php";
 if (stripos($actual_link, 'showevent') !== false) $page = "showevent.php";


//if ($page == "addevent.php")    include('index_top_addevent.php');
//else { include('index_top.php'); }

include('index_top.php');
include('index_menu.php');
include ("$page");

//if ($page == "addevent.php")  include('index_bottom_addevent.php');
//else { include('index_bottom.php'); }
include('index_bottom.php');
exit;
}
}
// ----- NOT an EMAIL --------
//if (!filter_var($user_id, FILTER_VALIDATE_EMAIL)) {
include('index_top.php');
include('login.php');
include('index_bottom.php');
// }
} // END USER AUTHORISED
?>

