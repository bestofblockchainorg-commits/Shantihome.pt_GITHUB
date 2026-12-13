<?php 
if (empty($lang_file)) {
$lang_file = "en.php";
require ("$lang_file");
}
?>




<div class="">
    	<button type="button" class="btn btn-outline-white shadow-lg mt-3"   data-bs-toggle="modal" data-bs-target="#bookModal"> 
    	<span class="">ॐ <?php echo $massage_vila_13; ?> ॐ </span> </button>
	 </div>
	 
   
    <div class="modal fade" id="bookModal" tabindex="-1" aria-labelledby="bookModal" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content" style="background-image: url('assets/img/villas_bg4.webp')">
      <div class="modal-header">
        <p class="modal-title h5 text-center" id="registerModalLabel"  style="font-family: Cinzel, serif; font-size: 15px; font-weight: bold; color:#5e431a;"><?php echo $massage_vila_12; ?></p>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body text-center">
          <div class="mb-3">
         <p> <a href="https://wa.me/351931878513" type="button" class="btn btn-warning rounded-pill" target="blank"><i class="fa fa-phone" aria-hidden="true"></i>
 <?php echo $button_3; ?> <i class="fa fa-phone" aria-hidden="true"></i></a>  </p>
          <p class=""  style="font-family: Cinzel, serif; font-size: 15px; font-weight: bold; color:#5e431a;"> Email: <a href="mailto:shantihome.pt@gmail.com" class=""  style="font-family: Cinzel, serif; font-size: 15px; font-weight: bold; color:#5e431a;"><i class="fa fa-envelope-open" aria-hidden="true"></i>
info@shantihome.pt </a></p>
          <p class=""  style="font-family: Cinzel, serif; font-size: 15px; font-weight: bold; color:#5e431a;"> Tel:  <a href="tel:+351931878513"  style="font-family: Cinzel, serif; font-size: 15px; font-weight: bold; color:#5e431a;"><i class="fa fa-phone" aria-hidden="true"></i>+351 931 878 513</a> </p>
           </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-dark btn-sm p-2" data-bs-dismiss="modal"  style="font-family: Cinzel, serif; font-size: 15px; font-weight: bold; "><?php echo $button_2; ?></button>
      </div>
    </div>
  </div>
</div>
   
   
  
   