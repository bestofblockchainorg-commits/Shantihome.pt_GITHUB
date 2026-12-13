<?php


?>

                 <div class=" ">
                    <div class="col-lg-6 mx-auto">
                        <div class="card">
                            <div class="card-body">
                                <div class="card-title">
                                    <h4>Area: MADEIRA.</h4>
                                    <p class="float-right"><a href="?newgeo" class="btn btn-sm btn-outline-secondary">Add location</a></p>
                                </div>
                            </div>
                         </div>   
          <?php  $path    = '_locations';
$files = scandir($path);
$files = array_diff(scandir($path), array('.', '..'));

foreach ($files as $file) {
		$file_profile = "_locations/".$file;
	if (!is_dir($file_profile)) {
		$geo = explode(".txt", $file);
		$id = $geo[0];
	echo $file_profile;
		$profile_data = file($file_profile);
		$profile_info = explode("|", $profile_data[0]);

	//	echo " <tr onclick=\"window.location='?profile&id=$user'\"> <td>".$profile_info[1]."</td><td>".$profile_info[1]."</td><td>".$profile_info[1]."</td><td>". $profile_info[1]."</td><td></tr>";
		
			$country_link = "https://shantihome.pt/yoga_app/api_get_country.php?country=".$profile_info[1];
          	 		$country_link1 = "https://shantihome.pt/yoga_app/api_get_flag.php?country=".$profile_info[1];
          	 		$country = file_get_contents($country_link);
          	 		$flag_icon = file_get_contents($country_link1);
		
		
		echo "<div class=\"card m-1 p-0\">
			<div class=\"card-body p-1 pb-0\">
  <div class=\"row\"> 
  <div class=\"col-4 text-center align-text-middle\"> 
  <img src=\"_locations/images/$profile_info[6]\" class=\"card-img-top rounded mt-3\" alt=\"$profile_info[0]\" style=\"max-width: 90px;\">
  
  </div>";
  
  echo "<div class=\"col-4 text-center mt-2\">
  <h5> $profile_info[0] </h5>
  <p class=\"h6 mb-0\">   $flag_icon $country,  </p> 
  <p class=\"small muted mt-0 mb-0\">$profile_info[2]</p>"; 
// ----- LIST OF ACTIVITIES ---------
if (empty($profile_info[6])) echo "No activities";  
                                    else { echo " "; $activity = explode(",", $profile_info[5]); $count=0; 
                                    		foreach($activity as $act) { 
                                    		if ((!empty($act)) && ($count < 4)) echo "<button type=\"button\" class=\"btn btn-sm mb-1 btn-rounded btn-outline-secondary \">".$act."</button> "; 		
                                    			$count++;
                                    			}  
                                    		} 
    $hidden_items = $count - 4;
  if ($hidden_items > 0)  echo    "<button type=\"button\" class=\"btn btn-sm mb-1 btn-rounded btn-outline-secondary \">+".$hidden_items." more..</button>";   
  echo " </div>
    <div class=\"col-4 text-center d-flex align-items-end\">
   <a href=\"?newgeo&id=$id\" class=\"btn mb-1 btn-rounded btn-outline-primary stretched-link align-text-bottom p-1 small \"> Show details... </a>
    
  </div>
</div>
</div>
</div>";
		}
		}                             
                    
                                                     
            ?>          
                                </div> <!-- END TABLE -->         
                              </div>
                           </div>
                        </div>
                    </div>
