<?php 
if (empty($lang_file)) {
$lang_file = "en.php";
require ("$lang_file");
}
?>

<div class="text-center mt-3 pt-2">
    	<button type="button" class="btn btn-primary rounded-pill " data-bs-toggle="modal" data-bs-target="#bookModal"> 
    	<span class="">&#2384 <?php echo $button_1; ?> &#2384</span> </button>
	 </div>
	 
   
    <div class="modal fade" id="bookModal" tabindex="-1" aria-labelledby="bookModal" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <p class="modal-title h5 text-center" id="registerModalLabel"><?php echo $button_1; ?></p>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body text-center">
          <div class="mb-3">
          <p> Email: <a href="mailto:shantihome.pt@gmail.com" ><i class="fa fa-envelope-open" aria-hidden="true"></i>
info@shantihome.pt </a></p>
          <p> Tel:  <a href="tel:+351931878513"><i class="fa fa-phone" aria-hidden="true"></i>+351 931 878 513</a> </p>
           </div>
              <a href="https://wa.me/351931878513" type="button" class="btn btn-primary rounded-pill" target="blank"><i class="fa fa-phone" aria-hidden="true"></i>
 <?php echo $button_3; ?> <i class="fa fa-phone" aria-hidden="true"></i></a>  
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-dark btn-sm p-2" data-bs-dismiss="modal"><?php echo $button_2; ?></button>
      </div>
    </div>
  </div>
</div>
   
   
  
   