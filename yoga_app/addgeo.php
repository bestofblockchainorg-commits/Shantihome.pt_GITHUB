<?php
// ERROR DISPLAY
error_reporting(E_ALL);
ini_set('display_errors', 1);



// ---- GET old datatas from file -------
if ((!empty($_GET['id'])) && (!empty($user_id))) {
	$id = $_GET['id'];
		$file_data_geo = "_locations/".$id.".txt";
	// echo $file_data_my;
	if (file_exists($file_data_geo)) { 
	$file_data_event1 = file($file_data_geo);
	$geo_old_data = explode("|", $file_data_event1[0]); 
// if (!empty($events_old_data[8])) $geo_data[8] = $events_old_data[8];
}
}

// --- UPDATE EVENT IMAGE -------
if (!empty($_GET['profileimg'])) {
if (!empty($_GET['id']))	$id = $_GET['id'];
 if ($geo_old_data[4] == $user_id) {
	$file_name = $_GET['profileimg'];
	$file_data_my = "_locations/".$id.".txt";
	$file_data1 = file($file_data_my);
	$profile_data = explode("|", $file_data1[0]);
	$profile_data[6] = $file_name;
	 $profile_data_save = implode("|", $profile_data);
	$res =	file_put_contents($file_data_my, $profile_data_save, LOCK_EX);
 echo "<script> window.location.replace('?newgeo&id=$id')</script> ";
}
}

// ---- SAVE ACTIVITIES -----
	//	echo "<hr> ACTIVITIES YES!"; var_dump($_POST['activities']); echo " <hr>";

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
	 $res = file_put_contents($file_data_geo, $new_data_save, LOCK_EX);		
	}

///// ---------
// ------ SAVE Description  -----------	
		if (!empty($_POST['description'])) {
		$bio = NoDash($_POST['description']);
		 $description = str_replace("\n","*",$bio);

		$file_description = "_locations/description/".$id.".txt";
//		if (!file_exists($file_description)) 
		$res1 =	file_put_contents($file_description, $description, LOCK_EX);
	//	print_r($description);
//	echo "$res1 - result2 <hr>";
	}


// ----- SAVE ALL DATAs -------
if ((!empty($_POST)) && (empty($_POST['activities'])) && (empty($_POST['description']))) {
//$geo_data[5] = $user_id;
$file_data_geo = "_locations/".$id.".txt";	
if (!empty($_POST['title'])) $geo_data[0] = $_POST['title'];
	else { $geo_data[0] = ''; }
if (!empty($_POST['country'])) $geo_data[1] = $_POST['country'];
	else { $geo_data[1] = ''; }
if (!empty($_POST['city'])) $geo_data[2] = $_POST['city'];
	else { $geo_data[2] = ''; }
if (!empty($_POST['position'])) $geo_data[3] = $_POST['position'];
	else { $geo_data[3] = ''; }
if (empty($id)) { $id = time();  $file_data_geo = "_locations/".$id.".txt"; }
$geo_data[4] = $user_id;

$geo_data[5] = "||||";
// ------ SAVE GEO  -----------	
		$all_geo = implode("|", $geo_data);
//		$file_geo = "_locations/".$id.".txt";
//		echo "<hr> NEW DATA: $all_event   New file: $file_event<hr>";
//		if (!file_exists($file_event))
		 $res = file_put_contents($file_data_geo, $all_geo, LOCK_EX);
		print_r($all_geo);
//			echo "$res - result1 <hr>";



// if (empty($id)) 
 echo "<script> window.location.replace('?newgeo&id=$id')</script> ";
// echo "<a href='https://shantihome.pt/yoga_app/?editevent&id=$event_id'> go </a> <hr>";
		}

//  ----- GET GEO DATA ID------
if ((!empty($_GET['id'])) && (!empty($user_id))) {
	$id = $_GET['id'];
// ---- include country file ----	
	require("FLAGS_CODES_PHP.php");
	$file_data_my = "_locations/".$id.".txt";	
//	echo $file_data_my;
	if (file_exists($file_data_my)) {
	echo"got file!"; 
	$file_data_my1 = file($file_data_my);
	$geo_data = explode("|", $file_data_my1[0]); 
//	var_dump($geo_data);
	if ($geo_data[4] !== $user_id) $error = "no_access";	
	}
		
	if (!file_exists($file_data_my))	$error = "no_file";
		
	$description_data_my = "_locations/description/".$id.".txt";
//	echo $description_data_my."-file <hr>";
	if (file_exists($description_data_my)) { 
	$file_descr_my1 = file_get_contents($description_data_my);
	// $description_data = explode("|", $file_descr_my1[0]);
	$description = str_replace("*","\n",$file_descr_my1);
// echo $description."-description";

	}
}

// ------ SHOW INITIAL FORM ----------
?>



                    <div class="col-lg-6 mx-auto">
                        <div class="card">
                            <div class="card-body">
                                <div class="text-center">
        <?php  		if ((!empty($error)) && ($error == "no_access"))	echo "<h4> VIEW LOCATION </h4>";	
        if (empty($id))  echo "<h4> ADD NEW LOCATION </h4> "; 
        if ((!empty($id)) && (!empty($error)) && ($error !== "no_access"))  echo "<h4> EDIT LOCATION </h4> "; 

        ?>
          						    <hr>
          						 
          						 
          						 
          						          
          						 
          						 
          						 
           <?php 
             if (!empty($id))	{ 
          	 if (!empty($geo_data[1])) { 
          	 echo "<h5>  $geo_data[0]    </h5>";
//          	 var_dump($geo_data);
          	 	//	$ccode = $geo_data[1]; 
          	 		$country_link = "https://shantihome.pt/yoga_app/api_get_country.php?country=".$geo_data[1];
          	 		$country_link1 = "https://shantihome.pt/yoga_app/api_get_flag.php?country=".$geo_data[1];
          	 		$country = file_get_contents($country_link);
          	 		$flag_icon = file_get_contents($country_link1);
          	 echo "<div class=\"text-center\"> <h6>$flag_icon $country, $geo_data[2] </h6>";
          	 }
          	 }
          						    
          						    
          						    
          					if (!empty($id)) {
          				?>	
          					<!--  IMage -->
                      <div class="text-center">
                <?php if (!empty($geo_data[6])) {  
                			$avatar = "_locations/images/".$geo_data[6]; 
                    		echo "<img class=\"mr-3 rounded\" src=\"$avatar\" width=\"200\"  alt=\"$geo_data[1]\"> ";
                    	if (empty($error))	echo   " <div class=\"mt-0 mb-3\" >
								<a href=\"?geoimage&event=$id\"> Edit location picture.</a>
   								 </div>";
                    
                    	}
                    else { $avatar = "https://img.freepik.com/free-vector/silhouette-shadow-forest-scene_1308-95943.jpg";  
                    		echo "<div class=\"\"><img class=\"mr-3 \" src=\"$avatar\" width=\"200\" style=\"opacity: 0.25;\"  alt=\"$geo_data[1]\"> </div>";
                if (empty($error))	echo   " <div class=\"mt-0 mb-3\" >
								<a href=\"?geoimage&event=$id\" class=\"text-danger\"> Add Location Cover.</a>
   								 </div>";
                    }      
                          ?>   
        
    </div>
  <!-- end image -->
  <!-- GEO DESCRIPTION -->
                                          <div class="card border-info mt-2">
                <div class="card-header bg-light"> Location description                </div>
                <div class="card-body">
        
    <?php    if ((!empty($error)) && ($error == "no_access")) { 	$description1 = str_replace("*","</p><p class=\"mb-0 mt-0\">",$file_descr_my1);
//  echo "<textarea class=\"form h-150px muted mt-0 border-0 text-center\" rows=\"6\" readonly> $description</textarea>";
   echo "<p class=\"mb-0 mt-0\"> $description1   </p>"; 
  }
    //  echo "<textarea class=\"form-control h-150px muted mt-0 border-0 text-center\" rows=\"6\"> $description</textarea>";
    		else { ?>		
    
        <form action="" method="POST">
                            <div class="form-group">    
                                            <textarea name="description" class="form-control h-150px muted mt-0 border-0 text-center" rows="6" placeholder="Describe the event"><?php if (!empty($description)) echo $description; ?></textarea>
                                        </div> 
                             <input type="submit"  class="btn btn-outline-secondary btn-sm float-right" name="" value="Save changes">
               		 </form> 
                	
    <?php }   ?>
    				</div>
                </div> 
                
                
                 <!-- ACTIVITIES modal -->
   <div class="card border-info">
                <div class="card-header bg-light">
                    Available activities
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
       <?php        if ((!empty($error)) && ($error == "no_access"))   { ?> 
       
       
       <?php }
       else { ?>
                    		<button type="button" class="btn btn-outline-secondary btn-sm text-right p-1" data-toggle="modal" data-target="#basicModal1"><?php echo $act_button; ?></button> 
                                		</div>
								
                                    <!-- Modal -->
                                    <div class="modal fade" id="basicModal1">
                                        <div class="modal-dialog" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <p class="modal-title">Choose activities</p>
                                                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body">
  <form action="" method="POST">                                              
                                                <?php // ----- LIST OF ACTIVITIES ---------
$file_activities = "list_activities.txt";
$file_data = file($file_activities); 
$i=0;
foreach ($file_data as $line) {
$all_file_activities = explode("|", $line);
	$active_act ='';
//	echo "<hr>$profile_data_my[5] = $all_file_languages[0] <hr>";
	if ((!empty($geo_data[5])) && (stripos($geo_data[5], $all_file_activities[0]) !== false)) $active_act ='checked';
	echo "<div class=\"form-check h5\"><input class=\"form-check-input\" name=\"activities[]\" type=\"checkbox\" value=\"".$all_file_activities[0]."\" $active_act>".$all_file_activities[0]."</div>";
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
                                   
							
							
           
<?php 
}
?>
 </div>
</div>
 </div>
<!--  END ACTIVITIES MODAL -->
<?php
          			 if (!empty($geo_data[3])) {                 
                               
                                echo $geo_data[3];
                                 }   ?>   			 
                 


           <?php        if ((empty($error)) || ($error !== "no_access"))   { ?> 
          			<form action="" method="POST">			 
                  <div class="form-group">
                             <a href="?listgeo" class="btn btn-primary">SAVE </a>
                        <!--        <input type="submit"  class="btn btn-primary" name="save" value="SAVE"> -->
                                               </form>
                                    </div> 
                         						
        <?php	
        } // show\hide button 
        ?>   
    <?php
          	 }
          	 				    
        if (empty($id)) {  ?>
          						    
          	<form action="" method="POST">
          	<div class="form-group">
 										<label class="mb-0"> Location Name  </label>
                 <input type="text" name="title" class="form-control mt-0 text-center" placeholder="<?php if (!empty($geo_data[1])) echo $geo_data[1]; ?>"  value="<?php if (!empty($geo_data[1])) echo $geo_data[1]; ?>">
	        </div>
										   
   							<div class="form-group">
 										<label class="mb-0"> Choose country  </label>
                                             <select name="country" onchange="showDiv2(this)" class="form-control form-control-sm text-center h4 mt-0" placeholder="Choose event type">
                    <?php                       
                             require('FLAGS_CODES_PHP.php');
                             $i=0;  
                                foreach ($countryList as $country_code => $country_name){
                                //    $flag = $flags[$i];
                                 //   $country_name = $countrylist[$country_code];
                                    
                                      echo " <option value=\"$country_code\" class=\"text-center h5\">$country_name </option>";     
                        
                        }
                           ?>  
                        
                                         </select>
                                        </div>                                         
                                           
          						    
                                        <div class="form-group">
                                           <label class="mb-0"> City </label>
                                            <input type="text" name="city" class="form-control"  placeholder="">
                                        </div>  
                
                 <div class="form-group">
                                           <label class="mb-0"> Geo Location </label>
                                            <input type="text" name="position" class="form-control"  placeholder="<?php if (!empty($geo_data[3])) echo $geo_data[3]; ?>">
                                        <p>* - Copy Paste link to location from Google Maps or coordinates.</p>
                                        </div>  
                  <?php                      
                 if (!empty($geo_data[3])) {                 
                                 ?>
             <iframe src="<?php echo $geo_data[3]; ?>" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>      
                  <?php }   ?>              
                                 
                                 
                                 
                                        
                                                                       
                                    <div class="form-group">
                                <input type="submit"  class="btn btn-primary" name="main" value="NEXT STEP">
                                               </form>
                                    </div> 
                                 
                <?php
                }
               ?>
       
                
                             </div>
                                                                                            
                        </div>  
                    </div>
                </div>
    </div>
   
   
    
    <?php 
                  