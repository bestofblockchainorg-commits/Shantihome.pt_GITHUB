<?php
 error_reporting(E_ALL);
 ini_set('display_errors', 1);


$current_url = $_SERVER['REQUEST_URI'];

if (!empty($_GET['id']))  $c_id = $_GET['id'];
if (empty($_GET['id']))  $c_id = 1; 


// --- GET DATA OF THE EVENT ----

$path    = 'courses';
$files = scandir($path);
$files = array_diff(scandir($path), array('.', '..'));
$k= $c_id+1;
$event_id = $files[$k];
// var_dump($files);


// get files of event
$description_file = "courses/".$event_id."/description.php";
$plan_file = "courses/".$event_id."/plan.php";

// echo $description_file;


//  LANGUAGE 
if (empty($language)) $language = "en";
$events_link = "yoga-massage-events-".$language.".php";
$yoga_link = "private-yoga-classes-madeira_".$language.".php";
$massage_link = "thai-yoga-massage-madeira_".$language.".php";
$events_link = "yoga-teacher-madeira-".$language.".php";


if (empty($lang_file)) {
$lang_file = "en.php";
require ("$lang_file");
}

    
$lang_data = "courses/".$event_id."/".$language.".php";
 require($lang_data);

?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
 <!--  SEO TAGS -->  
        <title><?php echo $course_title; ?></title>
  		<meta name="description" content="<?php echo $course_description; ?>">
  		<meta name="keywords" content="Thai massage course, Thai massage training, Thai massage certification, Thai massage school, Thai yoga massage course, Thai yoga massage training, traditional Thai massage course, Thai massage classes, learn Thai massage, Thai massage therapist training, professional Thai massage course, ITM Thai massage style, Thai massage level 1, Thai massage level 2, advanced Thai massage course, beginner Thai massage course, Thai massage workshop, holistic massage training, bodywork training, wellness massage course, Thai massage online course, Thai massage intensive, Thai massage retreat course, Thai massage Europe, Thai massage Portugal, Thai massage Madeira, Thai massage Funchal"/>
        <meta name="author" content="Thai massage studio Madeira Funchal" />

    <!-- OPEN GRAPH --> 
		<meta property="og:title" content="Certified Thai Massage courses" />
		<meta property="og:description" content="Become traditional Thai massage certified massagist.">
		<meta property="og:type" content="article" />
		<meta property="og:url" content="<?php echo $current_url; ?>" />
		<meta property="og:image" content="https://shantihome.pt/assets/img/card_face.webp" />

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
        <link href="css/styles2.css" rel="stylesheet" />
      
    </head>
    
    <body id="page-top">
       
    <?php include ('main_menu.php'); 
    
    


//echo $lang_data;
    
    
    ?>
 
        <!-- Masthead OLD HEADER -->
<!--        <header class="masthead" style="background: linear-gradient(to bottom, rgba(0, 0, 0, 0.5) 0%, rgba(0, 0, 0, 0.8) 90%, #000 100%), url(assets/img/main_bg1.jpeg);">
            <div class="container px-4 px-lg-5 d-flex h-100 align-items-center justify-content-center">
	 
			<div class="text-center ">
				<p class="text-center text-white-50 mb-0 pb-0 h3" style="font-size: 2em;">  <?php echo $course_title; ?></p>
                <p class="h4 text-white-50 text-center mt-2 mb-0 pb-0" style="font-family: Optima, sans-serif;"><?php echo $course_date; ?></p>

                  <p class="text-center text-white-50 mt-0 pt-0 mb-0 pb-0"> <hr class="mt-0 pt-0 text-white-50"> </p>
                      
  <p class="h3 text-white-50" style="font-family: Optima, sans-serif;"><?php echo $course_description; ?></p>
  <p class="h4 text-white-50 text-center mt-3" style="font-family: Optima, sans-serif; "><?php echo $course_location; ?></p> 
 <!-- <p class=" text-white-50" style="font-family: Optima, sans-serif;">Yoga Retreats</p> -->
                     
 <!--             <div class="text-center">   <img src="https://ojin.cz/wp-content/uploads/arrow-down.gif" style="height: 50px;"> </div>
                    </div>
            </div>
        </header>  -->
<!--  END OLD HEDER -->   

<!-- ================== NEW HEADER ==================  -->
     <header class="" >
    <div id="carouselExampleIndicators" class="carousel slide" data-bs-ride="carousel">
  <div class="carousel-indicators">
  <?php  
  $slide = 0;
  foreach ($files as $event) { ?> 
   <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to=" <?php echo $slide; ?>" class="active" aria-current="true" aria-label="Slide <?php echo $slide+1; ?>"></button>
  
  
  <?php 
  $slide++;
  } ?>
  

  </div>
  
  <div class="carousel-inner"> 
  <!-- MAIN -->
  <?php 
  $i=1;
   foreach ($files as $event) {  
  $file_main = "courses/".$event."/main.php";
  $main_data = file($file_main);
 
  ?>
  
    <div class="carousel-item <?php if ($i == "1") echo " active"; ?>">
      <div class="masthead" style="background: linear-gradient(to bottom, rgba(0, 0, 0, 0.5) 0%, rgba(0, 0, 0, 0.8) 90%, #000 100%), url(assets/img/main_bg1.jpeg);">
    <div class="container px-4 px-lg-5 d-flex h-100 align-items-center justify-content-center">
      
      <div class="text-center container p-2">
      <p class="text-center text-white-50 mb-0 pb-0 h3" style="font-size: 2em;">  <?php echo $main_data[0]; ?></p>
                <p class="h4 text-white-50 text-center mt-2 mb-0 pb-0" style="font-family: Optima, sans-serif;"><?php echo $main_data[1]; ?></p>

                  <p class="text-center text-white-50 mt-0 pt-0 mb-0 pb-0"> <hr class="mt-0 pt-0 text-white-50">  </p>
                      
                                    <p class="h4 text-white-50 text-center mt-2 mb-0 pb-0" style="font-family: Optima, sans-serif;"><?php echo $main_data[2]; ?></p>
                                                       <p class="h6 text-white-50 text-center mt-2 mb-0 pb-0" style="font-family: Optima, sans-serif;"><?php echo $main_data[3]; ?></p>   
      
      <?php // include('contact_button.php'); ?>
      	<div class=" text-center mt-3">
		<a href="massage_course_new.php?id=<?php echo $i; ?>#about" class="btn btn-sm btn-primary btn-rounded p-2" >
 	 <?php echo $course_5; ?>
 	 </a>
 	
 	 </div>

    
      </div>
</div>
</div>
 </div>
 
<?php 
$i++;
} ?>     
   

  </div>
    
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>

 

</div>
</header>
<!-- END NEW HEADER -->   
   
    
    <div class="container">    
    
 <?php 

 if (file_exists($description_file)) include ($description_file);
  if (file_exists($plan_file)) include ($plan_file);


 ?>
       
                        
        
      
         <!--   DIVIDER -->        
<div class="mb-4 mt-4 container">
<div class="row">
         <div class="col-5">  <hr> </div> 
         <div class="col-2 text-center"> <img src="lotus.png" style="height: 40px;" alt="Funchal Yoga Madeira flower"> </div>
         <div class="col-5"> <hr>  </div> 
       
 </div>
 </div>            
 
 <section class="projects-section mb-0 pb-0 mt-0 pt-0" id="#about" style="padding-bottom: 3rem; padding-top: 3rem; ">
              <div class="container px-4 px-lg-5">   
                <div class="text-center text-lg-left mt-0 pt-0" id="Classes">
			<h4 class="text-primary"><?php echo $course_1; ?> </h4>
			<p class="h6"> <i class="fa fa-graduation-cap text-primary" aria-hidden="true"></i>
<?php echo $course_2; ?></p>
<div class="text-primary h3 mt-4 mb-0 pb-0"> <i class="fa fa-exclamation-triangle" aria-hidden="true"></i>
</div>
<p class="mt-1 h6"><?php echo $course_3; ?></p>
			
			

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
			<h4 class="text-primary"><?php echo $course_4; ?> </h4>
			
		<?php include('certificates_ru.php'); ?>
			

   <div class="text-center mt-3"> <a class="btn btn-primary" href="about.php"><?php echo $course_5; ?></a> </div>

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
  
  
   
   
   <?php include ('massage_course_timetable.php');?>
   
   
   
   
   
   
   
  
<?php include ('footer_main.php');?>
