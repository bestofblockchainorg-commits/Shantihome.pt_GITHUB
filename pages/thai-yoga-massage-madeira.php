<?php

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
		<meta property="og:url" content="https://shantihome.pt/thai-yoga-massage-madeira.php" />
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



<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=AW-18005616155"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'AW-18005616155');
</script>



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
        <header class="masthead" style="background: linear-gradient(to bottom, rgba(0, 0, 0, 0.15) 0%, rgba(0, 0, 0, 0.7) 90%, #000 100%), url(assets/img/massage_main.jpeg);">
            <div class="container px-4 px-lg-5 d-flex h-100 align-items-center justify-content-center">
	 
			<div class="text-center ">
				<H1 class="text-uppercase text-white-50 mb-0 pb-0" style="font-family: Cinzel Decorative, serif; font-style: normal; font-weight: 15px;"><?php echo $massage_5; ?> </H1>
                  <div class="text-center text-white-50 mb-0 pb-0"> <hr> </div>
                     <!--   <h3 class="text-white-50" style="font-family: Optima, sans-serif;">Thai Yoga Massage.</h3> -->

 				<div class="justify-content-center">
    <H2 class="text-white-50 align-items-center mt-3" style="font-family: Cinzel, serif; font-size: 15px;"><?php echo $massage_9; ?></H2>
                    <div class="text-center text-white-50 mb-0 pb-0"> <hr> </div>

  <p class="text-white-50 mt-3 " style="font-family:  Cinzel, serif; font-size: 15px; text-align: center;"><?php echo $massage_8; ?></p>
    <p class="text-white-50 mt-0 " style="font-family:  Cinzel, serif; font-size: 15px; text-align: center;"><?php echo $massage_8_1; ?></p>

  <!-- <H3 class="text-white-50 mt-4 align-items-center" style="font-family: Optima, sans-serif;"><?php // echo $massage_10; ?></H3> -->

			</div>
<?php include ('contact_button.php');?>
<a class="btn btn-primary rounded-pill  mt-3" href="massage_course_1.php">ॐ <?php echo $massage_11; ?> ॐ</a>  

                    <!--    <a class="btn btn-primary" href="schedule.php">BOOK YOUR VISIT</a>  -->
                    </div>
            </div>
        </header>
        
      <div class="mb-0 mt-4 container">



               <!--   DIVIDER -->        
<div class="row container">
         <div class="col-5">  <hr> </div> 
         <div class="col-2 text-center"> <img src="assets/img/devider_massage.webp" style="height: 40px;" alt="Thai Massage Courses devider"> </div>
         <div class="col-5"> <hr>  </div> 
 </div>
 		<!-- Introduction Article about Thai Massage studio in Funchal -->
 <section class="projects-section mb-0 pb-0 mt-0 pt-0" id="#Courses" style="padding-bottom: 3rem; padding-top: 3rem; ">
              <div class="container px-4 px-lg-5">   
                <div class="text-center text-lg-left mt-0 pt-0" id="Classes">
	<div itemscope itemtype="https://schema.org/Article">
	
			<h2 class="text-primary"> <span itemprop="name"><?php echo $massage_art14; ?></span> </h2>
       <div itemprop="articleBody">
                    <div class="row">
                    <div class="col-lg-6">  
                                         <p class=""> <?php echo $massage_art8; ?>  <?php echo $massage_art9; ?> </p>
                    
                    </div>
                   <div class="col-lg-6">  <p> <?php echo $massage_art9_1; ?><span class="fw-bold"><?php  ?> </span><?php echo $massage_art12; ?>  </p> 
                      </div>
                    </div>  
         <p class="text-center h5 mb-3">  <?php echo $massage_art11.$massage_art9_2; ?>  </p>
             </div>         
			</div>	
  			</div>
        </div>
</section>





      
               <!--   DIVIDER -->        
<div class="row container">
         <div class="col-5">  <hr> </div> 
         <div class="col-2 text-center"> <img src="assets/img/devider_massage.webp" style="height: 40px;" alt="Thai Massage Courses devider"> </div>
         <div class="col-5"> <hr>  </div> 
 </div>
 
 <section class="projects-section mb-0 pb-0 mt-0 pt-0" id="#Courses" style="padding-bottom: 3rem; padding-top: 3rem; ">
              <div class="container px-4 px-lg-5">   
                <div class="text-center text-lg-left mt-0 pt-0" id="Classes">
			<h2 class="text-primary h4"><?php echo $massage_12; ?> </h2>
                       <a href="massage_course.php" class="btn btn-sm btn-primary"> <?php echo $massage_13; ?>  </a>

  			</div>
        </div>
</section>
    
    
    
    <!--   DIVIDER -->        
<div class="mb-0 mt-4 ">
  <div class="row container">
         <div class="col-5">  <hr> </div> 
         <div class="col-2 px-1 text-center"> <img src="assets/img/devider_massage.webp" style="height: 40px;" alt="Massage Thai in Funchal devider"> </div>
         <div class="col-5"> <hr>  </div> 
       
  </div>
 </div>
    
       <!--    SECTION    -->
<section class="container">       
 <div class="row gx-0 mb-0 mt-0 mb-lg-0 justify-content-center">
  <h3 class="text-center mt-0"><?php echo $massage_14; ?></h3>
<div class="row justify-content-center"> <!--  ROW START -->
  <!--  box Yoga-Inspired Stretching Massage in Madeira-->
     <div class="col-lg-3 col-md-4 mb-4 mb-lg-0 mx-2">        
      <div class="card rounded shadow-sm border-1 p-3">
  		<div itemscope itemtype="https://schema.org/Product">  
         <div class=" p-0"><img itemprop="image" src="assets/img/card_traditional.webp" class="img-fluid d-block mx-auto mb-3" alt="Traditional Thai Massage Madeira">
    	 </div>
          <h4 class="h5 text-center"> <span itemprop="name"> <?php echo $massage_70; ?> </span></h4>
          <p class="small text-muted font-italic mt-4 mb-4"><span itemprop="description"><?php echo $massage_71; ?></span>
          </p>
          <hr>
                  
      	<div itemprop="offers" itemscope itemtype="https://schema.org/Offer">    
          <p class="h6 text-center"> 60 min – <span itemprop="price" content="70.00">70
          </span>  <span itemprop="priceCurrency" content="EUR">€</span> </p>
          <p class="h6 text-center"> 90 min – <span itemprop="price" content="100.00">90</span>  <span itemprop="priceCurrency" content="EUR">€</span></p>
       	</div> 

        </div>
                <div class="mt-4"> <?php include ('contact_button_small.php');?> </div>

      </div> 
  </div> 
<!--  box Traditional Thai Massage Madeira -->
     <div class="col-lg-3 col-md-4 mb-0  mx-2">        
      <div class="card rounded shadow-sm border-1 p-3">
  		<div itemscope itemtype="https://schema.org/Product">  
         <div class=" p-0"><img itemprop="image" src="assets/img/card_terapeutic.webp" class="img-fluid d-block mx-auto mb-3" alt="Traditional Thai Massage Madeira">
    	 </div>
          <h4 class="text-center h5"> <span itemprop="name"> <?php echo $massage_15; ?> </span></h4>
          <p class="small text-muted font-italic"><span itemprop="description"><?php echo $massage_16; ?></span></p>
      	<div itemprop="offers" itemscope itemtype="https://schema.org/Offer">    
          <p class="h6 text-center"> 1 <?php echo $massage_72; ?> – <span itemprop="price" content="70.00">70</span>  <span itemprop="priceCurrency" content="EUR">€</span> | 1,5 <?php echo $massage_72; ?> – <span itemprop="price" content="90.00">90</span>  <span itemprop="priceCurrency" content="EUR">€</span></p>
                 <p class="h6 text-center"> 2 <?php echo $massage_72; ?> – <span itemprop="price" content="120.00">120</span>  <span itemprop="priceCurrency" content="EUR">€</span></p>
       	</div> 
        </div>
        <div class="mt-4"> <?php include ('contact_button_small.php');?> </div>
      </div> 
  </div>
  
</div>  <!-- END 1 ROW -->

  <div class="row"> 
    <!--  LONG BOX   -->
     <div class=" my-3  ">        
      <div class="card rounded shadow-lg border-1 p-3">
  		<div itemscope itemtype="https://schema.org/Product"> 
  		<p class="text-center h3 text-primary"><i class="fa-solid fa-spa"></i> </p>
          <h4 class="text-center h5"> <span itemprop="name"> <?php echo $massage_77; ?> </span></h4>
                           <p class="h6 text-center  font-italic mt-0 p-0"><span itemprop="description"><?php echo $massage_84; ?></span></p>        

          <p class="small text-muted font-italic"><span itemprop="description"><?php echo $massage_78; ?></span></p>
           <p class="text-center h6 font-italic"><span itemprop="description"><?php echo $massage_79; ?></span></p>
            <p class="small text-muted text-center font-italic m-0 p-0"><span itemprop="description"><?php echo $massage_80; ?></span></p>
             <p class="small text-center text-muted font-italic m-0 p-0"><span itemprop="description"><?php echo $massage_81; ?></span></p>
              <p class="small text-center text-muted font-italic m-0 p-0"><span itemprop="description"><?php echo $massage_82; ?></span></p>     
              <hr>
               <p class=" text-muted text-center font-italic"><span itemprop="description"><?php echo $massage_83; ?></span></p>
           
        </div>
         <div class="mt-4"> <?php include ('contact_button_small.php');?> </div>
      </div> 
      </div> 
  </div>
   
   
   
   <div class="row justify-content-center">
   <!--  box Couple Thai Massage in Funchal -->
     <div class="col-lg-3 col-md-4 mb-4  mx-2">        
      <div class="card rounded shadow-sm border-1 p-3">
  		<div itemscope itemtype="https://schema.org/Product">  
         <div class=" p-0"><img itemprop="image" src="assets/img/card_couple.webp" class="img-fluid d-block mx-auto mb-3" alt="Couple Thai Massage Madeira">
    	 </div>
          <h4 class="text-center h5"> <span itemprop="name"> <?php echo $massage_67; ?> </span></h4>
          <p class="small text-muted font-italic mt-3"><span itemprop="description"><?php echo $massage_68; ?></span></p>
          <hr class="mt-4 mb-4">
      	<div itemprop="offers" itemscope itemtype="https://schema.org/Offer">    
          <p class="h6 text-center"> 90 min – <span itemprop="price" content="160.00">160</span> <span itemprop="priceCurrency" content="EUR">€</span> / 2 <?php echo $massage_69; ?>  </p>     
       	</div> 
        </div>
         <div class="mt-4 pt-3"> <?php include ('contact_button_small.php');?> 
         </div>
      </div> 
      </div> 
  
  
        <!--  box Chi Nei Tsang Massage Madeira -->
     <div class="col-lg-3 col-md-4 mb-4 mx-1">        
      <div class="card rounded shadow-sm border-1 p-2">
            <div itemscope itemtype="https://schema.org/Product">  
                    <div class=" p-0"><img src="assets/img/card_energy.webp" class="img-fluid d-block mx-auto mb-3" alt="Madeira Funchal Energy abdominal massage">
    </div>
          <h4 class="h5 text-center"> <span itemprop="name">  <?php echo $massage_26; ?> </span> </h4>
          <p class="small text-muted font-italic"><span itemprop="description"><?php echo $massage_27; ?></span>
  </p>
        	<div itemprop="offers" itemscope itemtype="https://schema.org/Offer">    
          <p class="h6 text-center p-0">60 min  <span itemprop="price" content="80.00">80 </span>  <span itemprop="priceCurrency" content="EUR">€</span> | 5 x 60 -  min <span itemprop="price" content="350.00">350 </span>  <span itemprop="priceCurrency" content="EUR">€</span>  </p>
          <p class="h6 text-center"> 90 min <span itemprop="price" content="120.00"> 120 </span>  <span itemprop="priceCurrency" content="EUR">€</span> | 3 x 90 min <span itemprop="price" content="300.00">300 </span>  <span itemprop="priceCurrency" content="EUR">€</span>  </p>
        </div>
      </div> 
       <div class="mt-4 pt-2"> <?php include ('contact_button_small.php');?> 
       </div>
        </div>
  </div>
  
   <!--  box Face Lifting Massage Madeira  -->
     <div class="col-lg-3 col-md-4 mb-4  mx-2">        
      <div class="card rounded shadow-sm border-1 p-3">
              		<div itemscope itemtype="https://schema.org/Product">  
                    <div class=" p-0"><img src="assets/img/card_face.webp" class="img-fluid d-block mx-auto mb-3" alt="Face Lifting massage in Madeira">
    </div>
          <h4 class="h5 text-center"><span itemprop="name">   <?php echo $massage_24; ?> </span> </h4>
          <p class="small text-muted font-italic"><span itemprop="description"><?php echo $massage_25; ?></span>
  </p>
        	<div itemprop="offers" itemscope itemtype="https://schema.org/Offer">    
          <p class="h6 text-center"> 30 min – <span itemprop="price" content="30.00">30 </span>  <span itemprop="priceCurrency" content="EUR">€</span>  </p>
          <p class="h6 text-center"> 60 min – <span itemprop="price" content="50.00">60 </span>  <span itemprop="priceCurrency" content="EUR">€</span>  </p>
        </div>
      </div> 
         <div class="mt-4 pt-2"> <?php include ('contact_button_small.php');?> 
         </div>
        </div>
  </div>
     <!--  box Therapeutic Thai Massage 
     <div class="col-lg-3 col-md-4 mb-4 mb-lg-0 mx-2">        
      <div class="card rounded shadow-sm border-1 p-3">
  		<div itemscope itemtype="https://schema.org/Product">  
         <div class=" p-0"><img itemprop="image" src="assets/img/card_terapeutic.webp" class="img-fluid d-block mx-auto mb-3" alt="Traditional Thai Massage Madeira">
    	 </div>
          <h4 class="h5 text-center"> <span itemprop="name"> <?php echo $massage_17; ?> </span></h4>
          <p class="small text-muted font-italic"><span itemprop="description"><?php echo $massage_18; ?></span></p>
      	<div itemprop="offers" itemscope itemtype="https://schema.org/Offer">    
          <p class="h6 text-center"> 60 min – <span itemprop="price" content="70.00">70.00</span>  <span itemprop="priceCurrency" content="EUR">€</span> </p>
          <p class="h6 text-center"> 90 min – <span itemprop="price" content="100.00">100.00</span>  <span itemprop="priceCurrency" content="EUR">€</span></p>
       	</div> 
        </div>
      </div> 
  </div> 
  
-->

   
      
       <!--  box  foot reflexology massage Madeira-->
     <div class="col-lg-3 col-md-4 mb-4  mx-2">        
      <div class="card rounded shadow-sm border-1 p-3">
        		<div itemscope itemtype="https://schema.org/Product">  
                    <div class=" p-0"><img itemprop="image" src="assets/img/card_reflexology.webp" class="img-fluid d-block mx-auto mb-3" alt="Foot Reflexology massage in Madeira Funchal">
    </div>
          <h4 class="h5 text-center"> <span itemprop="name"> <?php echo $massage_19; ?> </span> </h4>
          <p class="small text-muted font-italic"> <span itemprop="description"><?php echo $massage_20; ?></span>
  </p>
        	<div itemprop="offers" itemscope itemtype="https://schema.org/Offer">    
          <p class="h6 text-center"> 60 min – <span itemprop="price" content="60.00">60 </span>  <span itemprop="priceCurrency" content="EUR">€</span>  </p>
          <p class="h6 text-center"> 90 min – <span itemprop="price" content="80.00">80 </span>  <span itemprop="priceCurrency" content="EUR">€</span> </p>
        </div>
      </div> 
        <div class="mt-4"> <?php include ('contact_button_small.php');?> 
         </div> 
     </div>
 </div>    
       <!--  box Thai Herbal Massage Madeira -->
     <div class="col-lg-3 col-md-4 mb-4 mb-lg-0 mx-2">        
      <div class="card rounded shadow-sm border-1 p-3">
              		<div itemscope itemtype="https://schema.org/Product">  

                    <div class=" p-0"><img itemprop="image" src="assets/img/card_herbal.webp" class="img-fluid d-block mx-auto mb-3" alt="Thai Herbal massage in Madeira, Funchal">
    </div>
          <h4 class="h5 text-center"> <span itemprop="name"> <?php echo $massage_21; ?> </span>  </h4>
          <p class="small text-muted font-italic"> <span itemprop="description"> <?php echo $massage_22; ?> </span>
  </p>
        	<div itemprop="offers" itemscope itemtype="https://schema.org/Offer">    
          <p class="h6 text-center"> 120 min – <span itemprop="price" content="150.00">150 </span>  <span itemprop="priceCurrency" content="EUR">€</span>  </p>
               <p class="h6 text-center">3 x 120 min-<span itemprop="price" content="390.00">390 </span>  <span itemprop="priceCurrency" content="EUR">€</span>  </p>
       <!--   <p class="h6 text-center"> (<?php echo $massage_23; ?>) </p>  -->
        </div>
      </div> 
             <div class="mt-4"> <?php include ('contact_button_small.php');?> 
         </div>  
        </div>
     </div> 
     
</div>      
</section>      
        
      
       <!--   DIVIDER -->        
<div class="mb-0 mt-4 container">
  <div class="row">
         <div class="col-5">  <hr> </div> 
         <div class="col-2 px-1 text-center"> <img src="assets/img/devider_massage.webp" style="height: 40px;" alt="<?php echo $massage_28; ?>"> </div>
         <div class="col-5"> <hr>  </div> 
       
  </div>
 </div>
      
      
 <h3 class="text-center mt-0"><?php echo $massage_29; ?></h3>
          
    <div class="row justify-content-center">      
         <!--  box  -->
     <div class="col-lg-3 col-md-4 mb-4 mb-lg-0">        
      <div class="card rounded shadow-sm border-1 p-3">
        		<div itemscope itemtype="https://schema.org/Product">  
                    <div class=" p-0"><img src="assets/img/card_thai_balance.webp" class="img-fluid d-block mx-auto mb-3" alt="Massage Combinations for Madeira Funchal ">
    </div>
          <h4 class="h5 text-center"> <span itemprop="name">  <?php echo $massage_30; ?></span> </h4>
          <p class="small text-muted font-italic"><span itemprop="description"><?php echo $massage_31; ?></span>
  </p>
      	<div itemprop="offers" itemscope itemtype="https://schema.org/Offer">    
          <p class="h6 text-center"> 120 min – <span itemprop="price" content="120.00">120 </span>  <span itemprop="priceCurrency" content="EUR">€</span>  </p>
          </div>
      </div> 
       <div class="mt-4"> <?php include ('contact_button_small.php');?> 
         </div>  
       </div>
      </div>
       
          <!--  box  -->
     <div class="col-lg-3 col-md-4 mb-4 mb-lg-0">        
      <div class="card rounded shadow-sm border-1 p-3">
        		<div itemscope itemtype="https://schema.org/Product">  
                    <div class=" p-0"><img src="assets/img/card_deep.webp" class="img-fluid d-block mx-auto mb-3" alt="Massage in Madeira Funchal ">
    </div>
          <h4 class="h5 text-center">  <span itemprop="name"> <?php echo $massage_32; ?></span>
 </h4>
          <p class="small text-muted font-italic"><span itemprop="description"><?php echo $massage_33; ?></span>
  </p>
        	<div itemprop="offers" itemscope itemtype="https://schema.org/Offer">    
          <p class="h6 text-center"> 120 min – <span itemprop="price" content="130.00"> 130 </span>  <span itemprop="priceCurrency" content="EUR">€</span>  </p>
        </div>
      </div> 
       <div class="mt-4"> <?php include ('contact_button_small.php');?> 
         </div>  
      </div>
      </div>
       
               <!--  box  -->
     <div class="col-lg-3 col-md-4 mb-4 mb-lg-0">        
      <div class="card rounded shadow-sm border-1 p-3">
        		<div itemscope itemtype="https://schema.org/Product">  
                    <div class=" p-0"><img src="assets/img/card_herbal1.webp" class="img-fluid d-block mx-auto mb-3" alt="Professional Thai Massage Funchal">
    </div>
          <h4 class="h5 text-center"> <span itemprop="name">  <?php echo $massage_34; ?></span>
 </h4>
          <p class="small text-muted font-italic"><span itemprop="description"><?php echo $massage_35; ?></span>
  </p>
        	<div itemprop="offers" itemscope itemtype="https://schema.org/Offer">    
          <p class="h6 text-center"> 150 min – <span itemprop="price" content="200.00">200 </span>  <span itemprop="priceCurrency" content="EUR">€</span>  </p>
        </div>
      </div>
       <div class="mt-4"> <?php include ('contact_button_small.php');?> 
         </div>  
    </div>
      </div>
           
                  <!--  box  -->
     <div class="col-lg-3 col-md-4 mb-4 mb-lg-0">        
      <div class="card rounded shadow-sm border-1 p-3">
        		<div itemscope itemtype="https://schema.org/Product">  
       <div class=" p-0"><img src="assets/img/card_grounding.webp" class="img-fluid d-block mx-auto mb-3" alt="Thai Massage">
    </div>
          <h4 class="h5 text-center"><span itemprop="name"> <?php echo $massage_36; ?></span>
 </h4>
          <p class="small text-muted font-italic"><span itemprop="description"><?php echo $massage_37; ?></span>
  </p>
        	<div itemprop="offers" itemscope itemtype="https://schema.org/Offer">    
          <p class="h6 text-center"> 90 min – <span itemprop="price" content="90.00"> 90 </span>  <span itemprop="priceCurrency" content="EUR">€</span> </p>
        </div>
      </div>
       <div class="mt-4"> <?php include ('contact_button_small.php');?> 
         </div>  
     </div>
      </div>
            <?php include ('contact_button.php');?>
     
    </div>
    

    
     <!--   DIVIDER -->        
<div class="mb-0 mt-4 container">
  <div class="row">
         <div class="col-5">  <hr> </div> 
         <div class="col-2 px-1 text-center"> <img src="assets/img/devider_massage.webp" style="height: 40px;" alt="Thai Massage Madeira delimiter"> </div>
         <div class="col-5"> <hr>  </div> 
       
  </div>
 </div>
    
      <!--    SECTION    -->
 <div class="row gx-0 mb-0 pb-0 mb-lg-0 justify-content-center">
                    <div class="col-lg-8">
                        <div class="text-center h-100 project" style="background-color:">
                            <div class="d-flex h-100">
                                <div class="project-text w-100 my-auto text-center text-lg-left mt-4 p-3">
                                    <h3 class="mb-3 "><?php echo $massage_38; ?></h3>
                                    <h4 class="mb-lg-0  h6">
                        <?php echo $massage_39; ?></h3>


<H2 class=" text-center h6 mt-4 mb-4"><?php echo $massage_40; ?></H2>


<h3 class="h6 mt-2"><?php echo $massage_41; ?></h3>


<p class="h6"><?php echo $massage_42; ?><p>



<p class="h6"><?php echo $massage_43; ?></p>
                                   
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    
                    
                    
                    
                    
                    
                                        <div class="col-lg-4"><img class="img-fluid" src="assets/img/massage5.png" alt="<?php echo $massage_44; ?>" /></div>

      
      
      
        <!--   DIVIDER -->        
<div class="row container">
         <div class="col-5">  <hr> </div> 
         <div class="col-2 text-center"> <img src="assets/img/devider_massage.webp" style="height: 40px;" alt="Thai Massage Courses devider"> </div>
         <div class="col-5"> <hr>  </div> 
 </div>
 
 <section class="projects-section mb-0 pb-0 mt-0 pt-0" id="#Courses" style="padding-bottom: 3rem; padding-top: 3rem; ">
              <div class="container px-4 px-lg-5">   
                <div class="text-center text-lg-left mt-0 pt-0" id="Classes">
			<h3 class="text-primary"><?php echo $massage_45; ?></h3>
<?php if (!empty($language)) $plink = "private-yoga-classes-madeira_".$language.".php";	
		if (empty($language)) $plink = "private-yoga-classes-madeira_en.php";
?>		
                       <a href="<?php echo $plink; ?>" class="btn btn-sm btn-primary"> <?php echo $massage_46; ?> </a>

  			</div>
        </div>
</section>
    
    
      
      
       
        
        <!-- ABOUT -->
        <section class="projects-section bg-light mb-0 mt-3" id="about" style="padding-bottom: 0rem; padding-top: 3rem; ">
            <div class="container px-4 px-lg-5">
                <!-- Featured Project Row-->
                <div class="row gx-0 mb-4 mb-lg-5 align-items-center">
                    <div class="col-xl-4 col-lg-4 text-center"><img class="img-fluid mb-3 mb-lg-0 float-right" src="https://shantihome.pt/assets/img/massage3.jpg" width="" alt="Best Thai Massage in Funchal" /></div>
                    <div class="col-xl-8 col-lg-8">
                        <div class="featured-text text-lg-left">
                            <h4 class=" text-center"><?php echo $massage_47; ?></h4>

<?php include('about_section.php'); ?>


  <div class="text-center mt-3"> <a class="btn btn-primary" href="about.php"><?php echo $massage_61; ?></a> </div>

                       
                        </div>
                    </div>
                </div>
            </div>
         </section>   
           
<!-- First Parallax Section -->
         <div class=" mt-0 pt-4 mb-5 d-none d-lg-block container text-center">
                <div class=""><img class="img-fluid" src="assets/img/main_bg_sm.png" alt="<?php echo $massage_62; ?>" style="width: 500px;"/></div>
</div>

</div>
</div>

<div class="d-block d-lg-none mb-0 mt-0 pt-0">
<img src="assets/img/main_bg_sm.png" class="img-fluid mt-0 pt-0" alt="<?php echo $massage_63; ?>">
</div> 

</div>



</div>
<!-- <div class="pt-5"> 
 
  <p class="h4 text-center text-white pt-4">“Your body exists in the past, your mind exists in the future. In yoga, they come together in the present.” </p> 
                		<p class="h5 text-center text-white">B.K.S. Iyengar</p> 
            </div> -->

<!-- Add More Parallax Sections Here -->
<!--   DIVIDER -->        
<div class="mb-4 mt-4 container">
  <div class="row">
         <div class="col-5">  <hr> </div> 
         <div class="col-2 text-center"> <img src="lotus.png" style="height: 40px;" alt="<?php echo $massage_64; ?>"> </div>
         <div class="col-5"> <hr>  </div> 
       
  </div>
 </div>
 
 <!-- ARTICLE OF Thai Yoga Massage in Madeira -->
   <section class="projects-section  mb-0 mt-3" id="about" style="padding-bottom: 0rem; padding-top: 3rem; ">
            <div class="container px-4 px-lg-5">
                <!-- Featured Project Row-->
                <div class="row gx-0 mb-4 mb-lg-5 align-items-center">
                        <div class=" text-lg-left">
                            <H2 class="h3 text-center"><?php echo $massage_art1; ?></H2>

<p class=""> <?php echo $massage_art2; ?></p>
       
        <p class=""><?php echo $massage_art3; ?> </p>
       
        <h3 class="text-center"> <?php echo $massage_art8; ?> </h3>
<p class=""> <?php echo $massage_art4; ?></p>
<p class=""><?php echo $massage_art5; ?> </p>
   <p class=""><?php echo $massage_art6; ?> </p>
<p class=""><?php echo $massage_art7; ?> </p>

                      
                                   <?php include ('contact_button.php');?>

                        </div>
                </div>
            </div>
         </section>   
 

  
<?php 
 include ('testimonial_massage.php');
// include ('map_testimonial.php');

?>



<section class="container mt-4 text-center">

       <!--   DIVIDER -->        
<div class="row container">
         <div class="col-5">  <hr> </div> 
         <div class="col-2 text-center"> <img src="assets/img/devider_massage.webp" style="height: 40px;" alt="Thai Massage Courses devider"> </div>
         <div class="col-5"> <hr>  </div> 
 </div>
 
 <h2 class="text-center mb-4 text-primary mt-3"> <?php echo $massage_art15; ?> </h2>
<!-- Question about Thai massage in Madeira 1 -->
<div itemscope itemtype="https://schema.org/Question">
<h3 itemprop="name"><?php echo $massage_art16; ?> </h3>
  </div>
    <div itemprop="suggestedAnswer acceptedAnswer" itemscope itemtype="https://schema.org/Answer">
  <div itemprop="text">
   <?php echo $massage_art17; ?>
    </div>
</div>

<!-- Question about Thai massage in Madeira 2 -->
<div itemscope itemtype="https://schema.org/Question">
<h3 itemprop="name"><?php echo $massage_art18; ?> </h3>
  </div>
    <div itemprop="suggestedAnswer acceptedAnswer" itemscope itemtype="https://schema.org/Answer">
  <div itemprop="text"> 
   <?php echo $massage_art19; ?>
    </div>
</div>

<!-- Question about Thai massage in Madeira 3 -->
<div itemscope itemtype="https://schema.org/Question">
<h3 itemprop="name"><?php echo $massage_art20; ?> </h3>
  </div>
    <div itemprop="suggestedAnswer acceptedAnswer" itemscope itemtype="https://schema.org/Answer">
  <div itemprop="text"> 
   <?php echo $massage_art21; ?>
    </div>
</div>

</section>


<?php include ('footer_main.php');?>
