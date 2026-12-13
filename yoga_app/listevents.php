<?php


?>

                 <div class=" ">
                    <div class="col-lg-6 mx-auto">
                        <div class="card">
                            <div class="card-body">
                                <div class="card-title">
                                    <h4>Area: MADEIRA.</h4>
                     <?php $file_master = "_masters/".$user_id.".txt"; 
                       if (file_exists($file_master))    echo "<a href=\"?addevent\" class=\"btn btn-outline-secondary btn-sm\"> Add event </a>"; 
                     ?>
                                </div>
                            </div>
                         </div>   
          <?php  $path    = '_events';
$files = scandir($path);
$files = array_diff(scandir($path), array('.', '..'));

foreach ($files as $file) {
		$file_profile = "_events/".$file;
	if (!is_dir($file_profile)) {
		$geo = explode(".txt", $file);
		$id = $geo[0];
//	echo $file_profile;
		$profile_data = file($file_profile);
		$profile_info = explode("|", $profile_data[0]);
// echo "<hr>";
// var_dump($profile_info);
$event_id = explode(".txt", $file);
$event_id = $event_id[0];
$link = "?showevent&event=".$event_id;

		echo "
		 <a href=\"$link\" >
		<div class=\"card m-1 p-0\">
			<div class=\"card-body p-1 pb-0\">
  <div class=\"row\"> 
  <div class=\"col-4 text-center\"> 
  <img src=\"_events/images/$profile_info[13]\" class=\"card-img-top rounded\" alt=\"$profile_info[1]\" style=\"max-width: 90px;\">

  </div>";
  
  echo "<div class=\"col-8 text-center\">"; 
  echo "  <p class=\"h6 mb-0\">$profile_info[1]</p> 
  <p class=\"small muted mt-0 mb-0\">$profile_info[2]</p>";
  
  
// ----- LIST OF ACTIVITIES ---------
$count=0;
if (empty($profile_info[14])) echo "No activities";  
                                    else { echo " "; $activity = explode(",", $profile_info[14]); $count=0; 
                                    		foreach($activity as $act) { 
                                    		if ((!empty($act)) && ($count < 1)) echo "<button type=\"button\" class=\"btn btn-sm mb-1 btn-rounded btn-outline-secondary \">".$act."</button> "; 		
                                    			$count++;
                                    			}
                                    			}  
                                    		 
    $hidden_items = $count - 1;
  if ($hidden_items > 0)  echo    "<button type=\"button\" class=\"btn btn-sm mb-1 btn-rounded btn-outline-secondary \">+".$hidden_items." more..</button>";   
  echo " 
 <p class=\"h6\"><small> $profile_info[17] </small></p>
  </div>
</div>
</div>
</div>
</a>";
		}
		}                             
                    
                                                     
            ?>          
                                </div> <!-- END TABLE -->         
                              </div>
                           </div>
                        </div>
                    </div>
