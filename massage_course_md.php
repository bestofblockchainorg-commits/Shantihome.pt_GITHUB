<?php

// ============= SET COOKIE ==============
$cookie_name = 'user_id';
if (!isset($_COOKIE[$cookie_name])) {
   $cookie_value = time();
	//	setcookie($cookie_name, $cookie_value, time() - 3600); // - 1 day
		setcookie($cookie_name, $cookie_value, time() + (86400), "/"); // 86400 = 1 day
		}


if ((!empty($_POST["maddress"])) && (isset($_COOKIE[$cookie_name]))) { 
$email = $_POST["maddress"];
$text = "NEW SUBSCRIBER: \n $email";
	$data = array(
       		    'chat_id' => '1044661040',
        		'text' => $text,
   //     'disable_web_page_preview' => urlencode($disable_web_page_preview),
   //   'reply_to_message_id' => urlencode($reply_to_message_id),
   //     'reply_markup' => urlencode($reply_markup)
    );
	//  $url = "https://api.telegram.org/bot580351277:AAFCQ5SC_rc07WN5ITm7NHUIDsMgYrHfK8Y/sendMessage";
	//	$url = "https://api.telegram.org/bot2101786189:AAGRVMt9ShoCyMf-ORy0Da4SS1vx7QEuP9k/sendMessage"; // xgarant BOT
//	$url = "https://api.telegram.org/bot623261539:AAE6gWaW5asZWNKAPIi5Vq4anp4PdijW_4U/sendMessage";
	//	$url = "https://api.telegram.org/bot5215484214:AAF2uyfKDp-Jb74qjnzt8mdJfyr7ztrnKAA/sendMessage"; // xgarant waiting list Bot
	//	$url = "https://api.telegram.org/bot5229587523:AAEy1cCUOLv1xIt0sftb8tdxTC4A7zzTJ54/sendMessage"; // xgarant Auth and GENERAL BOT
$url = "https://api.telegram.org/bot2101786189:AAGRVMt9ShoCyMf-ORy0Da4SS1vx7QEuP9k/sendMessage"; 
	//  open connection
	$ch = curl_init();
	//  set the url
	curl_setopt($ch, CURLOPT_URL, $url);
	//  number of POST vars
	curl_setopt($ch, CURLOPT_POST, count($data));
	//  POST data
	curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
	//  To display result of curl
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
	//  execute post
	$result = curl_exec($ch);
	//  close connection
	curl_close($ch);
	// var_dump($result);

 echo  "<script>window.location = '#subscribed'</script>";

}
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
 <!--  SEO TAGS -->  
        <title>Курсы Тайского Массажа в Кишиневе | Обучение 1–2 Уровень + Сертификат</title>
  		<meta name="description" content="Профессиональные курсы тайского массажа в Кишинёв. Обучение 1 и 2 уровням для начинающих и практикующих массажистов. Сертификат массажиста, практика, современные техники Thai Yoga Massage.">
  		<meta name="keywords" content="тайский массаж Кишинев, курсы тайского массажа, обучение тайскому массажу, курсы массажа Молдова, сертификат массажиста, thai massage course Chisinau, thai massage Moldova, обучение массажу с нуля, thai yoga massage, spa massage training, массажист обучение, профессиональные курсы массажа, тайский массаж 1 уровень, тайский массаж 2 уровень, школа массажа Кишинев, wellness обучение, bodywork course, диплом массажиста."/>
        <meta name="author" content="Shantihome - Yoga studio Madeira Funchal" />

    <!-- OPEN GRAPH --> 
		<meta property="og:title" content="Курсы Тайского Массажа в Кишиневе | Обучение 1–2 Уровень + Сертификат" />
		<meta property="og:description" content="Профессиональные курсы тайского массажа в Кишинёв. Обучение 1 и 2 уровням для начинающих и практикующих массажистов. Сертификат массажиста, практика, современные техники Thai Yoga Massage.">
		<meta property="og:type" content="article" />
		<meta property="og:url" content="https://shantihome.pt" />
		<meta property="og:image" content="https://shantihome.pt/assets/img/course_1.webp" />

        <link rel="icon" type="image/x-icon" href="assets/img/favicon.ico" />
        <!-- Font Awesome icons (free version)-->
        <script src="https://use.fontawesome.com/releases/v6.1.0/js/all.js" crossorigin="anonymous"></script>
        <!-- Google fonts-->
        <link href="https://fonts.googleapis.com/css?family=Varela+Round" rel="stylesheet" />
        <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet" />
        <!-- Core theme CSS (includes Bootstrap)-->
        <link href="css/styles2.css" rel="stylesheet" />
       <style>
/* Header Parallax Element Style*/ 
.paral {
min-height: 300px;
background-attachment: fixed;
background-size: cover;
background-position: 50% 50%;
}

/* Paragrapgh for Parallax Section */ 
.paral p {
font-size: 24px;
color:#f5f5f5;
text-align: center;
line-height: 60px;
}

/* Heading for Parallax Section */ 
.paral h1 {
color: rgba(255, 255, 255, 0.8);
font-size: 60px;
text-align: center;
padding-top: 60px;
line-height: 100px;
}

/* Image for Parallax Section */ 
.paralsec {
background-image: url("assets/img/main_bg1.jpeg");
}

.paralsec1 {
background-image: url("assets/img/main_bg1.jpeg");}

.paralsec2 {
background-image: url("assets/img/main_bg1.jpeg");
}

/* Add more images for more sections */

/* Remove Bottom Margin from Jumbotron */
.jumbotron{margin-bottom: 0;}

/* Footer */
.wn-footer {
padding: 2.5rem 0;
text-align: center;
color: white;
background-color: #607D8B;
border-top: .05rem solid #e5e5e5;
}

.wn-footer a {
color: yellow;
}
</style>
    </head>
    
    <body id="page-top">
       
    <?php include ('main_menu.php'); ?>
 
        <!-- Masthead-->
        <header class="masthead" style="background: linear-gradient(to bottom, rgba(0, 0, 0, 0.5) 0%, rgba(0, 0, 0, 0.8) 90%, #000 100%), url(assets/img/main_bg1.jpeg);">
            <div class="container px-4 px-lg-5 d-flex h-100 align-items-center justify-content-center">
	 
			<div class="text-center ">
				<p class="text-center text-white-50 mb-0 pb-0 h3" style="font-size: 2em;">  ТАЙСКИЙ МАССАЖ ОБУЧЕНИЕ</p>
                <p class="h4 text-white-50 text-center mt-2 mb-0 pb-0" style="font-family: Optima, sans-serif;">Август, 2026 </p>

                  <p class="text-center text-white-50 mt-0 pt-0 mb-0 pb-0"> <hr class="mt-0 pt-0 text-white-50"> </p>
                      
  <p class="h3 text-white-50" style="font-family: Optima, sans-serif;">Уровень 1-2 с Международной Сертификацией</p>
  <p class="h4 text-white-50 text-center mt-3" style="font-family: Optima, sans-serif; ">Кишинев, Молдова</p> 
 <!-- <p class=" text-white-50" style="font-family: Optima, sans-serif;">Yoga Retreats</p> -->
  
                     
              <div class="text-center">   <img src="https://ojin.cz/wp-content/uploads/arrow-down.gif" style="height: 50px;"> </div>
                    </div>
            </div>
        </header>
    
    <div class="container">    
        <!-- YOGA and Madeira -->
        <div class="container px-4 px-lg-5">
                <div class="row gx-4 gx-lg-5">
                    <div class="col-md-10 col-lg-8 mx-auto text-center">
                        <h2 class="mt-5 mb-2 text-uppercase text-primary">О КУРСЕ</h2>
                    <p class="h5"> <span class="fw-bold">  Погрузитесь в искусство осознанного прикосновения.</p>
                    <p>Этот курс Тайского массажа по программе ITM School Chiang Mai, Thailand дает прочную основу основу для личной практики и профессиональной работы с телом.
Подходит как новичкам, так и практикующим массажистам, йога-преподавателям, телесным терапевтам.  </p>

<p>В основе курса лежит северный стиль Чиангмая- мягкий, плавный,
вдохновленный йогой, с фокусом на растяжки, работу с дыханием и
энергетическими каналами тела.</p>


<p>После уровней 1+2 вы сможете проводить полноценный 2-часовой сеанс в
четырех позиция, подбирать техники для разных категорий клиентов( в
т.ч. беременных, пожилых, людей с особенностями) и уметь адаптировать
массаж под индивидуальные потребности.</p>
                    
                    
                    

<!-- <h6><a href="schedule.php">Please check Schedule and Prices</a>.</h6>
 <a class="btn btn-primary mt-4" href="schedule.php">BOOK NOW</a>  -->
                <?php include ('contact_button_course_ru.php');?>


               </div>
            </div>
         </div>              
                        
                        
        
        <!-- ABOUT -->
        <section class="projects-section bg-light mb-0 mt-3" id="about" style="padding-bottom: 3rem; padding-top: 3rem; ">
            <div class="container px-4 px-lg-5">
                <!-- Featured Project Row-->
                <div class="row gx-0 mb-4 mb-lg-5 align-items-center">
                    <div class="col-xl-4 col-lg-4 text-center align-text-top"><img class="img-fluid " src="https://shantihome.pt/assets/img/course_1.webp"  alt="Madeira Yoga Classes in Funchal" style="margin-top: 0px"/></div>
                    <div class="col-xl-8 col-lg-8">
                        <div class="mx-3 text-lg-left container">
                            <h3 class="text-center text-uppercase text-primary mt-4 mb-3"> ПРОГРАММА И УРОВНИ</h3>
 <p class="mb-3 р4 h4"> 
 <strong>УРОВЕНЬ 1 -</strong> основа традиционного Тайского Массажа. </p>

<ul class="h6"> <li> <strong>История и философия Тайского Массажа. Особенности стиля школы ITM Chiang-Mai</strong></li> 
<li> <strong> Принципы работы с телом и энергетическими потоками.</strong> </li>
<li> <strong> Техники Массажа рук, ног, стоп, живота, шейно-воротниковой зоны.</strong> </li>
<li> <strong> Положение лежа на спине.</strong> </li>
<li> <strong>30 часов практики.</strong>  </li>
</ul>
                                  
   <div class="h5">  <i class="fa fa-calendar text-primary" aria-hidden="true"></i> ДАТА: 4-7 Августа, 2026 </div>
     <div class="h5">  <i class="fa fa-eur text-primary" aria-hidden="true"></i>
 ЦЕНА: 650 € <span class="small">(600 € при бронировании до 4 Июня.)</span></div> 
                             
                        
                        <p class="h5 mt-3 fw-u">ЧТО ВКЛЮЧЕНО: </p>
         <ul class="h6"> <li> <strong>Учебное пособие</strong></li> 
<li> <strong>Сертификат ITM</strong> </li>
<li> <strong>Фото-Видео для соц. сетей</strong> </li>
<li> <strong>30 часов практики</strong>  </li>
</ul>               
                   
                       <!--   DIVIDER -->        
<div class="mb-0 mt-4 ">
  <div class="row">
         <div class="col-5">  <hr> </div> 
         <div class="col-2 px-1 text-center"> <img src="assets/img/devider_massage.webp" style="height: 40px;" alt="Yoga Madeira delimiter"> </div>
         <div class="col-5"> <hr>  </div> 
       
  </div>
 </div>
                   
                   
                <p class="mt-4 mb-3 р4 h4">    <strong>УРОВЕНЬ 2 -</strong> полноценная практика и работа с любым 'ресивером'. </p>

<ul class="h6"> <li> <strong>Расширенные техники и растяжки. </strong></li> 
<li> <strong> Положение на животе, на боку и сидя.</strong> </li>
<li> <strong> Построение целостной сессии.</strong> </li>
<li> <strong>Подготовка к профессиональной работе.</strong>  </li>
<li> <strong>30 часов практики.</strong>  </li>
</ul>
                                  
   <div class="h5">  <i class="fa fa-calendar text-primary" aria-hidden="true"></i> ДАТА: 11-14 Августа, 2026 </div>
     <div class="h5">  <i class="fa fa-eur text-primary" aria-hidden="true"></i>
 ЦЕНА: 650 € <span class="small">(600 € при бронировании до 11 Июня.)</span></div> 
                             
                        
                        <p class="h5 mt-3 fw-u">ЧТО ВКЛЮЧЕНО: </p>
         <ul class="h6"> <li> <strong>Учебное пособие</strong></li> 
<li> <strong>Сертификат ITM</strong> </li>
<li> <strong>Фото-Видео для соц. сетей</strong> </li>
<li> <strong>30 часов практики</strong>  </li>
<li> <strong>Онлайн профиль выпускника</strong>  </li>
</ul>               
  
<div class="alert alert-primary" role="alert">
 <p class="h6">-  При регистрации на оба Уровня предоставляется  скидка 100 € от общей суммы.</p>
 <p class="h6 mt-0">-  Регистрации по предоплате.  </p>              
        </div>           
                   
 
                    </div>

                </div>
                 <?php include ('contact_button_course_ru.php');?>

            </div>
         </div>    
         </section>   
         
         <!--   DIVIDER -->        
<div class="mb-4 mt-4 container">
<div class="row">
         <div class="col-5">  <hr> </div> 
         <div class="col-2 text-center"> <img src="lotus.png" style="height: 40px;" alt="Funchal Yoga Madeira flower"> </div>
         <div class="col-5"> <hr>  </div> 
       
 </div>
 </div>            
 
 <section class="projects-section mb-0 pb-0 mt-0 pt-0" id="#Courses" style="padding-bottom: 3rem; padding-top: 3rem; ">
              <div class="container px-4 px-lg-5">   
                <div class="text-center text-lg-left mt-0 pt-0" id="Classes">
			<h4 class="text-primary">СЕРТИФИКАЦИЯ </h4>
			<p class="h6"> <i class="fa fa-graduation-cap text-primary" aria-hidden="true"></i>
Международный сертификат школы ITM Chiang-Mai признанный Министерством Образования Тайланда.</p>
<div class="text-primary h3 mt-4 mb-0 pb-0"> <i class="fa fa-exclamation-triangle" aria-hidden="true"></i>
</div>
<p class="mt-1 h6">Просим учесть, что наши сертификаты проделывают длинный путь из Тайланда, поэтому бумажная версия Сертификата прибудет с задержкой. Электронная версия выдается после успешного завершения курса.</p>
			
			

  			</div>
        </div>
     </div>   
</section>
         
         
         
<!--   DIVIDER -->        
<div class="mb-4 mt-4 container">
<div class="row">
         <div class="col-5">  <hr> </div> 
         <div class="col-2 text-center"> <img src="lotus.png" style="height: 40px;" alt="Funchal Yoga Madeira flower"> </div>
         <div class="col-5"> <hr>  </div> 
       
 </div>
 </div>            
 
  <section class="projects-section mb-0 pb-0 mt-0 pt-0" id="#Courses" style="padding-bottom: 3rem; padding-top: 3rem; ">
              <div class="container px-4 px-lg-5">   
                <div class="text-center text-lg-left mt-0 pt-0" id="Classes">
			<h4 class="text-primary">О ПРЕПОДАВАТЕЛЕ </h4>
		<?php include('certificates_ru.php'); ?>
			

   <div class="text-center mt-3"> <a class="btn btn-primary" href="about.php">Подробнее</a> </div>

  			</div>
        </div>
</section>
 
 
 
 
 

<!-- Add More Parallax Sections Here -->
<!--   DIVIDER -->        
<div class="mb-4 mt-4 container">
  <div class="row">
         <div class="col-5">  <hr> </div> 
         <div class="col-2 text-center"> <img src="lotus.png" style="height: 40px;" alt="Yoga Madeira delimiter"> </div>
         <div class="col-5"> <hr>  </div> 
       
  </div>
 </div>
  
  
  <!-- GALLERY 
  <section class="projects-section pb-0 mb-0 mt-4 pt-4" id="gallery" >
              <div class="container px-4 px-lg-5">   
              <h3 class="text-primary text-center"> UPCOMING COURSES </h3>
                <div class="text-center text-lg-left mt-0 pt-0" >
                
<p>Foundation of Thai massage Level 1+2 - weekend courses January 17-18,
24-25,31, February 1,7-8 PT Funchal, Madeira, Portugal</p>


<p>Workshop Pha Khao Ma stretches- February 15 EN Funchal, Madeira, Portugal</p>

<p>Thai massage Level1- February 16-19 EN Funchal, Madeira, Portugal</p>

<p>Thai massage Level2 -February 23-26 EN Funchal, Madeira Portugal</p>


<p>Thai massage Level1 - March 16-19 EN Zurich, Switzerland</p>

<p>Thai massage Level2 - April 13-16 EN Zurich, Switzerland</p>


<p>Thai massage Level1 - July 27-30 RU Chisinau, Moldova</p>

<p> Workshop Yoga assisted stretches -August 1-2

RU Chișinău, Moldova </p>       
                </div>
     </div>
   </section>    -->
   
   
   <?php include ('massage_course_timetable.php');?>
   
   
   
   
   
   
   
  
<?php include ('footer_main.php');?>
