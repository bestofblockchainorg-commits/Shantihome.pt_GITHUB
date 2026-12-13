<?php

$event_id = $_GET['id'];
// --- UPDATE EVENT IMAGE -------
if (!empty($_GET['profileimg'])) {
	$file_name = $_GET['profileimg'];
	$file_data_my = "_events/".$event_id.".txt";
	$file_data1 = file($file_data_my);
	$profile_data = explode("|", $file_data1[0]);
	$profile_data[13] = $file_name;
	 $profile_data_save = implode("|", $profile_data);
	$res =	file_put_contents($file_data_my, $profile_data_save, LOCK_EX);

}

// ------ SUBMIT THE EVENT ----------

if (!empty($_POST['status'])) {
echo "STATUS GO!!";
//  ----- GET EVENT DATA ------
	$file_data_my = "_events/".$event_id.".txt";	
	if (file_exists($file_data_my)) { 
	$file_datas = file($file_data_my);
	$events_data = explode("|", $file_datas[0]); 
//	print_r($events_data);
	if ($events_data[0] !== $user_id) $error = "no_access";
	if (empty($events_data[13])) $error = "no_img";
	if (empty($events_data[14])) $error = "no_lang";
	if (empty($events_data[15])) $error = "no_activity";

if (empty($error)) { $events_data[16] = $_POST['status'];
 	$profile_data_save = implode("|", $events_data);
	$res =	file_put_contents($file_data_my, $profile_data_save, LOCK_EX);
	echo "STATUS DONE!"; 
	}
	}
	echo "ERROR= $error";
}

// ----- SAVE POST DATAs -------
if (!empty($_POST)) {
//	$file_data_my = "_events/".$event_id.".txt";

//  ----- GET EVENT DATA ------
	$file_data_my = "_events/".$event_id.".txt";	
	if (file_exists($file_data_my)) { 
	$file_datas = file($file_data_my);
	$events_data = explode("|", $file_datas[0]); 
//	print_r($events_data);
	if ($events_data[0] !== $user_id) $events_access = "no_access";
//		echo $file_data_my1[0];
//		echo "NAME = $profile_data_my[1]";
	}
		

// ---- SAVE LOCATION -----
if (!empty($_POST['location'])) {
$events_data[17] = $_POST['location'];
		//$languages_form = '';
	//	$location_add = $_POST['location'];
	//	print_r($all_options);
	//	foreach ($all_options as $option) {
	//		$events_data[15] = $events_data[15].$option.",";
	//		}
	}
	if ((empty($_POST['location'])) && (empty($events_data[17]))) $events_data[17] = '';
if (!empty($_POST['removelocation'])) $events_data[17] = '';

// ---- SAVE LANGUAGES -----
if (!empty($_POST['languages'])) {
$events_data[15] = '';
		//$languages_form = '';
		$all_options = $_POST['languages'];
	//	print_r($all_options);
		foreach ($all_options as $option) {
			$events_data[15] = $events_data[15].$option.",";
			}
	}
	if ((empty($_POST['languages'])) && (empty($events_data[15]))) $events_data[15] = '';
	
// ---- SAVE ACTIVITIES -----
if (!empty($_POST['activities'])) {
		//$languages_form = '';
		$events_data[14] = '';
		$all_options = $_POST['activities'];
//		print_r($all_options);
		foreach ($all_options as $option) {
			$events_data[14] = $events_data[14].$option.",";
			}
	}
	if ((empty($_POST['activities'])) && (empty($events_data[14]))) $events_data[14] = '';
			


	
		 $event_data_save = implode("|", $events_data);
	$res =	file_put_contents($file_data_my, $event_data_save, LOCK_EX);
//	echo $res;	
 }



if ((!empty($file_data_my)) && (file_exists($file_data_my))) { 
	$file_data_my1 = file($file_data_my);
	$profile_data_my = explode("|", $file_data_my1[0]); 
//		echo $file_data_my1[0];
//		echo "NAME = $profile_data_my[1]";
	}
	

//  ----- GET EVENT DATA ------
if ((!empty($_GET['id'])) && (!empty($user_id))) {	
	$file_data_my = "_events/".$event_id.".txt";	
	echo $file_data_my;
	if (file_exists($file_data_my)) { 
	$file_data_my1 = file($file_data_my);
	$events_data = explode("|", $file_data_my1[0]); 
	print_r($events_data);
	if ($events_data[0] !== $user_id) $events_access = "no_access";
//		echo $file_data_my1[0];
//		echo "NAME = $profile_data_my[1]";
	}
//	if (!file_exists($file_data_my)) $profile_data_my[0] = time(); 
		$description_data_my = "_events/description/".$event_id.".txt";
	echo $description_data_my."-file <hr>";
	if (file_exists($description_data_my)) { 
	$file_descr_my1 = file_get_contents($description_data_my);
	// $description_data = explode("|", $file_descr_my1[0]);
	$replace = "</p><p class='mt-0 mb-0'>";
	$description = str_replace("*",$replace,$file_descr_my1);

$description_1 = substr($description, 0, 100); 
$description_2 = substr($description, 100); 

	}
// echo $description_1 ."-description1".$description_2 ."-description2";
}
?>

                <div class="col-lg-6 mx-auto">
                        <div class="card">
                            <div class="card-body">
           <?php 
     		if ((!empty($events_access)) || (empty($events_data[1]))) { echo "YOU DO NOT HAVE ACCESS TO THIS EVENT! $events_data $events_data[1]";  }
     		else {
     ?>    		           
                     
                     
                     
        
                           
                                <div class="text-center">
          						    <h5 class="text-center"> EDIT EVENT </h5>       
          						    
  
  
          						       						    
										  <h6>  <?php if (!empty($events_data[1])) echo $events_data[1]; ?> </h6>
                                   				    <p class="">    
  <!--  IMage -->
                      <div class="text-center">
                <?php if (!empty($events_data[13])) {  
                			$avatar = "_events/images/".$events_data[13]; 
                    		echo "<img class=\"mr-3 rounded\" src=\"$avatar\" width=\"200\"  alt=\"$events_data[1]\"> ";
                    		echo   " <div class=\"mt-0 mb-3\" >
								<a href=\"?eventimage&event=$event_id\"> Edit event cover.</a>
   								 </div>";
                    
                    	}
                    else { $avatar = "https://img.freepik.com/free-vector/silhouette-shadow-forest-scene_1308-95943.jpg";  
                    		echo "<div class=\"\"><img class=\"mr-3 \" src=\"$avatar\" width=\"200\"  alt=\"$events_data[1]\"> </div>";
                    		echo   " <div class=\"mt-0 mb-3\" >
								<a href=\"?eventimage&event=$event_id\" class=\"text-danger\"> Add Event Cover.</a>
   								 </div>";
                    }      
                          ?>   
        
    </div>
  <!-- end image -->
  
                                   <?php 
                                   
                                  if ($events_data[2] == "day") { echo "🕚 ".$events_data[3]."  ".$events_data[4];  }
                                  if ($events_data[2] == "period") { echo "🕚 ".$events_data[3]."  ".$events_data[4]."  -  ".$events_data[5]."  ".$events_data[6];  }
                                  if ($events_data[2] == "schedule") { 
                                  	 $weekdays = explode(",", $events_data[7]);
                                  	 $weektime = explode(",", $events_data[8]);
                                  	 $i=0;
                                  	 foreach ( $weekdays as $weekday) {
                                  	 	echo "<p>🕚 ".$weekday."  ".$weektime[$i]."</p>";
                                  	 	$i++;  
                                  }
                             	}			    
                                   				    
                                   				    ?> </p>
<p>🎟️ <?php echo $events_data[8]."   👥- ".$events_data[9]; ?> </p>
                                 <!--           <input type="text" name="title" class="form-control mt-0 text-center" placeholder="<?php if (!empty($events_data[1])) echo $events_data[1]; ?>"  value="<?php if (!empty($events_data[1])) echo $events_data[1]; ?>">
                                 -->
                                        </div>   
          						    
                                        <div class="form-group">
                                           <label class="mb-0 h5 text-center"> Description </label>
                              <div id = "introdescription">     <?php echo $description_1; ?>      
  <?php if (strlen($description) > 100)  echo  "<button class=\"btn btn-sm btn-outline-secondary\" onclick=\"showme()\">Show more...</button>"; ?>
 </div>
                            

<div id="showdescription" style="display:none;">
                                       <?php echo "<p class=\"mb-0\">".$description."</p>"; ?>      
        <button class="btn btn-sm btn-outline-secondary" onclick="showme()">Show less</button>

</div>
                                       <!--     <textarea name="description" class="form-control h-150px muted mt-0" rows="6" placeholder="" disabled><?php if (!empty($description)) echo $description; ?></textarea>
                                     -->
                                        </div>  
                                        <hr>
     
     
     <!-- LOCATION modal -->
 
 <div class="card border-info">
                <div class="card-header bg-light">
                    Location of the event
                </div>
                <div class="card-body">
                    
               <?php 
               if (!empty($events_data[17])) {  echo "<h5>$events_data[17] </h5> "; 
                echo " <form action=\"\" method=\"POST\"> 
                		<input type=\"submit\"  class=\"btn btn-sm  btn-outline-secondary\" name=\"removelocation\" value=\"Change location\">
                		</form>
				</div> </div>	";
              
              }
              // { 
              // $file_profile2 = "_locations/".$events_data[17];
              // $loc_file = file($file_profile2);
              // $loc_info = explode("|", $loc_file);
              // echo "<h5>$loc_info[0] </h5>";
              // }
             			             
             //}
             
             
           if (empty($events_data[17])) {  
               ?>
               
             <form action="" method="POST">  
                <div class="input-group">
				<select name="location" class="form-control text-center" id="editable-select" placeholder="🔍 <?php echo 'Search location'; ?>">

			<?php
		 $path    = '_locations';
$files = scandir($path);
$files = array_diff(scandir($path), array('.', '..'));

foreach ($files as $file) {
		$file_profile = "_locations/".$file;
	if (!is_dir($file_profile)) {
		$geo = explode(".txt", $file);
		$id_location = $geo[0];
	echo $file_profile;
		$profile_data = file($file_profile);
		$location_info = explode("|", $profile_data[0]);

	//	echo " <tr onclick=\"window.location='?profile&id=$user'\"> <td>".$profile_info[1]."</td><td>".$profile_info[1]."</td><td>".$profile_info[1]."</td><td>". $profile_info[1]."</td><td></tr>";
		
			$country_link = "https://shantihome.pt/yoga_app/api_get_country.php?country=".$location_info[1];
          	 		$country_link1 = "https://shantihome.pt/yoga_app/api_get_flag.php?country=".$location_info[1];
          	 		$country = file_get_contents($country_link);
          	 		$flag_icon = file_get_contents($country_link1);
		echo "<option value=\"$id_location\">$location_info[0]  ($flag_icon $country, $location_info[2])  </option>";
			}
			}
			// $select1 = FF_You_Give_Select();   echo $select1; 
			 ?>
                             </select>
                            </div>   
             <div>  
              <input type="submit"  class="btn btn-sm btn-outline-secondary float-right mt-2" name="" value="Save location">
			</div>


 </div>
            </div>
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
 <script src="//code.jquery.com/jquery-1.12.4.min.js"></script>    
                <script src="//rawgithub.com/indrimuska/jquery-editable-select/master/dist/jquery-editable-select.min.js"></script> 
 <link href="//rawgithub.com/indrimuska/jquery-editable-select/master/dist/jquery-editable-select.min.css" rel="stylesheet">

 <script>
  $('#editable-select').editableSelect();
  </script>    
<script>
  $('#editable-select1').editableSelect();
  </script> 
 <?php } ?>  
<!--  END LOCATIONS MODAL -->  
     
  
     
     
     
                                        
 <!-- ACTIVITIES modal -->
   <div class="card border-info">
                <div class="card-header bg-light">
                    Choose category of the event
                </div>
                <div class="card-body">
                                    <p class=""> <?php if (empty($events_data[14])) { 
                                    		echo "No activity selected"; 
                                    		$act_button = "Choose your activities"; }
                                    else { echo " "; $activity = explode(",", $events_data[14]); 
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
  <form action="" method="POST">                                              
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

 
 <!-- Languages modal -->
 
 <div class="card border-info">
                <div class="card-header bg-light">
                    Languages of the event
                </div>
                <div class="card-body">
                    
               
                                    <p class="mt-3"> <?php if (empty($events_data[15])) { echo "No languages selected"; $lang_button = "Edit languages"; }
                                    else { echo " "; $languages = explode(",", $events_data[15]); 
                                    		foreach($languages as $lang) { if (!empty($lang)) echo "<button type=\"button\" class=\"btn mb-1 btn-rounded btn-light\">".$lang."</button>"; $lang_button = "Edit languages"; } } ?>
                                     </p>
                                                                	<div class="float-right mt-0"> 
							    <button type="button" class="btn btn-outline-secondary btn-sm text-right p-1" data-toggle="modal" data-target="#basicModal"><?php echo $lang_button; ?></button>
                                   </div>
                                    <!-- Modal -->
                                    <div class="modal fade" id="basicModal">
                                        <div class="modal-dialog" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <p class="modal-title">Choose languages</p>
                                                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body">
  <form action="" method="POST">                                              
                                                <?php // ----- LIST OF LANGUAGES ---------
$file_languages = "list_languages.txt";
$file_data = file($file_languages); 
$i=0;
foreach ($file_data as $line) {
$all_file_languages = explode("|", $line);
	$active_lang ='';
//	echo "<hr>$profile_data_my[5] = $all_file_languages[0] <hr>";
	if ((!empty($events_data[15])) && (stripos($events_data[15], $all_file_languages[0]) !== false)) $active_lang ='checked';
	echo "<div class=\"form-check h5\"><input class=\"form-check-input\" name=\"languages[]\" type=\"checkbox\" value=\"".$all_file_languages[0]."\" $active_lang>".$all_file_languages[0]."</div>";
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
 
<!--  END LANGUAGES MODAL -->  
                                      
 <!-- STATUS MODAL -->
 
 <div class="card border-info">
                <div class="card-header bg-light">
                    STATUS of the EVENT
                </div>
                <div class="card-body">
                <div class="form-group">
    <form action="#" method="POST">  
                  
   <div class=""> <input  type="radio" name="status" value="draft" <?php if ((empty($events_data[16])) || ($events_data[16] == "draft")) echo "checked";  ?> > - Draft (event is not complete) </div>
   <div class=""> <input type="radio" name="status" value="active" <?php if ((!empty($events_data[16])) && ($events_data[16] == "active")) echo "checked";  ?>> - Active (event is visible for all) </div>
   <div class="">  <input type="radio" name="status" value="disabled" <?php if ((!empty($events_data[16])) && ($events_data[16] == "disabled")) echo "checked";  ?>> - Disabled (invisible for all)</div>
    
    <input type="submit" class="btn btn-sm btn-outline-secondary float-right" value="Save status">
    
    </div>



 </div>
            </div>
 
<!--  END STATUS MODAL -->                                          
                                        <hr>
                                    <div class="form-group">
                                    <a href="?addevent&id=<?php echo $event_id; ?>" class="btn btn-secondary"> BACK </a>
     <?php if ((!empty($events_data[16])) &&  ($events_data[16] == "active")) echo "<a href=\"?\"  class=\"btn btn-primary float-right\"> See the event </a>";  ?>                       
                                    </div> 
                             </div>
                                                                                            
                        </div>  
                    </div>
                </div>
    </div>
    <script>
function showme() {
  var x = document.getElementById("showdescription");
  if (x.style.display === "none") {
    x.style.display = "block";
    document.getElementById('introdescription').style.display = "none";

  } else {
    x.style.display = "none";
    document.getElementById('introdescription').style.display = "block";
  }
}
</script>
    <?php  }
   // }          
                