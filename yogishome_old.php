<?php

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
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
       <!--  SEO TAGS -->  
        <title>Retreat center in Funchal Madeira by ShantiHome.pt</title>
  		<meta name="description" content="Join our retreat Yoga retreat center on Madeira as tourist, master or participant. We practise Hatha-Yoga, Thai massage, Pranayama, meditations, Flow yoga, private and group classes, Yoga studio, breathwork, outdoor Yoga classes, Yoga retreats, Yoga nature emmersion retreats in Madeira, couple Yoga, AcroYoga.">
  		<meta name="keywords" content="retreat Yoga center, Book Yoga class, Yoga in Funchal, Yoga in Madeira, Hatha-Yoga, Thai massage, Pranayama, meditations, Flow yoga, private and group Yoga classes, Yoga studio, breathwork, outdoor Yoga classes, Yoga retreats, Yoga nature emmersion retreats in Madeira, couple Yoga, AcroYoga."/>
        <meta name="author" content="Madeira Yoga Funchal" />

    <!-- OPEN GRAPH --> 
		<meta property="og:title" content="Yoga retreat center in Funchal, Madeira" />
		<meta property="og:description" content="Join our retreat Yoga retreat center on Madeira as master, tourist or participant.">
		<meta property="og:type" content="article" />
		<meta property="og:url" content="https://shantihome.pt/yoga/" />
		<meta property="og:image" content="https://shantihome.pt/yoga/assets/img/yoga_02.png" />

        <link rel="icon" type="image/x-icon" href="assets/favicon.ico" />
        <!-- Font Awesome icons (free version)-->
        <script src="https://use.fontawesome.com/releases/v6.1.0/js/all.js" crossorigin="anonymous"></script>
        <!-- Google fonts-->
        <link href="https://fonts.googleapis.com/css?family=Varela+Round" rel="stylesheet" />
        <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet" />
        <!-- Core theme CSS (includes Bootstrap)-->
        <link href="css/styles.css" rel="stylesheet" />
    </head>
    <style>
  body{margin-top:20px;}
.timeline {
    border-left: 3px solid #727cf5;
    border-bottom-right-radius: 4px;
    border-top-right-radius: 4px;
    background: rgba(114, 124, 245, 0.09);
    margin: 0 auto;
    letter-spacing: 0.2px;
    position: relative;
    line-height: 1.4em;
    font-size: 1.03em;
    padding: 50px;
    list-style: none;
    text-align: left;
    max-width: 40%;
}

@media (max-width: 767px) {
    .timeline {
        max-width: 98%;
        padding: 25px;
    }
}

.timeline h1 {
    font-weight: 300;
    font-size: 1.4em;
}

.timeline h2,
.timeline h3 {
    font-weight: 600;
    font-size: 1rem;
    margin-bottom: 10px;
}

.timeline .event {
    border-bottom: 1px dashed #e8ebf1;
    padding-bottom: 25px;
    margin-bottom: 25px;
    position: relative;
}

@media (max-width: 767px) {
    .timeline .event {
        padding-top: 30px;
    }
}

.timeline .event:last-of-type {
    padding-bottom: 0;
    margin-bottom: 0;
    border: none;
}

.timeline .event:before,
.timeline .event:after {
    position: absolute;
    display: block;
    top: 0;
}

.timeline .event:before {
    left: -207px;
    content: attr(data-date);
    text-align: right;
    font-weight: 100;
    font-size: 0.9em;
    min-width: 120px;
}

@media (max-width: 767px) {
    .timeline .event:before {
        left: 0px;
        text-align: left;
    }
}

.timeline .event:after {
    -webkit-box-shadow: 0 0 0 3px #727cf5;
    box-shadow: 0 0 0 3px #727cf5;
    left: -55.8px;
    background: #fff;
    border-radius: 50%;
    height: 9px;
    width: 9px;
    content: "";
    top: 5px;
}

@media (max-width: 767px) {
    .timeline .event:after {
        left: -31.8px;
    }
}

.rtl .timeline {
    border-left: 0;
    text-align: right;
    border-bottom-right-radius: 0;
    border-top-right-radius: 0;
    border-bottom-left-radius: 4px;
    border-top-left-radius: 4px;
    border-right: 3px solid #727cf5;
}

.rtl .timeline .event::before {
    left: 0;
    right: -170px;
}

.rtl .timeline .event::after {
    left: 0;
    right: -55.8px;
}
    
    </style>
    
    <body>
     <?php include('menu_blog.php'); ?>
        <!-- Masthead-->
           <hr class="pt-4"> 


 <div class="container">
    <div class="row mt-5">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body text-center">
                
                <h1 class="card-title mt-4">YOGIS' HOME ON MADEIRA. </h1>
                              
                <h3 class="h6 mt-4">Our Yoga Retreat Center <strong>«ShantiHॐe»</strong> based in the forest of Santa
Cruz Camacha is designed to host a group of 16-20 people at once. It
has 6 separated rooms with private bathrooms and balconies, common
space for breakfast and evening gatherings and a huge outdoors Yoga
Shala with a breathtaking view.</h3>


<h3 class="h6 mt-4">Our main wish was to create a community of yogis, to invite Yoga
Teachers from all over the world, specialized in all the different
types of Hatha Yoga, Ashtanga Vinyasa, Vinyasa Flow, Bhakti Yoga,
Kundalini Yoga, Raja Yoga to share their knowledges and experience
with those who are ready to grow and willing to learn.  And at the
same time to give our guests an opportunity to explore the amazingly
beautiful Island of Madeira, to go levada, verada hiking in a
like-minded community, to benefit from daily meditation, asana and
pranayama practices before the sunrise and to enjoy sunsets on Pico de
Ruivo, to swim in the Atlantic Ocean and to try local vegetarian menu
and slow leaving.</h3>



<h3 class="h6 mt-4">Our Yogis’ Hॐe is a place to sing, to dance, to eat, to practice Yoga
and to grow, it’s a home for all travelers looking  for it. </h3>


<h3 class="h6 mt-4">And while Yogis’Home is still under construction you may join <a href="https://www.instagram.com/shantihome.pt/">Instagram community</a> and subscribe to
receive updates and a special 25% discount for the first Yoga Retreat in Yogi’s Hॐe! 

<?php  if (!empty($email)) { ?>
 <!-- MANDUKA ALERT -->
<div id="subscribed" class="alert alert-success alert-dismissible fade show text-center m-0" role="alert">
  <strong>You have successfully subscribed!</strong> 
   <button type="button" class="btn-close" data-dismiss="alert" aria-label="Close"></button> 
</div>
<?php } 
if (empty($email)) { 

?>
<div class="input-group-newsletter mt-4">
							<form action="" method="POST">
                                <div class="col-lg-6 mx-auto"><input class="form-control" id="emailAddress" type="email" name="maddress" placeholder="Enter email address..." aria-label="Enter email address..." data-sb-validations="required,email" /></div>
                                <div class="col-auto mt-3"><button class="btn btn-primary" id="submitButton" type="submit">Subscribe now for 25% discount</button></div>
                           </form>
                            </div>
<?php } ?>
                      <h3 class="h5 mt-4">Follow our progress in this section. If you wish to support us, contact and we would be pleased if You become part of the project. <br> Thanks!  </h3>

                    <h2 class="h4 card-title mt-4">YOGIS' HOME timeline. </h2>
              
                    <div id="content mt-4">
                        <ul class="timeline mt-4">
                          <li class="event" data-date="Apr,24 - ...">
 			<h4>Engineering plans design.</h4>
              <p><em></em></p>
              
              <ul>
                <li>Designing all technical documents, required for construction.</li>
                <li>Discussing all technical aspects of the future construction. </li>
                <li>Should take no more than 6 months...;)</li>
              </ul>
              </p>                            </li>
                            <li class="event" data-date="Jun,23 - Apr,24">
 			<h4>Approval of the Santa Cruz City Hall.</h4>
              <p><em>Bruno Martins</em></p>
              
              <ul>
                <li>Waiting for the project approval by the City Hall.</li>
                <li>Hoping for the positive answer. </li>
                <li>It takes a lot of time ;(</li>
              </ul>
              </p>                            </li>
                            <li class="event" data-date="Sept,22 - Jun,23">
 					<h4>Architectural project design.</h4>
              <p><em>Bruno Martins - architect and just lovely person.</em></p>
              <p>
              <ul>
                <li>Architectural design of the future hॐe.</li>
                <li>Inside plans and outside design. </li>
                <li>Territory conception and general plot plan.</li>
              </ul>
              </p>                            </li>
               <li class="event" data-date="Jul,22 - Sept,22">
				<div class="resume-item">
              <h4>Searching and buying the land</h4>
              <p><em>Alonso Passos - busy and talanted lawyer to help us.</em></p>
                                       <ul>
                <li>Looking for the optimal location for the future SHANTI HॐE project on Madeira.</li>
                <li>Spending weeks on idealista and real-estate agencies sites.</li>
                <li>Spending days to look through all the interesting variants.</li>
                <li>Negotiating price and preparing all the documents. Alonso helped us with all and every aspect -  NIF, bank-account, notary and negotiations. Love you! </li>
              </ul>
                                          </li>
                  <li class="event" data-date="Aug,21 - June,22">
				<div class="resume-item"> 
                 <h4>General concept.</h4>
              <p><em>Being found of Yoga and Meditation we decided to make a special place to communicate, share and absorb knowledge, practises and individual experience of everybody going from outside worlds hustle to inner peace. </em></p>
              <p>
              <ul>
                <li>Traveling to different countries and locations. Getting experience of retreat and spiritual places.</li>
                <li>Making up our mind to create social retreat center. </li>
                <li>Debates and discussions of how it should be.</li>
                 <li>Getting list of criteria for SHANTI HॐE location, taking into account family situation, geo-political, economical and cultural aspects.</li>
                 <li>Getting to know Madeira and choosing it for SHANTI HॐE space.</li>
              </ul>
              </p> 
              </div>                        
                                          
                                          
                                          
                                          
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
     <!--    --> 
     
     <!-- GALLERY -->  
  <section class="projects-section pb-0 mb-0 mt-4 pt-4" id="gallery" >
     <!-- Project One Row-->
              <div class="container px-4 px-lg-5">  
               
                <div class="text-center text-lg-left mt-0 pt-0" >
                        <h2> Pictures of Madeira Island and our project. </h2>
                </div>
     
        <div class="row gx-0 mb-0  justify-content-center">
                    <div class="col-lg-4 p-2"><img class="img-fluid" src="assets/img/madeira_3.jpeg" alt="Yoga Funchal Madeira ShantiHome " /></div>
                    <div class="col-lg-4 p-2"><img class="img-fluid" src="assets/img/madeira_1.jpeg" alt="Yoga Funchal Madeira ShantiHome" /></div>
                    <div class="col-lg-4 p-2"><img class="img-fluid" src="assets/img/madeira_2.jpeg" alt="Yoga Funchal Madeira ShantiHome" /></div>

                </div>
       
        <div class="row gx-0 mb-0 justify-content-center">
                    <div class="col-lg-4 p-2"><img class="img-fluid" src="assets/img/scheme_00.png" alt="Yoga Funchal Madeira ShantiHome" /></div>
                    <div class="col-lg-4 p-2"><img class="img-fluid" src="assets/img/scheme_02.png" alt="Yoga Funchal Madeira ShantiHome" /></div>
                    <div class="col-lg-4 p-2"><img class="img-fluid" src="assets/img/scheme_01.png" alt="Yoga Funchal Madeira ShantiHome" /></div>

                </div>
       
     
     </div>
   </section>    
     
     
     
     
     
     
       
     
        <div class="flex col-12 mx-auto">
 <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d53745.287916292065!2d-16.916233076609036!3d32.65730203404926!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0xc6061e787fbfe0f%3A0x2a0bfe935f0cb92c!2sshantihome.pt!5e0!3m2!1sru!2sde!4v1711280186791!5m2!1sru!2sde" width="100%" height="400" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
</div>
        
     <!-- MODAL -->   
        <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">BOOK YOUR VISIT</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
      <h5></h5>
          <div class="mb-3">
            <label for="recipient-name" class="col-form-label">Write me in WHATS APP (+351931878513):</label>
             <p> <a href="https://wa.me/351931878513" type="button" class="btn btn-success" target="blank">SEND WHATS APP MESSAGE</a></p>
          </div>
          <div class="mb-3">
            <label for="recipient-name" class="col-form-label">SEND me EMAIL:</label>
            <p>
              <a href="mailto:shantihome.pt@gmail.com" type="button" class="btn btn-success" target="blank">EMAIL CONTACT</a>
              </p>
          </div>
          <div class="mb-3">
            <label for="recipient-name" class="col-form-label">Call me (+351931878513):</label>
            <p>
              <a href="tel:+351931878513" type="button" class="btn btn-success" target="blank">CALL ME</a>
              </p>
          </div>
          
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>
       
      <?php include ('footer_main.php');?>
