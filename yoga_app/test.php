<?php
// ERROR DISPLAY
error_reporting(E_ALL);
ini_set('display_errors', 1);



// ------ SAVE Description  -----------	
		if (!empty($_POST['description'])) {
		$bio = NoDash($_POST['description']);
		 $description = str_replace("\n","*",$bio);

		$file_description = "_locations/description/".$id.".txt";
//		if (!file_exists($file_description)) 
		$res1 =	file_put_contents($file_description, $description, LOCK_EX);
	//	print_r($description);
	echo "$res1 - result2 <hr>";
	}
// ---- SAVE ACTIVITIES -----
		echo "<hr> ACTIVITIES YES!"; var_dump($_POST['activities']); echo " <hr>";

if (!empty($_POST['activities'])) {
		//$languages_form = '';
		$events_data[5] = '';
		$all_options = $_POST['activities'];
//		print_r($all_options);
		foreach ($all_options as $option) {
			$events_data[5] = $events_data[5].$option.",";
			}
	$geo_old_data[5] = $events_data[5];
//	echo "OLD DATA = "
	$new_data_save = implode("|", $geo_old_data);
	 $res = file_put_contents($new_data_save, $file_data_geo, LOCK_EX);		
	}




// ------ SHOW INITIAL FORM ----------
?>



                    <div class="col-lg-6 mx-auto">
                        <div class="card">
                            <div class="card-body">
                                <div class="text-center">
          						    <h4> ADD NEW LOCATION </h4>
          						    <hr>
          						   
                 <!-- ACTIVITIES modal -->
   <div class="card border-info">
                <div class="card-header bg-light">
                    Choose category of the event
                </div>
                <div class="card-body">
                                    <p class=""> <?php if (empty($geo_data[5])) { 
                                    		echo "No activity selected"; 
                                    		$act_button = "Choose your activities"; }
                                    else { echo " "; $activity = explode(",", $geo_data[5]); 
                                    		foreach($activity as $act) { 
                                    		if (!empty($act)) echo "<button type=\"button\" class=\"btn mb-1 btn-rounded btn-light\">".$act."</button> "; 		
                                    			}
                                    			$act_button = "Edit category";  
                                    		} ?>
                                                 	</p>
                                	<div class="float-right mt-0"> 
                                		<button type="button" class="btn btn-outline-secondary btn-sm text-right p-1" data-toggle="modal" data-target="#basicModal1"><?php echo $act_button; ?></button> 
                                		</div>
								
                                    <!-- Modal -->
                                    <div class="modal fade" id="basicModal1">
                                        <div class="modal-dialog" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <p class="modal-title">Choose category</p>
                                                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body">
  <form action="#" method="POST">                                              
                                                <?php // ----- LIST OF ACTIVITIES ---------
$file_languages = "list_activities.txt";
$file_data = file($file_languages); 
$i=0;
foreach ($file_data as $line) {
$all_file_languages = explode("|", $line);
	$active_lang ='';
//	echo "<hr>$profile_data_my[5] = $all_file_languages[0] <hr>";
	if ((!empty($events_data[14])) && (stripos($events_data[14], $all_file_languages[0]) !== false)) $active_lang ='checked';
	echo "<div class=\"form-check h5\"><input class=\"form-check-input\" name=\"activities[]\" type=\"checkbox\" value=\"".$all_file_languages[0]."\" $active_lang>".$all_file_languages[0]."</div>";
$i++;
}
?>                                              
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                                    <input type="submit"  class="btn btn-primary" name="" value="Save changes">
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
							</div>
							
            </div>
<!--  END ACTIVITIES MODAL -->
                
                
                
                             </div>
                                                                                            
                        </div>  
                    </div>
                </div>
    </div>
   
   
    
    <?php 
                  