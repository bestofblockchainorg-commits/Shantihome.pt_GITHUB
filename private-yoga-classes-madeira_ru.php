<?php 
 error_reporting(E_ALL);
 ini_set('display_errors', 1);
 
$base_page = "private-yoga-classes-madeira";
$language = "ru";
$current_page = $base_page."_".$language.".php";
$source_page = "pages/".$base_page.".php";
$en_flag = "🇬🇧";
$en_link = $base_page."_en.php";
// $ru_flag = "🇷🇺";
// $ru_link = $base_page."_ru.php";
 $pt_flag = "🇵🇹";
 $pt_link = $base_page."_pt.php";

$lang_file = "$language.php";

require ("$lang_file");

require ("$source_page");