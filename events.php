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
        <title>Yoga, massage and various retreat events on Madeira.</title>
  		<meta name="description" content="Join Yoga and massage events on Madeira. We organise different events with local and other masters and specialists.">
  		<meta name="keywords" content="Master-classes, retreats, massage sessions, Funchal, Yoga on Madeira, Hatha-Yoga, Thai massage, Pranayama, meditations, Flow yoga, private and group Yoga classes, Yoga studio, breathwork, outdoor Yoga classes, Yoga retreats, Yoga nature emmersion retreats in Madeira."/>
        <meta name="author" content="Madeira Yoga Funchal shantihome.pt" />

    <!-- OPEN GRAPH --> 
		<meta property="og:title" content="Join Yoga events in Madeira" />
		<meta property="og:description" content="Yoga events in Funchal, Madeira.">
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

.badge {
  background-color: #64a19d;
  color: white;
  padding: 4px 8px;
  text-align: center;
  border-radius: 5px;
}
.item {
    position:relative;
    padding-top:20px;
    display:inline-block;
}
.notify-badge{
    position: absolute;
    right:-20px;
    top:10px;
    background:#64a19d;
    text-align: center;
    border-radius: 30px 30px 30px 30px;
    color:white;
    padding:5px 10px;
    font-size:15px;
}
</style>
    </head>
    
    <body id="page-top">
       
    <?php include ('menu_blog.php'); ?>
 
    
      <!-- Masthead-->
           <hr class="pt-4"> 
        <!-- Projects-->
        <section class="projects-section bg-light mb-0 pb-2 pt-4" >
            </section>
                 
             
                        
                        
        
       
<!--   DIVIDER -->        
<div class="mb-4 mt-4 container">
<div class="row">
         <div class="col-5">  <hr> </div> 
         <div class="col-2 text-center"> <img src="lotus.png" style="height: 40px;" alt="Funchal Yoga Madeira flower"> </div>
         <div class="col-5"> <hr>  </div> 
       
 </div>
 </div>            
 
 <section class="projects-section mb-0 pb-0 mt-0 pt-0" id="#Classes" style="padding-bottom: 3rem; padding-top: 3rem; ">
              <div class="container px-4 px-lg-5">   
                <div class="text-center text-lg-left mt-0 pt-0" id="Classes">
                            <h4 class="p-0"> EVENTS </h4>
                            <hr>
                </div>
         <div class="row">       
      
      
             <!-- BOX # -->
        <div class="col-lg-4 col-md-6 mb-4 mb-lg-0">        
                <div class="card rounded shadow-sm border-0">
        <div class="card-body p-4">
        <div class="item">
            <span class="notify-badge">Sunday, 13th April, 2025</span>
        <img src="assets/img/event_041.webp" alt="Private Yoga classes on Madeira" class="img-fluid d-block mx-auto mb-3">
         </div>
          <h5 class="text-center"> Thai Yoga Massage Workshop. <p class="small">When one plus one equals more than two</p></h5>
    <p class="small text-muted font-italic">
I invite you to a very special workshop, that brings Yoga and Thai Massage together! </p>  
<p>No massage experience is required!</p>

<p class="mb-0">📍 Funchal, Plaza Madeira </p>
<p class="mt-0">👤 Shantihome Yoga Studio, Madeira</p>
        <p class="text-center"> <a href="event_workshop1.php" class="badge bg-primary text-white p-2 stretched-link" style="text-decoration: none;">Learn more... </a></p>
        </div>
      </div> 
      </div>         
      
      
 
      
      
      
             <!-- BOX # -->
        <div class="col-lg-4 col-md-6 mb-4 mb-lg-0">        
                <div class="card rounded shadow-sm border-0">
        <div class="card-body p-4">
        <div class="item">
            <span class="notify-badge">21-24 April, 2025</span>
        <img src="assets/img/event01.jpg" alt="Private Yoga classes on Madeira" class="img-fluid d-block mx-auto mb-3">
         </div>
          <h5 class="text-center"> Foundation of Thai Massage <p class="small">Level 1 with Kalin Nenkov</p></h5>
    <p class="small text-muted font-italic">
    Learn how to perform two hours full body Thai Massage and get:
  <ul class="small text-muted font-italic">
<li>TMC Curriculum Diplomas</li>
<li>NCBTMB Certificates</li>
<li> Colorful textbook in English</li>
</ul>
    </p>
<p class="mb-0">📍 Funchal, Madeira </p>
<p class="mt-0">👤 Kalin Nenkov -<span class="small"> physical therapist, TMC school authorised teacher</span></p>
        <p class="text-center"> <a href="https://www.kalinnenkov.com/courses-in-madeira-portugal" class="badge bg-primary text-white p-2 stretched-link" style="text-decoration: none;">Learn more... </a></p>
        </div>
      </div> 
      </div>         
    
                <!-- BOX # -->
        <div class="col-lg-4 col-md-6 mb-4 mb-lg-0">        
                <div class="card rounded shadow-sm border-0">
        <div class="card-body p-4">
        <div class="item">
            <span class="notify-badge">26-27 April, 2025</span>
        <img src="assets/img/event2.jpg" alt="Private Yoga classes on Madeira" class="img-fluid d-block mx-auto mb-3">
         </div>
          <h5 class="text-center"> Thai Foot Reflexology <p class="small">with Kalin Nenkov</p></h5>
          <p class="small text-muted font-italic">Learn to perform one hour long
Foot  treatment and get:
<ul class="small text-muted font-italic">
<li>TMC Curriculum Diplomas</li>
<li>NCBTMB Certificates</li>
<li>Colorful textbook in English</li>
<li>Wooden stick</li>
</ul>
 </p>
<p class="mb-0">📍 Funchal, Madeira </p>
<p class="mt-0">👤 Kalin Nenkov -<span class="small"> physical therapist, TMC school authorised teacher</span></p>
          <p class="text-center"> <a href="https://www.kalinnenkov.com/courses-in-madeira-portugal" class="badge bg-primary text-white p-2 stretched-link" style="text-decoration: none;">Learn more... </a></p>
        </div>
      </div> 
      </div>  
      
         <!-- BOX 3 -->
        <div class="col-lg-4 col-md-6 mb-4 mb-lg-0">        
                <div class="card rounded shadow-sm border-0">
        <div class="card-body p-4">
            <div class="item">
            <span class="notify-badge">24 August 2024</span>
<img src="assets/img/event000.jpeg" alt="Group Yoga classes on Madeira, Funchal" class="img-fluid d-block mx-auto mb-3">
</div>
          <h5 class="text-center"> Yoga Picnic</h5>
          <p class="small text-muted font-italic">Week-end Yoga picnic for student of Shantihome studio with families...
</p>
<p class="mb-0">📍 Fanal, Madeira </p>
<p class="mt-0">👤 Shantihome Yoga Studio, Madeira </p>
 <p> <a href="#" class="badge bg-primary text-white p-2 stretched-link" style="text-decoration: none;">Learn more... </a></p>
        </div>
      </div>  
      </div>        
      
  			</div>
        </div>
     </div>   
</section>



 <!-- PASSED EVENTS -->          
  <section class="projects-section mb-0 pb-0 mt-0 pt-0" id="#Classes" style="padding-bottom: 3rem; padding-top: 3rem; ">
              <div class="container px-4 px-lg-5">   
               
  <div class="row">                  
                
              
    
      
  
  
                
  </div>              
</div>
</section>


<!--   DIVIDER -->        
<div class="mb-4 mt-4 pt-0 pb-0 container">
<div class="row">
       <!--   <div class="col-2 align-text-bottom d-inline">  <hr class="align-bottom"> </div>  -->
                     


       <!--  <div class="col-2"> <hr class="class=" d-inline align-bottom"">  </div>  -->
       
 </div>
 </div>


<!-- First Parallax Section -->
<div class="jumbotron paral paralsec mt-0 pt-0 mb-5 d-none d-lg-block">
 <div class="pt-5"> 
 <p class="h4 text-center text-white">“Your body exists in the past, your mind exists in the future. In yoga, they come together in the present.” </p> 
                		<p class="h5 text-center text-white">B.K.S. Iyengar</p>
    </div>
</div>


<div class="mb-5 mt-0 pt-0 d-block d-lg-none" style="background-image: url('assets/img/main_bg_sm_old.jpg'); background-repeat: no-repeat; background-size: cover;  height: 300px;">
 <div class="pt-5"> 
 <p class="h4 text-center text-white pt-4">“Your body exists in the past, your mind exists in the future. In yoga, they come together in the present.” </p> 
                		<p class="h5 text-center text-white">B.K.S. Iyengar</p>
            </div>
</div>

<!-- Add More Parallax Sections Here -->
<!--   DIVIDER -->        
<div class="mb-4 mt-4 container">
  <div class="row">
         <div class="col-5">  <hr> </div> 
         <div class="col-2 text-center"> <img src="lotus.png" style="height: 40px;" alt="Funchal Yoga Madeira flower"> </div>
         <div class="col-5"> <hr>  </div> 
       
  </div>
 </div>
  
  
 

  

<?php include ('footer_main.php');?>
