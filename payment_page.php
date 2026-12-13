<?php

?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
 <!--  SEO TAGS -->  
        <title>Payments for Yoga classes and Thai massage in Funchal, Madeira. </title>
  		<meta name="description" content="Pay online for Group and Private Yoga classes, Thai massage in Funchal, Madeira. We accept crypto, bank transfers and cash payments. ">
  		<meta name="keywords" content="Pay online, pay for Hatha Yoga, Yoga, Madeira, Fucnhal, Yoga classes, Thai massage, Yoga massage, sessions"/>
        <meta name="author" content="Madeira Thai Massage and Yoga Funchal" />

    <!-- OPEN GRAPH --> 
		<meta property="og:title" content="Pay for massage and Yoga classes in Funchal, Madeira." />
		<meta property="og:description" content="Payments for Thai massage and Yoga in the center of Funchal, Madeira.">
		<meta property="og:type" content="article" />
		<meta property="og:url" content="https://shantihome.pt/payment_page.php" />
		<meta property="og:image" content="https://shantihome.pt/assets/img/yoga_02.webp" />

        <link rel="icon" type="image/x-icon" href="assets/img/favicon.ico" />
        <!-- Font Awesome icons (free version)-->
        <script src="https://use.fontawesome.com/releases/v6.1.0/js/all.js" crossorigin="anonymous"></script>
        <!-- Google fonts-->
        <link href="https://fonts.googleapis.com/css?family=Varela+Round" rel="stylesheet" />
        <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet" />
        <!-- Core theme CSS (includes Bootstrap)-->
        <link href="css/styles2.css" rel="stylesheet" />
    </head>
    
    <body id="page-top">
<script>
document.getElementById('div1').style.display = 'none';
document.getElementById('div2').style.display = 'none';
document.getElementById('div3').style.display = 'none';
document.getElementById('div4').style.display = 'none';

function showDiv()
{
   var dl =  document.getElementById('selectum');
   var dv = dl.value;
   	if(dv == 's0')
          {
            document.getElementById('div1').style.display = 'block';
			document.getElementById('div2').style.display = 'none';
			document.getElementById('div3').style.display = 'none';
			document.getElementById('div4').style.display = 'none';
          }
          if(dv == 's1')
          {
            document.getElementById('div1').style.display = 'none';
			document.getElementById('div2').style.display = 'block';
			document.getElementById('div3').style.display = 'none';
			document.getElementById('div4').style.display = 'none';
          }
    if(dv == 's2')
          {
            document.getElementById('div1').style.display = 'none';
			document.getElementById('div2').style.display = 'none';
			document.getElementById('div3').style.display = 'block';
			document.getElementById('div4').style.display = 'none';
          }
           if(dv == 's3')
          {
            document.getElementById('div1').style.display = 'none';
			document.getElementById('div2').style.display = 'none';
			document.getElementById('div3').style.display = 'none';
			document.getElementById('div4').style.display = 'block';
          }
   
   
   
}

function myFunction1(copyText) {
  // Get the text field
 //  var copyText = document.getElementById("myInput");

  // Select the text field
 // copyText.select();
 // copyText.setSelectionRange(0, 99999); // For mobile devices

   // Copy the text inside the text field
  navigator.clipboard.writeText(copyText);

  // Alert the copied text
  alert("Copied the text: " + copyText);
}

</script>
     <?php  include ('main_menu.php'); ?>
        <!-- Masthead -->
        <header class="" style="background: linear-gradient(to bottom, rgba(0, 0, 0, 0.15) 0%, rgba(0, 0, 0, 0.7) 90%, #000 100%), url(assets/img/payments_bg.webp);">
            <div class="container px-4 px-lg-5 d-flex h-100 align-items-center justify-content-center">
	 
			<div class="text-center ">
				<p class=" text-white-50 mb-0 pb-0 h4 mt-5 pt-5" style="font-size: 3em;">ℂ𝕣𝕪𝕡𝕥𝕠 ℙ𝕒𝕪𝕞𝕖𝕟𝕥𝕤</p>
                  <div class="text-center text-white-50 mb-0 pb-0"> <hr> </div>
                <div class="p-4 ">  
                 <h4 class="text-white"> To pay, choose crypto and make transfer. </h4>    
                  <select class="form-select  " id="selectum" name="form_select" onchange="showDiv()"  style="font-size: 25px; text-align-last:center;">
   <option value="s0" style="font-size: 40px; text-float: center;">Bitcoin | BTC</option>
   <option value="s1">Ethereum | ETH</option>
   <option value="s2">Tether | USDT TRC20</option>
   <option value="s3">USDC ERC20 | ETH</option>
</select>

<!-- BITCOIN -->
<div id="div1" style="display:block" class="text-white-50 h3">
<p class="text-break text-white"> BITCOIN (BTC):</p>
 <p class="h6 text-break text-white" id="address">bc1qws0rw4p8rtqfz8sdaqumwggsxfuskeszu4tche</span>
<i class="fa-solid fa-copy text-white" onclick="myFunction1('bc1qws0rw4p8rtqfz8sdaqumwggsxfuskeszu4tche')"></i>
 </p>
<img class="img-fluid" src="assets/img/pay_bitcoin.webp">
 </div>

<!-- ETHEREUM -->
<div id="div2" style="display:none" class="text-white h3">
<p class="text-break text-white"> ETHEREUM (ETH):</p> <p class="h6 text-break text-white" id="address">0xAd29c7F243a4b077aE48387658b7a5452493D7c2  <i class="fa-solid fa-copy text-white" onclick="myFunction1('0xAd29c7F243a4b077aE48387658b7a5452493D7c2')"></i>
</p>
<img class="img-fluid" src="assets/img/pay_eth.webp"> </div>
<!-- USDT TRC20 -->
<div id="div3" style="display:none" class="text-white-50 h3"><p class="text-break text-white"> Tether | USDT TRC20 </p> <p class="h6 text-break text-white" id="address">TAyVqBPahVT98LdfZsdmyzFiBoLAgTkKLX</span>
 <i class="fa-solid fa-copy text-white" onclick="myFunction1('TAyVqBPahVT98LdfZsdmyzFiBoLAgTkKLX')"></i></p>
<img class="img-fluid" src="assets/img/pay_USDT_TRC20.webp"></div>

<!-- USDC ERC20 -->
<div id="div4" style="display:none" class="text-white-50 h3"><p class="text-break text-white"> USDC ERC20|ETH: <p class="h6 text-break text-white" id="address">0xAd29c7F243a4b077aE48387658b7a5452493D7c2</span> <i class="fa-solid fa-copy text-white" onclick="myFunction1('0xAd29c7F243a4b077aE48387658b7a5452493D7c2')"></i></p>
<img class="img-fluid" src="assets/img/pay_eth.webp"> </div>



				</div>
            </div>
        </div>
    </header>
        

      
 
 

 
    

<?php include ('footer_main.php');?>
`