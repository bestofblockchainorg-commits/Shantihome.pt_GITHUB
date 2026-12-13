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
        <title>𝘛𝘩𝘢𝘪 𝘔𝘢𝘴𝘴𝘢𝘨𝘦 𝘚𝘤𝘩𝘰𝘰𝘭 & 𝘚𝘦𝘴𝘴𝘪𝘰𝘯𝘴 𝘢𝘯𝘥 𝘗𝘳𝘪𝘷𝘢𝘵𝘦 𝘠𝘰𝘨𝘢 𝘊𝘭𝘢𝘴𝘴𝘦𝘴 𝘪𝘯 𝘔𝘢𝘥𝘦𝘪𝘳𝘢, 𝘍𝘶𝘯𝘤𝘩𝘢𝘭.</title>
  		<meta name="description" content="Madeira Yoga studio in Funchal for individual, group and couple Yoga classes. Join our Yoga classes studio in Madeira Funchal city-center.">
  		<meta name="keywords" content="Yoga in Madeira, Yoga in Funchal, Hatha-Yoga, Thai massage, Pranayama, meditations, Flow yoga, private and group Yoga classes, Yoga studio, breathwork, outdoor Yoga classes, Yoga retreats, Yoga nature emmersion retreats in Madeira, couple Yoga, AcroYoga, Private yoga, individual yoga class."/>
        <meta name="author" content="Shantihome - Yoga studio Madeira Funchal" />

    <!-- OPEN GRAPH --> 
		<meta property="og:title" content="Madeira Yoga studio in Funchal, " />
		<meta property="og:description" content="Join Yoga classes with experienced master in the center of Funchal, Madeira.">
		<meta property="og:type" content="article" />
		<meta property="og:url" content="https://shantihome.pt" />
		<meta property="og:image" content="https://shantihome.pt/yoga/assets/img/yoga_02.png" />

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
        <header class="masthead" style="background: linear-gradient(to bottom, rgba(0, 0, 0, 0.15) 0%, rgba(0, 0, 0, 0.7) 90%, #000 100%), url(assets/img/main_bg1.jpeg);">
            <div class="container px-4 px-lg-5 d-flex h-100 align-items-center justify-content-center">
	 
			<div class="text-center ">
				<p class="text-center text-white-50 mb-0 pb-0 h3" style="font-size: 4em;">  𝕊ℍ𝔸ℕ𝕋𝕀 </p>
				<p class="text-center text-white-50 h6"> A space for body and mind to open  </p>
                  <div class="text-center text-white-50 mb-0 pb-0"> <hr> </div>
                      
  <h1 class="text-white-50" style="font-family: Optima, sans-serif;">Yoga & Thai Massage</h1>
  <h3 class="text-white-50 text-center" style="font-family: Optima, sans-serif; font-size: 25px;">Trainings • Sessions</h3> 
    <h3 class="text-white-50 text-center" style="font-family: Optima, sans-serif; font-size: 25px;">Retreats</h3> 
 <p class="text-white-50 h6 mt-3" style="font-family: Optima, sans-serif;"> Madeira, Funchal</p> 
 <!-- <p class=" text-white-50" style="font-family: Optima, sans-serif;">Yoga Retreats</p> -->
  
                      <a class="btn btn-primary rounded-pill  mt-3" href="massage_course_1.php">ॐ JOIN a COURSE ॐ</a>  
                       <?php include ('contact_button.php');?>

                  <!--    <a class="btn btn-primary" href="#Classes">LET'S PRACTISE</a>  -->
                    </div>
            </div>
        </header>
        
        <!-- YOGA and Madeira -->
        <div class="container px-4 px-lg-5">
                <div class="row gx-4 gx-lg-5">
                    <div class="col-md-10 col-lg-8 mx-auto text-center">
                        <h2 class="text-dark mt-5 mb-2 text-uppercase">Thai massage & Yoga on Madeira</h2>
                    <p class="h6 mt-4"> <span class="fw-bold"> Shantihome.pt </span>grew from things close to my heart: 
                    <span class="fw-bold">  Thai Yoga Massage, Yoga practices and the nature of Madeira Islands.</span>
                    </p> 



<!-- <h6><a href="schedule.php">Please check Schedule and Prices</a>.</h6>
 <a class="btn btn-primary mt-4" href="schedule.php">BOOK NOW</a>  -->
                <?php // include ('contact_button.php');?>


               </div>
            </div>
         </div>      
         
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
                			<h4 class="text-primary">THAI YOGA MASSAGE </h4>
              <div class="">  <img src="assets/img/thai_1.webp"  class="img-fluid d-block mx-auto mb-3 rounded-circle" width="200px;" alt="Partner Yoga Madeira Funchal"> </div>
                       <a href="thai-yoga-massage-madeira_en.php" class="btn btn-sm btn-primary"> MASSAGE MENU  </a>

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
                
			<h4 class="text-primary">THAI MASSAGE COURSES & WORKSHOPS </h4>
			<img src="assets/img/thai2.jpg" class="img-fluid d-block mx-auto mb-3 rounded-circle" alt="Thai massage courses and workshops" width="200px;">
                       <a href="massage_course_1.php" class="btn btn-sm btn-primary"> SCHEDULE  </a>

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
                			<h4 class="text-primary">PRIVATE YOGA CLASSES </h4>

              <div class="">  <img src="assets/img/yoga_2.jpeg"  class="img-fluid d-block mx-auto mb-3 rounded-circle" width="200px;" alt="Partner Yoga Madeira Funchal"> </div>
                       <a href="individual-yoga-classes-madeira.php" class="btn btn-sm btn-primary"> LEARN MORE  </a>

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
        
        <!-- ABOUT -->
        <section class="projects-section bg-light mb-0 mt-3" id="about" style="padding-bottom: 3rem; padding-top: 3rem; ">
            <div class="container px-4 px-lg-5">
                <!-- Featured Project Row-->
                <div class="row gx-0 mb-4 mb-lg-5 align-items-center">
                   <h3 class="text-center text-uppercase mt-0"> Yoga & Thai massage teacher in Portugal</h3>
                    <div class="col-xl-4 col-lg-4 text-center align-text-top"><img class="img-fluid " src="https://shantihome.pt/assets/img/Lera_a2.webp"  alt="Madeira Yoga Classes in Funchal" style="margin-top: 0px"/></div>
                    <div class="col-xl-8 col-lg-8">
                        <div class="mx-3 text-lg-left">
                         
 <p class="mb-3 mt-3"> 
I'm Valeria Glinca.My work is rooted in helping people slow down, breath deeper, and reconnect with their bodies through movement and touch. </p>

<ul> <li> Graduated from <strong>'Nicolae Testemitanu' </strong>  State University of Medicine and Pharmacy of the Republic of Moldova,
2017</li> 
<li> <strong>Hatha Yoga Teacher</strong> certified by International Yoga Alliance (YAI),</li> 
<li> <strong>Traditional Thai Massage and Therapeutic Thai Massage practitioner</strong>, trained by International Training Massage School (ITM), Thai Massage School of Chiang Mai (TMC), Thara Massage School and others.</li>
<li> <strong>Certified Thai Massage Teacher</strong> trained by International Training Massage School (ITM), eligible to teach Level 1 and Level 2 of ITM style.</li>
<li> <strong>Specialised in:</strong> Assisted Private Yoga Classes, Traditional Thai Massage, Chinese Abdominal Detox Massage, Pha Khao Ma Cloth Massage</li>
<li><strong>Spoken Languages:</strong> English, Russian, Romanian, Portuguesse.  </li>
</ul>
                                  
                        </div>
                    <div class="text-center">
<img width="125px" src="assets/img/logo_thai_massage.png" alt="Yoga in funchal Madeira ">
<img width="140px" src="assets/img/ITM_logo.png" alt="Madeira Funchal thai massage association logo">
<img width="200px" src="assets/img/logo_thai_massage2.png" alt="Madeira Funchal thai massage association logo">

</div>
                                               <div class="text-center mt-3"> <a class="btn btn-primary" href="about.php">ABOUT ME</a> </div>

                    </div>
                </div>
            </div>
         </div>    
         </section>   
         
        
 
 
         
   

       <!--   <div class="col-2 align-text-bottom d-inline">  <hr class="align-bottom"> </div>  -->
                       <?php // include ('contact_button.php');?>


       <!--  <div class="col-2"> <hr class="class=" d-inline align-bottom"">  </div>  -->
       
 </div>
 </div>


<!-- First Parallax Section -->
<div class="jumbotron paral paralsec mt-0 pt-0 mb-5 d-none d-lg-block">
 <div class="pt-5"> 
 <p class="text-white text-center" >“Your body is in the past, your mind is in the future. In yoga, they come together in the present.” </p> 
                		<p class="h5 text-center text-white">B.K.S. Iyengar</p>
    </div>
</div>


<div class="mb-5 mt-0 pt-0 d-block d-lg-none" style="background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)); background-image: url('assets/img/main_bg_sm_old.jpg'); background-repeat: no-repeat; background-size: cover;  height: 300px; ">
 <div class="pt-5"> 
 <p class="text-white text-center" style="font-family: Optima, sans-serif;">“Your body exists in the past, your mind exists in the future. In yoga, they come together in the present.” </p> 
                		<p class="h5 text-center text-white">B.K.S. Iyengar</p>
            </div>
</div>

<!-- Add More Parallax Sections Here -->


   <?php include ('map_testimonial.php');?>
  
                              <?php  include ('contact_button.php');?>

  
  <!-- GALLERY -->  
  <section class="projects-section pb-0 mb-0 mt-4 pt-4" id="gallery" >
     <!-- Project One Row-->
              <div class="container px-4 px-lg-5">   
                <div class="text-center text-lg-left mt-0 pt-0" >
                        
                </div>
     
        <div class="row gx-0 mb-0  justify-content-center">
                    <div class="col-lg-4 p-2"><a href="https://www.instagram.com/shantihome.pt/" target="blank"><img class="img-fluid" src="assets/img/gal3.webp" alt="Yoga Madeira Funchal" /></a></div>
                    <div class="col-lg-4 p-2"><img class="img-fluid" src="assets/img/gal_1.webp" alt="Funchal Yoga Madeira" /></div>
                    <div class="col-lg-4 p-2"><img class="img-fluid" src="assets/img/gal_2.webp" alt="Yoga in Madeira classes" /></div>

                </div>
       
    
       
     
     </div>
   </section>    
   

   <!--   DIVIDER -->        
 
  <div class="col-12 text-center mb-4 mt-4 pt-0 pb-0">  <a class="btn btn-primary" href="https://www.instagram.com/shantihome.pt?igsh=MXAxMjZtdm9tdW4yMg%3D%3D&utm_source=qr" target="blank"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-instagram" viewBox="0 0 16 16">
  <path d="M8 0C5.829 0 5.556.01 4.703.048 3.85.088 3.269.222 2.76.42a3.9 3.9 0 0 0-1.417.923A3.9 3.9 0 0 0 .42 2.76C.222 3.268.087 3.85.048 4.7.01 5.555 0 5.827 0 8.001c0 2.172.01 2.444.048 3.297.04.852.174 1.433.372 1.942.205.526.478.972.923 1.417.444.445.89.719 1.416.923.51.198 1.09.333 1.942.372C5.555 15.99 5.827 16 8 16s2.444-.01 3.298-.048c.851-.04 1.434-.174 1.943-.372a3.9 3.9 0 0 0 1.416-.923c.445-.445.718-.891.923-1.417.197-.509.332-1.09.372-1.942C15.99 10.445 16 10.173 16 8s-.01-2.445-.048-3.299c-.04-.851-.175-1.433-.372-1.941a3.9 3.9 0 0 0-.923-1.417A3.9 3.9 0 0 0 13.24.42c-.51-.198-1.092-.333-1.943-.372C10.443.01 10.172 0 7.998 0zm-.717 1.442h.718c2.136 0 2.389.007 3.232.046.78.035 1.204.166 1.486.275.373.145.64.319.92.599s.453.546.598.92c.11.281.24.705.275 1.485.039.843.047 1.096.047 3.231s-.008 2.389-.047 3.232c-.035.78-.166 1.203-.275 1.485a2.5 2.5 0 0 1-.599.919c-.28.28-.546.453-.92.598-.28.11-.704.24-1.485.276-.843.038-1.096.047-3.232.047s-2.39-.009-3.233-.047c-.78-.036-1.203-.166-1.485-.276a2.5 2.5 0 0 1-.92-.598 2.5 2.5 0 0 1-.6-.92c-.109-.281-.24-.705-.275-1.485-.038-.843-.046-1.096-.046-3.233s.008-2.388.046-3.231c.036-.78.166-1.204.276-1.486.145-.373.319-.64.599-.92s.546-.453.92-.598c.282-.11.705-.24 1.485-.276.738-.034 1.024-.044 2.515-.045zm4.988 1.328a.96.96 0 1 0 0 1.92.96.96 0 0 0 0-1.92m-4.27 1.122a4.109 4.109 0 1 0 0 8.217 4.109 4.109 0 0 0 0-8.217m0 1.441a2.667 2.667 0 1 1 0 5.334 2.667 2.667 0 0 1 0-5.334"/>
</svg> <br>JOIN INSTAGRAM <br>COMMUNITY <br> <hr class="m-0"></a></div>
         
   
 
 <!--   DIVIDER -->        
<div class="mb-4 mt-4 container">
<div class="row">
         <div class="col-5">  <hr> </div> 
         <div class="col-2 text-center"> <img src="lotus.png" style="height: 40px;" alt="Funchal Yoga Madeira flower"> </div>
         <div class="col-5"> <hr>  </div> 
       
 </div>
 </div> 
 


   <!-- MANDUKA ALERT -->
<div class="alert alert-warning alert-dismissible fade show text-center m-0 mt-3" role="alert">
  <strong>15% DISCOUNT FOR <a href="https://eu.manduka.com/discount/ShantiHomeYoga">eu.MANDUKA.com</a>!</strong> 
  <p>Get high quality performance Manduka Yoga mats and Yoga accessories with 15% discount, using our code "ShantiHomeYoga" at checkout or click <a href="https://eu.manduka.com/discount/ShantiHomeYoga" class="" >'GET MY 15% DISCOUNT'</a>.</p>
<!--  <p><a href="https://eu.manduka.com/discount/ShantiHomeYoga" class="btn btn-block btn-primary" >GET MY 15% DISCOUNT</a></p>-->
   <button type="button" class="btn-close" data-dismiss="alert" aria-label="Close"></button> 
</div>

<?php include ('footer_main.php');?>
