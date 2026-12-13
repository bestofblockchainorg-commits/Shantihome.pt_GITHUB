<?php


// ----- SAVE ALL DATAs -------
if (!empty($_POST)) {
$event_data[0] = $user_id;

// ---- Transfer old datatas from file -------
if ((!empty($_GET['id'])) && (!empty($user_id))) {
	$event_id = $_GET['id'];
	$file_data_event = "_events/".$event_id.".txt";	
	// echo $file_data_my;
	if (file_exists($file_data_event)) { 
	$file_data_event1 = file($file_data_event);
	$events_old_data = explode("|", $file_data_event1[0]); 
// if (!empty($events_old_data[8])) $event_data[8] = $events_old_data[8];
}
}
///// ---------


if (!empty($_POST['title'])) $event_data[1] = $_POST['title'];
	else { $event_data[1] = ''; }
if (!empty($_POST['description'])) {
		$bio = NoDash($_POST['description']);
		 $description = str_replace("\n","*",$bio);
}
	else { $description = ''; }
 if (!empty($_POST['typeprice'])) $event_data[2] = $_POST['typeprice'];
	else { $event_data[2] = ''; }
if (!empty($_POST['type'])) $event_data[3] = $_POST['type'];
	else { $event_data[3] = ''; }
if (!empty($_POST['startday'])) $event_data[4] = $_POST['startday'];
	else { $event_data[4] = ''; }
if (!empty($_POST['starttime'])) $event_data[5] = $_POST['starttime'];
	else { $event_data[5] = ''; }
if (!empty($_POST['endday'])) $event_data[6] = $_POST['endday'];
	else { $event_data[6] = ''; }
if (!empty($_POST['endtime'])) $event_data[7] = $_POST['endtime'];
	else { $event_data[7] = ''; }
// ------- process week days time-------
if (!empty($_POST['weekdays'])) { $weekdays_all = $_POST['weekdays'];
//print_r ($weekdays_all);
foreach ($weekdays_all as $day){ 
   if (empty($weekdays)) $weekdays = $day;
   else { $weekdays = $weekdays.",".$day; }
   $id = $day."stime";
    if (empty($weekdaystime)) $weekdaystime = $_POST[$id];
   else { $weekdaystime = $weekdaystime.",".$_POST[$id]; } 
 $event_data[8] = $weekdays;   $event_data[9] = $weekdaystime;
}
}
else { $event_data[8] = "";   $event_data[9] = "";  $event_data[10] = ""; }

// --- FREE EVENT ------
if ((!empty($_POST['typeprice'])) && ($_POST['typeprice'] == "free")) {
$event_data[9] = '';
$event_data[10] = '';
$event_data[11] = '';
}

// ----- ONE PRICE FOR ALL ---------
if ((!empty($_POST['typeprice'])) && ($_POST['typeprice'] == "one")) {
if (!empty($_POST['price'])) $event_data[9] = $_POST['price'];
	else { $event_data[9] = ''; }
if (!empty($_POST['participants'])) $event_data[10] = $_POST['participants'];
	else { $event_data[10] = ''; }
$event_data[11] = '';
}

// ------ CATEGORIES PRICE --------
if ((!empty($_POST['typeprice'])) && ($_POST['typeprice'] == "different")) {
// ---- category 1
if (!empty($_POST['price1'])) $event_data[9] = $_POST['price1'];
	else { $event_data[9] = ''; }
if (!empty($_POST['participants1'])) $event_data[10] = $_POST['participants1'];
	else { $event_data[10] = ''; }
if (!empty($_POST['category1'])) $event_data[11] = $_POST['category1'];
	else { $event_data[11] = ''; }
// ---- category 2
if (!empty($_POST['price2'])) $event_data[9] = $event_data[9].",".$_POST['price2'];
	else { $event_data[9] = ''; }
if (!empty($_POST['participants2'])) $event_data[10] =  $event_data[10].",".$_POST['participants2'];
	else { $event_data[10] = ''; }
if (!empty($_POST['category2'])) $event_data[11] =  $event_data[11].",".$_POST['category2'];
	else { $event_data[11] = ''; }	
// ---- category 3
if (!empty($_POST['price3'])) $event_data[9] = $event_data[9].",".$_POST['price3'];
	else { $event_data[9] = ''; }
if (!empty($_POST['participants3'])) $event_data[10] = $event_data[10].",".$_POST['participants3'];
	else { $event_data[10] = ''; }
if (!empty($_POST['category3'])) $event_data[11] = $event_data[11].",".$_POST['category3'];
	else { $event_data[11] = ''; }
 }

// if (!empty($event_data[12])) $event_data[12]  = "0";
// --- GET PRICE TYPE ---
if (!empty($events_old_data[12])) $event_data[12] = $events_old_data[12];
else { $event_data[12] = ''; }
if (!empty($events_old_data[13])) $event_data[13] = $events_old_data[13];
else { $event_data[13] = ''; }
if (!empty($events_old_data[14])) $event_data[14] = $events_old_data[14];
else { $event_data[14] = ''; }
if (!empty($events_old_data[15])) $event_data[15] = $events_old_data[15];
else { $event_data[15] = ''; }
if (!empty($events_old_data[15])) $event_data[16] = $events_old_data[16];
else { $event_data[16] = ''; }

if (empty($event_id)) $event_id = time();
// ------ SAVE EVENT  -----------	
		$all_event = implode("|", $event_data);
		$file_event = "_events/".$event_id.".txt";
		echo "<hr> NEW DATA: $all_event   New file: $file_event<hr>";
//		if (!file_exists($file_event))
		 $res = file_put_contents($file_event, $all_event, LOCK_EX);
		print_r($all_event);
			echo "$res - result1 <hr>";


// ------ SAVE Description  -----------	
		$file_description = "_events/description/".$event_id.".txt";
//		if (!file_exists($file_description)) 
		$res1 =	file_put_contents($file_description, $description, LOCK_EX);
		print_r($description);
	echo "$res1 - result2 <hr>";
	
	//	echo "<script> window.location.replace('?editevent&id=$event_id')</script> ";
echo "<a href='https://shantihome.pt/yoga_app/?editevent&id=$event_id'> go </a> <hr>";

		}



	
	

//  ----- GET EVENT DATA ID------
if ((!empty($_GET['id'])) && (!empty($user_id))) {
	$event_id = $_GET['id'];
	
	$file_data_my = "_events/".$event_id.".txt";	
	echo $file_data_my;
	if (file_exists($file_data_my)) { 
	$file_data_my1 = file($file_data_my);
	$events_data = explode("|", $file_data_my1[0]); 
	print_r($events_data);
	if ($events_data[0] !== $user_id) $events_data = "no_access";
//		echo $file_data_my1[0];
//		echo "NAME = $profile_data_my[1]";
if (!empty($events_data[7]))  	 $weekdays = explode(",", $events_data[7]);
if (!empty($events_data[8]))	 $weektime = explode(",", $events_data[8]);
 	$wtime = 0;
	
// --- get Prices and categories
	if ((empty($events_data[9])) && (empty($events_data[10]))) 	 $price_type = "free";
	if ((!empty($events_data[9])) && (empty($events_data[11]))) 	 $price_type = "one";
	if ((!empty($events_data[10])) && (!empty($events_data[11]))) { 	 $price_type = "different"; 	 
		$categories_prices = explode(",", $events_data[9]);
		$categories_participants = explode(",", $events_data[10]);
		$categories_names = explode(",", $events_data[11]);	
	}
	

	
	}
//	if (!file_exists($file_data_my)) $profile_data_my[0] = time(); 
		$description_data_my = "_events/description/".$event_id.".txt";
	echo $description_data_my."-file <hr>";
	if (file_exists($description_data_my)) { 
	$file_descr_my1 = file_get_contents($description_data_my);
	// $description_data = explode("|", $file_descr_my1[0]);
	$description = str_replace("*","\n",$file_descr_my1);

	}
echo $description."-description";
}

?>



                    <div class="col-lg-6 mx-auto">
                        <div class="card">
                            <div class="card-body">
                            <form action="#" method="POST">
                                <div class="text-center">
          						    <h4> ADD NEW EVENT </h4>
          						    
          						    
										<div class="form-group">
										    <label class="mb-0"> Event title </label>
                                            <input type="text" name="title" class="form-control mt-0 text-center" placeholder="<?php if (!empty($events_data[1])) echo $events_data[1]; ?>"  value="<?php if (!empty($events_data[1])) echo $events_data[1]; ?>">
                                        </div>   
          						    
                                        <div class="form-group">
                                           <label class="mb-0"> Event description </label>
                                            <textarea name="description" class="form-control h-150px muted mt-0" rows="6" placeholder="Describe the event"><?php if (!empty($description)) echo $description; ?></textarea>
                                        </div>  
                                        <hr>
                                 
                                         <div class="form-group">
                                           <label class="mb-0 h5"> Event type </label>
                                            <select name="type" onchange="showDiv(this)" class="form-control form-control-sm text-center h4 mt-0" placeholder="Choose event type">
                                              <option value="" class="text-center h5">Choose event type</option> 
                                              <option value="day" <?php if ((!empty($events_data[3])) && ($events_data[3] == "day")) echo " selected"; ?> >One day</option>
                                              <option value="period" <?php if ((!empty($events_data[3])) && ($events_data[3] == "period")) echo " selected"; ?>>Period</option>
                                               <option value="schedule" <?php if ((!empty($events_data[3])) && ($events_data[3] == "schedule")) echo " selected"; ?>>Schedule</option>
                                            </select>
                                        </div>         
                                        
                                        
                                        
                                 <!-- DAY DIV -->       
                                 <div id="day_div" style="display:none;">

                                         <p class="mt-2 mb-0 h6">When will your event start?</p>

                                        <div class="row" id="day_div">
										 <div class="col-6">
										 <p class="mb-0">Start Date</p>
                                                  <div class="input-group">
                                                <input type="date" name="startday"  class="form-control h5" value="<?php if (!empty($events_data[4])) echo "$events_data[4]"; ?>" placeholedr="<?php if (!empty($events_data[4])) echo "$events_data[4]"; ?>"> 
                                            </div>   
                                           </div>                                    
                                      <div class="col-6">
                                      	 <p class="mb-0">Start Time</p>
                                         <div class="input-group">
                                            <input type="time" name="starttime" class="form-control h5" value="<?php if (!empty($events_data[5])) echo "$events_data[5]"; ?>"> 
                                        </div>
                                       </div> 
                                    </div>
                        		</div>         
                                   <!-- PERIOD DIV -->       
                                  <div id="period_div" style="display:none;">

                                         <p class="mt-4 mb-0 h6">When will your event end?</p>

                                        <div class="row">
										 <div class="col-6">
										 <p class="mb-0">End Date</p>
                                                  <div class="input-group">
                                                <input type="date" name="endday"  class="form-control h5" value="<?php if (!empty($events_data[6])) echo "$events_data[6]"; ?>" placeholedr="<?php if (!empty($events_data[6])) echo "$events_data[6]"; ?>"> 
                                            </div>   
                                           </div>                                    
                                      <div class="col-6">
                                      	 <p class="mb-0">End Time</p>
                                         <div class="input-group">
                                            <input type="time" name="endtime" class="form-control h5" value="<?php if (!empty($events_data[7])) echo "$events_data[7]"; ?>"> 
                                        </div>
                                       </div> 
                                    </div>
                        		</div>       
                                 
                                  <!-- SCHEDULE DIV -->       
                                  <div id="schedule_div" style="display:none;">

                                         <p class="mt-2 mb-0">Select days and Start time of Event</p>

 									<div class="basic-form">
                                        <div class="input-group mb-3 mx-auto">
                                            <div class="input-group-prepend">
                                                <div class="input-group-text">
                                                    <input type="checkbox" name="weekdays[]" value="monday" <?php if ((!empty($events_data[8])) && (stripos($events_data[8], 'monday')!== false)) { echo "checked"; $newtime = $wtime+1; } ?>>
                                                </div>
                                            </div>
                                            <input type="text" class="form-control" value="Mondays" name="mondays" disabled>
                                             <input type="time" name="mondaystime" class="form-control" value="<?php if($newtime !== $wtime) { echo $weektime[$wtime]; $wtime = $wtime+1; } ?>"> 
                                            <span class="input-group-append"><span class="input-group-text">🕚</span></span>
                                        </div>
  										<div class="input-group mb-3 mx-auto">
                                            <div class="input-group-prepend">
                                                <div class="input-group-text">
                                                    <input type="checkbox"  name="weekdays[]" value="tuesday" <?php if ((!empty($events_data[8])) && (stripos($events_data[8], 'tuesday')!== false)) { echo "checked"; $newtime = $wtime+1; } ?>>
                                                </div>
                                            </div>
                                            <input type="text" class="form-control" value="Tuesdyas" name="tuesdays" disabled>
                                               <input type="time" name="tuesdaystime" class="form-control" value="<?php if($newtime !== $wtime) { echo $weektime[$wtime]; $wtime = $wtime+1; } ?>"> 
                                            <span class="input-group-append"><span class="input-group-text">🕚</span></span>
                                        </div>
  										<div class="input-group mb-3 mx-auto">
                                            <div class="input-group-prepend">
                                                <div class="input-group-text">
                                                    <input type="checkbox" name="weekdays[]" value="wednesday" <?php if ((!empty($events_data[8])) && (stripos($events_data[8], 'wednesday')!== false)) { echo "checked"; $newtime = $wtime+1; } ?>>
                                                </div>
                                            </div>
                                            <input type="text" class="form-control" value="Wednesdays" name="wednesdays"  disabled>
                                             <input type="time" name="wednesdaystime" class="form-control" value="<?php if($newtime !== $wtime) { echo $weektime[$wtime]; $wtime = $wtime+1; } ?>"> 
                                            <span class="input-group-append"><span class="input-group-text">🕚</span></span>
                                        </div>
  										<div class="input-group mb-3 mx-auto">
                                            <div class="input-group-prepend">
                                                <div class="input-group-text">
                                                    <input type="checkbox" name="weekdays[]" value="thursday" <?php if ((!empty($events_data[8])) && (stripos($events_data[8], 'thursday')!== false)) { echo "checked"; $newtime = $wtime+1; } ?>>
                                                </div>
                                            </div>
                                            <input type="text" class="form-control" value="Thursdays" name="thursdays" disabled>
                                             <input type="time" name="thursdaystime" class="form-control" value="<?php if($newtime !== $wtime) { echo $weektime[$wtime]; $wtime = $wtime+1; } ?>"> 
                                            <span class="input-group-append"><span class="input-group-text">🕚</span></span>
                                       </div>
  										<div class="input-group mb-3 mx-auto">
                                            <div class="input-group-prepend">
                                                <div class="input-group-text">
                                                    <input type="checkbox" name="weekdays[]" value="friday" <?php if ((!empty($events_data[8])) && (stripos($events_data[8], 'friday')!== false)) { echo "checked"; $newtime = $wtime+1; } ?>>
                                                </div>
                                            </div>
                                             <input type="text" class="form-control" value="Fridays" name="fridays" disabled>
                                              <input type="time" name="fridaystime" class="form-control" value="<?php if($newtime !== $wtime) { echo $weektime[$wtime]; $wtime = $wtime+1; } ?>"> 
                                            <span class="input-group-append"><span class="input-group-text">🕚</span></span>                    
                                       
                                        </div>
  										<div class="input-group mb-3 mx-auto">
                                            <div class="input-group-prepend">
                                                <div class="input-group-text">
                                                    <input type="checkbox" name="weekdays[]" value="saturday" <?php if ((!empty($events_data[8])) && (stripos($events_data[8], 'saturday')!== false)) { echo "checked"; $newtime = $wtime+1; } ?>>
                                                </div>
                                            </div>
                                            <input type="text" class="form-control" value="Saturdays"  name="saturdays" disabled>
                                             <input type="time" name="saturdaystime" class="form-control" value="<?php if($newtime !== $wtime) { echo $weektime[$wtime]; $wtime = $wtime+1; } ?>"> 
                                            <span class="input-group-append"><span class="input-group-text">🕚</span></span>
                                          </div>
  										<div class="input-group mb-3 mx-auto">
                                            <div class="input-group-prepend">
                                                <div class="input-group-text">
                                                    <input type="checkbox" name="weekdays[]" value="sunday" <?php if ((!empty($events_data[8])) && (stripos($events_data[8], 'sunday')!== false)) { echo "checked"; $newtime = $wtime+1; } ?>>
                                                </div>
                                            </div>
                                            <input type="text" class="form-control" value="Sundays" name="sundays" disabled>
                                             <input type="time" name="sundaystime" class="form-control" value="<?php if($newtime !== $wtime) { echo $weektime[$wtime]; $wtime = $wtime+1; } ?>"> 
                                            <span class="input-group-append"><span class="input-group-text">🕚</span></span>
                                        </div>
										</div>
                                        </div> 
                         
                         
                                       <!-- PRICE Places -->  
                                       <hr data-content="PRICE" class="hr-text">
                                       
                                       <div class="form-group">
                                           <label class="mb-0 h5"> Prices </label>
                                            <select name="typeprice" onchange="showDiv2(this)" class="form-control form-control-sm text-center h4 mt-0" placeholder="Choose event type">
                                              <option value="" class="text-center h5">Choose price type</option> 
                                              <option value="free" <?php if ((!empty($price_type)) && ($price_type == "free")) echo " selected"; ?> >Free \ donations</option>
                                              <option value="one" <?php if ((!empty($price_type)) && ($price_type == "one")) echo " selected"; ?> >One price for all</option>
                                              <option value="different" <?php if ((!empty($price_type)) && ($price_type == "different")) echo " selected"; ?>>Differential price</option>
                                            </select>
                                        </div>      
                                       
                                     <div id="one_div">
                                        <!--  ONE PRICE  -->    
                                   <div class="row">  
                                       <div class="form-group col-6">
                                           <label class="mb-0"> Price </label>
                                             <div class="input-group">  
                                            <input type="number" name="price" class="form-control text-center mt-0" placeholder="<?php if (!empty($events_data[8])) echo "$events_data[8]"; ?>"  value="<?php if (!empty($events_data[8])) echo "$events_data[8]"; ?>">
                                       <span class="input-group-append"><span class="input-group-text">€</span></span>
                                        </div>
                                        </div> 
                                             <div class="form-group col-6">
                                           <label class="mb-0"> Participants number </label>
                                            <input type="number" name="participants" class="form-control text-center mt-0" placeholder="<?php if (!empty($events_data[9])) echo $events_data[9]; ?>"  value="<?php if (!empty($events_data[9])) echo $events_data[9]; ?>">
                                        </div> 
                                     </div> 
                                         </div> 
                                    <!--   END ONE PRICE -->
                                    
                                        <div id="different_div">
                                        <!--  DIFFERENT PRICE  -->    
                            <!-- 0ption ---->
                                   <div class="row">  
                                   <div class="form-group col-12">
                                           <label class="mb-0"> 1. Category name </label>
                                            <input type="text" name="category1" class="form-control text-center mt-0" placeholder="<?php if (!empty($categories_prices[0])) echo $categories_prices[0]; ?>"  value="<?php if (!empty($profile_data_my[1])) echo $profile_data_my[3]; ?>">
                                        </div> 
                                       <div class="form-group col-6">
                                             <div class="input-group">  
                                            <input type="number" name="price1" class="form-control text-center mt-0" placeholder="<?php if (!empty($events_data[9])) echo "$events_data[9]"; ?>"  value="">
                                       <span class="input-group-append"><span class="input-group-text">€</span></span>
                                        </div>
                                           <label class="mb-0"> Price </label>
                                        </div> 
                                             <div class="form-group col-6">
                                            <input type="number" name="participants1" class="form-control text-center mt-0" placeholder="<?php if (!empty($events_data[10])) echo $events_data[10]; ?>"  value="<?php if (!empty($profile_data_my[1])) echo $profile_data_my[3]; ?>">
                                           <label class="mb-0"> Participants number </label>

                                        </div> 
                                         </div> 
                                   
                                   <div class="row">  
                                   <div class="form-group col-12">
                                           <label class="mb-0"> 2. Category name </label>
                                            <input type="text" name="category2" class="form-control text-center mt-0" placeholder="<?php if (!empty($categories_prices[1])) echo $categories_prices[1]; ?>"  value="<?php if (!empty($profile_data_my[1])) echo $profile_data_my[3]; ?>">
                                        </div> 
                                       <div class="form-group col-6">
                                             <div class="input-group">  
                                            <input type="number" name="price2" class="form-control text-center mt-0" placeholder="<?php if (!empty($events_data[9])) echo "$events_data[9]"; ?>"  value="">
                                       <span class="input-group-append"><span class="input-group-text">€</span></span>
                                        </div>
                                                                                   <label class="mb-0"> Price </label>

                                        </div> 
                                             <div class="form-group col-6">
                                            <input type="number" name="participants2" class="form-control text-center mt-0" placeholder="<?php if (!empty($events_data[10])) echo $events_data[10]; ?>"  value="<?php if (!empty($profile_data_my[1])) echo $profile_data_my[3]; ?>">
                                                                      <label class="mb-0"> Participants number </label>

                                        </div> 
                                         </div> 
                                         
                                  <div class="row">  
                                   <div class="form-group col-12">
                                           <label class="mb-0">3. Category name </label>
                                            <input type="text" name="category3" class="form-control text-center mt-0" placeholder="<?php if (!empty($categories_prices[2])) echo $categories_prices[2]; ?>"  value="<?php if (!empty($profile_data_my[1])) echo $profile_data_my[3]; ?>">
                                        </div> 
                                       <div class="form-group col-6">
                                             <div class="input-group">  
                                            <input type="number" name="price3" class="form-control text-center mt-0" placeholder="<?php if (!empty($events_data[9])) echo "$events_data[9]"; ?>"  value="">
                                       <span class="input-group-append"><span class="input-group-text">€</span></span>
                                        </div>
                                                                                   <label class="mb-0"> Price </label>

                                        </div> 
                                             <div class="form-group col-6">
                                            <input type="number" name="participants3" class="form-control text-center mt-0" placeholder="<?php if (!empty($events_data[10])) echo $events_data[10]; ?>"  value="<?php if (!empty($profile_data_my[1])) echo $profile_data_my[3]; ?>">
                                           <label class="mb-0"> Participants number </label>

                                        </div> 
                                         </div> 
                                     </div>
                                     <!-- END DIFFERENT -->
                                                                       
                                    <div class="form-group">
                                <input type="submit"  class="btn btn-primary" name="main" value="NEXT STEP">
                                               </form>
                                    </div> 
                             </div>
                                                                                            
                        </div>  
                    </div>
                </div>
    </div>
    <script type="text/javascript">
<?php if ((!empty($events_data[3])) &&  ($events_data[3] == "day")) echo " document.getElementById('day_div').style.display = \"block\";";
else { echo " document.getElementById('day_div').style.display = \"none\";";  } 
if ((!empty($events_data[3])) && ($events_data[3] == "period")) echo " document.getElementById('period_div').style.display = \"block\";  document.getElementById('day_div').style.display = \"block\";";
else { echo " document.getElementById('period_div').style.display = \"none\";";  } 
if ((!empty($events_data[3])) && ($events_data[3] == "schedule")) echo " document.getElementById('schedule_div').style.display = \"block\";";
else { echo " document.getElementById('schedule_div').style.display = \"none\";";  } 
 ?>


<?php if ((!empty($events_data[2])) &&  ($events_data[2] == "one")) echo " document.getElementById('one_div').style.display = \"block\";";
else { echo " document.getElementById('one_div').style.display = \"none\";";  } 
if ((!empty($events_data[2])) && ($events_data[2] == "different")) echo " document.getElementById('different_div').style.display = \"block\"; ";
else { echo " document.getElementById('different_div').style.display = \"none\";";  } 
if ((!empty($events_data[2])) && ($events_data[2] == "free")) echo " document.getElementById('different_div').style.display = \"none\"; ";
else { echo " document.getElementById('different_div').style.display = \"none\";";  } 

 ?>


function showDiv(select){
   if(select.value=='day'){
    document.getElementById('day_div').style.display = "block";
    document.getElementById('period_div').style.display = "none";
    document.getElementById('schedule_div').style.display = "none";
   } 
   if(select.value=='period'){
    document.getElementById('day_div').style.display = "block";
    document.getElementById('period_div').style.display = "block";
    document.getElementById('schedule_div').style.display = "none";
   } 
    if(select.value=='schedule'){
    document.getElementById('day_div').style.display = "none";
    document.getElementById('period_div').style.display = "none";
    document.getElementById('schedule_div').style.display = "block";
   } 
} 

function showDiv2(select){
   if(select.value=='one'){
    document.getElementById('one_div').style.display = "block";
    document.getElementById('different_div').style.display = "none";
   } 
   if(select.value=='different'){
    document.getElementById('one_div').style.display = "none";
    document.getElementById('different_div').style.display = "block";
   } 
    if(select.value=='free'){
    document.getElementById('one_div').style.display = "none";
    document.getElementById('different_div').style.display = "none";
   } 
} 
</script>

   
    
    <?php // }          
                