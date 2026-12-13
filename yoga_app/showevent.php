<?php
if (!empty($_GET['event'])) $event_id = $_GET['event'];
$event_file = "_events/".$event_id.".txt";
$description_file = "_events/description/".$event_id.".txt";

$event_data = file($event_file);
$event_data = explode("|", $event_data[0]);
var_dump($event_data);

$description = file_get_contents($description_file);
$replace = "</p><p class=\"mt-0 mb-0\">";
$description = str_replace("*",$replace,$description);
// $description = 
?>

                <div class="">
                    <div class="col-lg-6 mx-auto">
                        <div class="card">
                            <div class="card-body">
                                <div class="media align-items-center mb-4">
                      <?php if (!empty($event_data[13]))  $avatar = "_events/images/".$event_data[13]; 
                      			else { $avatar = "https://static.vecteezy.com/system/resources/previews/030/504/837/non_2x/avatar-account-flat-isolated-on-transparent-background-for-graphic-and-web-design-default-social-media-profile-photo-symbol-profile-and-people-silhouette-user-icon-vector.jpg";  }      
                          ?>   
                                 
  <img class="mr-3 rounded" src="<?php echo $avatar; ?>" width="80"  alt=""> 
  
                                    <div class="media-body">
                                        <h3 class="mb-0"> <?php echo $event_data[1]; ?></h3>
    <?php
   // ---- FREE ------- 
    if (empty($event_data[9])) echo "<div class=\"badge bg-info text-white h-6\">  echo $event_data[2] </div>";
  // ------- ONE PRICE -------
    if ((!empty($event_data[9]) && ($event_data[2] == "one"))) echo "<div class=\"badge bg-info text-white h-6\">  $event_data[9] </div>";
// ------- DIFFERENT  PRICES -------
    if ((!empty($event_data[9]) && ($event_data[2] == "different"))) { 
    
    
    echo "<div class=\"badge bg-info text-white h-6\">  $event_data[2] </div>";
}

    ?>
                                        <p class="text-muted mb-0"><?php echo $event_data[2]; ?></p>
                                        <div class="badge bg-secondary text-white h-6"> <?php echo $event_data[4]; ?> </div>
                                         <div class="badge bg-secondary text-white h-6"> <?php echo $event_data[5]; ?> </div>
                                    </div>
                                </div>
                                
                                <p> 📍 <?php echo $event_data[17]; ?>
                            		 
                                    </p>
                                
                                  <h4>Description</h4>
                                <div class="row mb-1">  
                                <div class="text-muted"><?php echo "<p>".$description."</p>"; ?> </div>
                               </div>
                                <ul class="card-profile__info">
                                    <li class="mb-1"><strong class="text-dark mr-4">Mobile</strong> <span>01793931609</span></li>
                                    <li><strong class="text-dark mr-4">Email</strong> <span>name@domain.com</span></li>
                                </ul> 
                                   
                                </div>

                               
                            </div>
                        </div>  
                    </div>
                </div>