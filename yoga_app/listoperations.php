<?php

$balans_file = "_balanses/".$user_id."_balans.txt";
$operations_file = "_operations/".$user_id."_balans.txt";

$balans_data = file($balans_file);
$balans = $balans_data[0];



?>

                 <div class=" ">
                    <div class="col-lg-6 mx-auto">
                        <div class="card">
                            <div class="card-body">
                                <div class="card-title">
                                    <h6>Available: <?php echo $balans." EURO"; ?> </h6>
                     <a href="?addbalans" class="btn mb-1 btn-rounded btn-outline-primary stretched-link align-text-bottom p-1 small "> Deposit </a>
                  
                                </div>
                            </div>
                         </div>   
          <?php  $path    = '_masters';
$files = scandir($path);
$files = array_diff(scandir($path), array('.', '..'));

foreach ($files as $file) {
		$file_profile = "_users/".$file;
		$user = explode(".txt", $file);
		$user = $user[0];
		$profile_data = file($file_profile);
		$profile_info = explode("|", $profile_data[0]);

	//	echo " <tr onclick=\"window.location='?profile&id=$user'\"> <td>".$profile_info[1]."</td><td>".$profile_info[1]."</td><td>".$profile_info[1]."</td><td>". $profile_info[1]."</td><td></tr>";
		
		echo "<div class=\"card m-1 p-0\">
			<div class=\"card-body p-1 pb-0\">
  <div class=\"row\"> 
  <div class=\"col-4 text-center\"> 
  <img src=\"profile_upload/files/$profile_info[9]\" class=\"card-img-top rounded-circle\" alt=\"$profile_info[1]\" style=\"max-width: 90px;\">
  <p class=\"h6 mb-0\">$profile_info[1]</p> 
  <p class=\"small muted mt-0 mb-0\">$profile_info[2]</p>
  </div>";
  
  echo "<div class=\"col-4 text-center\">"; 
// ----- LIST OF ACTIVITIES ---------
if (empty($profile_info[6])) echo "No activities";  
                                    else { echo " "; $activity = explode(",", $profile_info[6]); $count=0; 
                                    		foreach($activity as $act) { 
                                    		if ((!empty($act)) && ($count < 4)) echo "<button type=\"button\" class=\"btn btn-sm mb-1 btn-rounded btn-outline-secondary \">".$act."</button> "; 		
                                    			$count++;
                                    			}  
                                    		} 
    $hidden_items = $count - 4;
  if ($hidden_items > 0)  echo    "<button type=\"button\" class=\"btn btn-sm mb-1 btn-rounded btn-outline-secondary \">+".$hidden_items." more..</button>";   
  echo " </div>
    <div class=\"col-4 text-center d-flex align-items-end\">
   <a href=\"?profile&id=$user\" class=\"btn mb-1 btn-rounded btn-outline-primary stretched-link align-text-bottom p-1 small \"> View profile </a>
    
  </div>
</div>
</div>
</div>";
		
		}                             
                    
                                                     
            ?>          
                                </div> <!-- END TABLE -->         
                              </div>
                           </div>
                        </div>
                    </div>
