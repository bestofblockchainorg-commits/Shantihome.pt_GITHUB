<?php
if (empty($lang_file)) {
$lang_file = "en.php";
require ("$lang_file");
}
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
 <!--  SEO TAGS -->  
        <title><?php echo $massage_1; ?></title>
  		<meta name="description" content="<?php echo $massage_2; ?>">
  		<meta name="keywords" content="<?php echo $massage_3; ?>"/>
        <meta name="author" content="<?php echo $massage_4; ?>" />

    <!-- OPEN GRAPH --> 
		<meta property="og:title" content="<?php echo $massage_6; ?>" />
		<meta property="og:description" content="<?php echo $massage_7; ?>">
		<meta property="og:type" content="article" />
		<meta property="og:url" content="https://shantihome.pt/madeira-villas-retreat-massage.php" />
		<meta property="og:image" content="https://shantihome.pt/assets/img/massage_main.jpeg" />

<!-- FAVICON -->
		<link rel="apple-touch-icon" sizes="180x180" href="assets/favicon/apple-touch-icon.png">
		<link rel="icon" type="image/png" sizes="32x32" href="assets/favicon/favicon-32x32.png">
		<link rel="icon" type="image/png" sizes="16x16" href="assets/favicon/favicon-16x16.png">
		<link rel="manifest" href="assets/favicon/site.webmanifest">


        <!-- Font Awesome icons (free version)-->
        <script src="https://use.fontawesome.com/releases/v6.1.0/js/all.js" crossorigin="anonymous"></script>
        <!-- Google fonts-->
        <link href="https://fonts.googleapis.com/css?family=Varela+Round" rel="stylesheet" />
        <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet" />
        <!-- Core theme CSS (includes Bootstrap)-->
        <link href="css/styles3.css" rel="stylesheet" />
        
<!--  FONT TITLE GOOGLE --> 
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cinzel+Decorative:wght@400;700;900&family=Cinzel:wght@400..900&family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">


<!-- CANONICAL LINK -->
<link rel="canonical" href="<?php echo $current_page; ?>">

<!-- Google tag (gtag.js) event - delayed navigation helper -->
<script>
  // Helper function to delay opening a URL until a gtag event is sent.
  // Call it in response to an action that should navigate to a URL.
  function gtagSendEvent(url) {
    var callback = function () {
      if (typeof url === 'string') {
        window.location = url;
      }
    };
    gtag('event', 'conversion_event_book_appointment', {
      'event_callback': callback,
      'event_timeout': 2000,
      // <event_parameters>
    });
    return false;
  }
</script>
    </head>
    <body id="page-top">
       <?php include ('main_menu.php'); ?>
 
        <!-- Masthead-->
        <header class="masthead" style="background: linear-gradient(to bottom, rgba(0, 0, 0, 0.15) 0%, rgba(0, 0, 0, 0.7) 70%, #000 100%), url(assets/img/massage_vilas_main2.webp);">
            <div class="container px-4 px-lg-5 d-flex h-100 align-items-center justify-content-center">
	 
			<div class="text-center ">
				<H1 class="text-uppercase text-white mb-0 pb-0" style="font-family: Cinzel Decorative, serif; font-style: normal; font-weight: 15px;"><?php echo $massage_vila_20; ?> </H1>
                  <div class="text-center text-white mt-5 pb-0"> <hr> </div>
                      
                     <!--   <h3 class="text-white-50" style="font-family: Optima, sans-serif;">Thai Yoga Massage.</h3> -->

 				<div class="justify-content-center">
    <H2 class="text-white align-items-center mt-3" style="font-family: Cinzel, serif; font-size: 15px;"><?php echo $massage_vila_21; ?></H2>
                    <div class="text-center text-white mb-0 pb-0"> <hr> </div>



  <!-- <H3 class="text-white-50 mt-4 align-items-center" style="font-family: Optima, sans-serif;"><?php // echo $massage_10; ?></H3> -->

			</div>
<?php   include ('contact_button_vilas.php');?>
 

                    <!--    <a class="btn btn-primary" href="schedule.php">BOOK YOUR VISIT</a>  -->
                    </div>
            </div>
        </header>
        

 		<!-- Introduction Article about Thai Massage studio in Funchal -->
 <section class=" mb-0 pb-0 mt-0 pt-5" style="padding-top: 3rem; background-image: url('assets/img/villas_bg4.webp')">
              <div class="container px-4 px-lg-5">   
                <div class="text-center text-lg-left mt-0 pt-0" id="Classes">
	<div itemscope itemtype="https://schema.org/Article">
	
			<h2 class="" style="font-family: Cinzel, serif; font-size: 22px; color:#5e431a;"> <span itemprop="name"><?php echo $massage_vila_22; ?></span> </h2>
<div class="d-flex">			
    <div class="flex-fill border-middle border-2 border-danger h1"></div>
<span style="width:100%; text-align:center; border-bottom: 1px solid #000; line-height:0.1em; margin:10px 0 20px;"> </span> 
<span class="h5 col-lg-3 col-8 text-bottom" style="font-family: Cinzel, serif; font-size: 15px; color:#5e431a;"> <?php echo $massage_vila_22_1; ?>  </span>
<span style="width:100%; text-align:center; border-bottom: 1px solid #000; line-height:0.1em; margin:10px 0 20px;"> </span>
<div class="flex-fill border-center border-2 border-danger h1"></div>
</div> 
<h3 class="h5 fw-bold" style="font-family: Cinzel, serif; font-size: 13px; color:#5e431a;"><i> <?php echo $massage_vila_22_3; ?> </i> </h3>    

<!-- <div class="container">
<div class="row justify-content-center">
<div class="col-auto"> <img class="img-fluid m-1" src="assets/img/vilas_3.webp"> </div>
<div class="col-auto">  <img class="img-fluid m-1" src="assets/img/vilas_1.webp">  </div>
<div class="col-auro">  <img class="img-fluid m-1" src="assets/img/vilas_2.webp">  </div>
</div>
</div>  -->
<div class="row justify-content-center">
<div><img class="img-fluid m-1" src="assets/img/villas_baner1.webp"> </div>
   </div>

  <div class="row justify-content-center mt-3">          
                 <div class="col-lg-1">&nbsp;  </div>
                 <div class="col-11 text-start fw-bold" style="font-family: Cinzel, serif; font-size: 20px; color:#5e431a;">
<?php echo $massage_vila_35; ?>:
</div>
</div>
<div class="row justify-content-center">
                   <div class="d-none d-lg-block col-lg-1" style="  border-right: solid #5e431a;"></div>
            <div class="col-lg-5 text-start">
             <div class="row mb-0 pb-0">          
                 <div class="col-1 text-start align-middle">🛌🏻</div>    
                 <div class="col-11" style="font-family: Cinzel, serif; font-size: 15px; font-weight: bold; color:#5e431a;"> <?php echo $massage_vila_24; ?>  </div>
                 </div>
                      <div class="row mt-0 pt-0">          
                     <div class="col-1 text-start align-middle">🏘️</div>    
                 <div class="col-11"  style="font-family: Cinzel, serif; font-size: 15px; font-weight: bold; color:#5e431a;"><?php echo $massage_vila_25; ?></div>
                 </div>
                      <div class="row">          
                     <div class="col-1 text-start align-middle">🛖</div>    
                 <div class="col-11"  style="font-family: Cinzel, serif; font-size: 15px; font-weight: bold; color:#5e431a;"><?php echo $massage_vila_26; ?></div>
                 </div>
                     <div class="row">          
                     <div class="col-1 text-start align-middle">⛰️</div>    
                 <div class="col-11" style="font-family: Cinzel, serif; font-size: 15px; font-weight: bold; color:#5e431a;"><?php echo $massage_vila_27; ?> 
                 </div>
                 </div>
                <div class="row">          
                     <div class="col-1 text-start align-middle">🏕</div>           
                     <div class="col-11" style="font-family: Cinzel, serif; font-size: 15px; font-weight: bold; color:#5e431a;">  <?php echo $massage_vila_28; ?></div>
                   </div>  
                </div>   
                   <div class="d-none d-lg-block col-lg-1" style="  border-right: solid #5e431a;"></div>
					<div class="d-lg-none col-lg-1"> <hr> </div>
                                    <div class="col-lg-5 text-start">
                     <div class="row">          
                     <div class="col-1 text-start align-middle"><i class="fa fa-check" style="color:#5e431a; font-size: 22px;" aria-hidden="true"></i></div>
                     <div class="col-11" style="font-family: Cinzel, serif; font-size: 15px; font-weight: bold; color:#5e431a;">
 <?php echo $massage_vila_30; ?>     
 						</div>
                     </div>
                      <div class="row">          
                     <div class="col-1 text-start align-middle"> <i class="fa fa-check" style="color:#5e431a; font-size: 22px;" aria-hidden="true"></i> 
                        </div>
                     <div class="col-11" style="font-family: Cinzel, serif; font-size: 15px; font-weight: bold; color:#5e431a;"><?php echo $massage_vila_31; ?>
                        </div>
                     </div>
                     <div class="row">          
                     <div class="col-1 text-start align-middle">  <i class="fa fa-check" style="color:#5e431a; font-size: 22px;" aria-hidden="true"></i> 
                     </div>
                     <div class="col-11" style="font-family: Cinzel, serif; font-size: 15px; font-weight: bold; color:#5e431a;"><?php echo $massage_vila_32; ?>
                        </div>
                     </div>
                     <div class="row">          
                     <div class="col-1 text-start align-middle">  <i class="fa fa-check" style="color:#5e431a; font-size: 22px;" aria-hidden="true"></i> </div>
                     <div class="col-11" style="font-family: Cinzel, serif; font-size: 15px; font-weight: bold; color:#5e431a;"><?php echo $massage_vila_33; ?> 
                        </div>
                     </div>
                     <div class="row">          
                     <div class="col-1 text-start align-middle"> <i class="fa fa-check" style="color:#5e431a; font-size: 22px;" aria-hidden="true"></i>
                     </div>
                     <div class="col-11" style="font-family: Cinzel, serif; font-size: 15px; font-weight: bold; color:#5e431a;"> <?php echo $massage_vila_34; ?>
                    </div>
                     </div>
                     
                   </div> 
</div>  
 <div> <hr> </div>
                     <div class="pb-4">  <span class="fw-bold mb-5" style="font-family: Cinzel, serif; font-size: 17px; font-weight: bold; color:#5e431a;"><?php echo $massage_vila_29; ?> </span> 
                     </div>
                      
                      
  </div>
  </div>
</section>
<section class="" style="background-image: url('assets/img/vilas_11.webp'); background-size:cover; min-height: 200px;">
<div class="row justify-content-center  pt-5 ">
<div  class=" text-center">
<!-- <img class="img-fluid m-1" src="assets/img/vilas_11.webp"> -->


    	<button type="button" class="btn btn-warning"   data-bs-toggle="modal" data-bs-target="#bookModal"> 
    	<span class="">ॐ <?php echo $massage_vila_13; ?> ॐ </span> </button>

	 
 <!--  
    <div class="modal fade" id="bookModal" tabindex="-2" aria-labelledby="bookModal" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <p class="modal-title h5 text-center" id="registerModalLabel2"><?php echo $massage_vila_12; ?></p>
        <button type="button" class="btn-close" data-bs-dismiss="modal2" aria-label="Close"></button>
      </div>
      <div class="modal-body text-center">
          <div class="mb-3">
         <p> <a href="https://wa.me/351931878513" type="button" class="btn btn-warning rounded-pill" target="blank"><i class="fa fa-phone" aria-hidden="true"></i>
 <?php echo $button_3; ?> <i class="fa fa-phone" aria-hidden="true"></i></a>  </p>
          <p> Email: <a href="mailto:shantihome.pt@gmail.com" ><i class="fa fa-envelope-open" aria-hidden="true"></i>
info@shantihome.pt </a></p>
          <p> Tel:  <a href="tel:+351931878513"><i class="fa fa-phone" aria-hidden="true"></i>+351 931 878 513</a> </p>
           </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-dark btn-sm p-2" data-bs-dismiss="modal2"><?php echo $button_2; ?></button>
      </div>
    </div>
  </div>
</div>
</div>
-->



</div>
   </div>
</section>
<?php include ('footer_main.php');?>
