<?php

// --- UPDATE PROFILE IMAGE -------
if (!empty($_GET['profileimg'])) {
	$file_name = $_GET['profileimg'];
	$file_data_my = "_users/".$user_id.".txt";
	$file_data1 = file($file_data_my);
	$profile_data = explode("|", $file_data1[0]);
	$profile_data[9] = $file_name;
	 $profile_data_save = implode("|", $profile_data);
	$res =	file_put_contents($file_data_my, $profile_data_save, LOCK_EX);

}



if ((empty($_GET['id'])) && (!empty($user_id))) {
	$file_data_my = "_users/".$user_id.".txt";
	if (file_exists($file_data_my)) { 
	$file_data_my1 = file($file_data_my);
	$profile_data_my = explode("|", $file_data_my1[0]); 
//		echo $file_data_my1[0];
//		echo "NAME = $profile_data_my[1]";
	}
	if (!file_exists($file_data_my)) $profile_data_my[0] = time(); 
}

// ----- SAVE ALL DATAs -------
if (!empty($_POST)) {

if (!empty($_POST['main'])) {
if (!empty($_POST['name'])) $profile_data_my[1] = $_POST['name'];
	else { $profile_data_my[1] = ''; }
if (!empty($_POST['country'])) $profile_data_my[2] = $_POST['country'];
	else { $profile_data_my[2] = ''; }
if (!empty($_POST['area'])) $profile_data_my[3] = $_POST['area'];
	else { $profile_data_my[3] = ''; }
if (!empty($_POST['sex'])) $profile_data_my[4] = $_POST['sex'];
	else { $profile_data_my[4] = ''; }
		if (empty($profile_data_my[5]))	$profile_data_my[5] = '';
		if (empty($profile_data_my[6]))	$profile_data_my[6] = '';
if (!empty($_POST['tel'])) $profile_data_my[7] = $_POST['tel'];
	else { $profile_data_my[7] = ''; }
if (!empty($_POST['email'])) $profile_data_my[8] = $_POST['email'];
	else { $profile_data_my[8] = ''; }
// if (!empty($_POST['country'])) $profile_data[1] = $_POST['country'];

}

// ---- SAVE LANGUAGES -----
if (!empty($_POST['languages'])) {
$profile_data_my[5] = '';
		//$languages_form = '';
		$all_options = $_POST['languages'];
	//	print_r($all_options);
		foreach ($all_options as $option) {
			$profile_data_my[5] = $profile_data_my[5].$option.",";
			}
	}
	if ((empty($_POST['languages'])) && (empty($profile_data_my[5]))) $profile_data_my[5] = '';
	
// ---- SAVE ACTIVITIES -----
if (!empty($_POST['activities'])) {
		//$languages_form = '';
		$profile_data_my[6] = '';
		$all_options = $_POST['activities'];
//		print_r($all_options);
		foreach ($all_options as $option) {
			$profile_data_my[6] = $profile_data_my[6].$option.",";
			}
	}
	if ((empty($_POST['activities'])) && (empty($profile_data_my[6]))) $profile_data_my[6] = '';
		



	
		 $profile_data_save = implode("|", $profile_data_my);
	$res =	file_put_contents($file_data_my, $profile_data_save, LOCK_EX);
//	echo $res;	
}

// ------ SAVE BIO = new master -----------	
if (!empty($_POST['bio'])) {
		//$languages_form = '';
		$profile_data_my[6] = '';
		$bio = NoDash($_POST['bio']);
		$bio = str_replace("\n","*",$bio);

		$file_bio = "_masters/".$user_id.".txt";
		$res =	file_put_contents($file_bio, $bio, LOCK_EX);

	//	print_r($all_options);
		}



if ((!empty($file_data_my)) && (file_exists($file_data_my))) { 
	$file_data_my1 = file($file_data_my);
	$profile_data_my = explode("|", $file_data_my1[0]); 
//		echo $file_data_my1[0];
//		echo "NAME = $profile_data_my[1]";
	}
	

// ------------  SHOW ANOTHER USER DATA ---------------
if (!empty($_GET['id'])) {
//	$file_data = "_masters/".$_GET['id'].".txt";
//if (file_exists($file_data)) { 
//	$file_data_my1 = file($file_data);
//	$profile_data = explode("|", $file_data_my1[0]); 
//		echo $file_data_my1[0];
//		echo "NAME = $profile_data_my[1]";
//	}
	$profile_id = $_GET['id'];
	$file_data = "_users/".$profile_id.".txt";
	if (file_exists($file_data)) { 
	$file_data1 = file($file_data);
	$profile_data = explode("|", $file_data1[0]);
	
}
	$file_master = "_masters/".$profile_id.".txt";
	if (file_exists($file_master)) { 
	$file_master = file_get_contents($file_master);
	$bio_data = explode("|", $file_master);
	$bio_about = str_replace("*","<br>",$bio_data[0]);
}


?>

                <div class="">
                    <div class="col-lg-6 mx-auto">
                        <div class="card">
                            <div class="card-body">
                                <div class="media align-items-center mb-4">
                      <?php if (!empty($profile_data[9]))  $avatar = "profile_upload/files/".$profile_data[9]; 
                      			else { $avatar = "https://static.vecteezy.com/system/resources/previews/030/504/837/non_2x/avatar-account-flat-isolated-on-transparent-background-for-graphic-and-web-design-default-social-media-profile-photo-symbol-profile-and-people-silhouette-user-icon-vector.jpg";  }      
                          ?>   
                                 
  <img class="mr-3 rounded-circle" src="<?php echo $avatar; ?>" width="80"  alt=""> 
  
                                    <div class="media-body">
                                        <h3 class="mb-0"> <?php echo $profile_data[1]; ?></h3>
                                        <p class="text-muted mb-0"><?php echo $profile_data[2]; ?></p>
                                    </div>
                                </div>
                                
                                <div class="row mb-5">
                                    <div class="col">
                                        <div class="card card-profile text-center">
                                            <span class="mb-1 text-primary"><i class="icon-badge menu-icon"></i></span>
                                            <h3 class="mb-0">263</h3>
                                            <p class="text-muted px-4">Following</p>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="card card-profile text-center">
                                            <span class="mb-1 text-warning"><i class="icon-calendar"></i></span>
                                            <h3 class="mb-0">263</h3>
                                            <p class="text-muted">Followers</p>
                                        </div>
                                    </div>
                                   
                                </div>

                                <h4>About Me</h4>
                                <p class="text-muted"><?php echo $bio_about; ?>.</p>
                                <ul class="card-profile__info">
                                    <li class="mb-1"><strong class="text-dark mr-4">Mobile</strong> <span>01793931609</span></li>
                                    <li><strong class="text-dark mr-4">Email</strong> <span>name@domain.com</span></li>
                                </ul>
                            </div>
                        </div>  
                    </div>
                </div>
  <?php }
    if (empty($_GET['id'])) {  
    ?>
    <div class="">
                    <div class="col-lg-6 mx-auto">
                        <div class="card">
                            <div class="card-body">
                            <form action="" method="POST">
                                <div class="text-center">
                <?php if (!empty($profile_data_my[9]))  $avatar = "profile_upload/files/".$profile_data_my[9]; 
                      			else { $avatar = "https://static.vecteezy.com/system/resources/previews/030/504/837/non_2x/avatar-account-flat-isolated-on-transparent-background-for-graphic-and-web-design-default-social-media-profile-photo-symbol-profile-and-people-silhouette-user-icon-vector.jpg";  }      
                          ?>   
                                    <img class="mr-3 rounded-circle" src="<?php echo $avatar; ?>" width="80"  alt="">    
                <div class="mt-0 mb-3" >
<a href="?proimage"> Change avatar.</a>
    </div>
										<div class="form-group">
										    <label class="mb-0"> Full name </label>
                                            <input type="text" name="name" class="form-control input-rounded mt-0 text-center" placeholder="<?php if (!empty($profile_data_my[1])) echo $profile_data_my[1]; ?>"  value="<?php if (!empty($profile_data_my[1])) echo $profile_data_my[1]; ?>">
                                        </div>   
                                        <div class="form-group">
                                           <label class="mb-0"> Your country </label>
                                            <input type="text" name="country" class="form-control input-rounded text-center mt-0" placeholder="<?php if (!empty($profile_data_my[2])) echo $profile_data_my[2]; ?>"  value="<?php if (!empty($profile_data_my[1])) echo $profile_data_my[2]; ?>">
                                        </div>  
                                         <div class="form-group">
                                           <label class="mb-0"> City\area </label>
                                            <input type="text" name="area" class="form-control input-rounded text-center mt-0" placeholder="<?php if (!empty($profile_data_my[3])) echo $profile_data_my[3]; ?>"  value="<?php if (!empty($profile_data_my[1])) echo $profile_data_my[3]; ?>">
                                        </div>   
                                         <div class="form-group">
                                           <label class="mb-0"> Sex </label>
                                            <select name="sex" class="form-control form-control-sm text-center mt-0">
                                              <?php if ($profile_data_my[4] == "male") echo  "<option value=\"male\" selected>Male</option>";
                                              			else {  echo "<option value=\"male\">Male</option>"; }
                                              	 if ($profile_data_my[4] == "female") echo  "<option value=\"female\" selected>Female</option>";
                                              			else {  echo "<option value=\"female\">Female</option>"; }		
                                                 if ($profile_data_my[4] == "other") echo  "<option value=\"other\" selected>Other</option>";
                                              			else {  echo "<option value=\"other\">Other</option>"; } ?>
                                            </select>
                                        </div>  
                                        
                                        <div class="form-group">
                                           <label class="mb-0"> Your phone </label>
                                            <input type="text" name="tel" class="form-control input-rounded text-center mt-0" placeholder="<?php if (!empty($profile_data_my[7])) echo $profile_data_my[7]; ?>"  value="<?php if (!empty($profile_data_my[7])) echo $profile_data_my[7]; ?>">
                                        </div>     
                                         <div class="form-group">
                                           <label class="mb-0"> Your email </label>
                                            <input type="text" name="email" class="form-control input-rounded text-center mt-0" placeholder="<?php if (!empty($profile_data_my[8])) echo $profile_data_my[8]; ?>"  value="<?php if (!empty($profile_data_my[8])) echo $profile_data_my[8]; ?>">
                                        </div>
                                                                        
                                                                        
                                        <div class="form-group">
                                <input type="submit"  class="btn btn-primary" name="main" value="Save changes">
                                               </form>
                                        </div> 
                            </div>
                                                                                            

 <!-- ACTIVITIES modal -->
   <div class="card border-info">
                <div class="card-header bg-light">
                    Your Activities
                </div>
                <div class="card-body">
                                    <p class=""> <?php if (empty($profile_data_my[6])) { 
                                    		echo "No activity selected"; 
                                    		$act_button = "Choose your activities"; }
                                    else { echo " "; $activity = explode(",", $profile_data_my[6]); 
                                    		foreach($activity as $act) { 
                                    		if (!empty($act)) echo "<button type=\"button\" class=\"btn mb-1 btn-rounded btn-light\">".$act."</button> "; 		
                                    			}
                                    			$act_button = "Edit activity";  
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
                                                    <p class="modal-title">Choose activities</p>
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
	if ((!empty($profile_data_my[6])) && (stripos($profile_data_my[6], $all_file_languages[0]) !== false)) $active_lang ='checked';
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
                    Languages you speak
                </div>
                <div class="card-body">
                    
               
                                    <p class="mt-3"> <?php if (empty($profile_data_my[5])) { echo "No languages selected"; $lang_button = "Edit languages"; }
                                    else { echo " "; $languages = explode(",", $profile_data_my[5]); 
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
	if ((!empty($profile_data_my[5])) && (stripos($profile_data_my[5], $all_file_languages[0]) !== false)) $active_lang ='checked';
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
<!--  BIO ---->
<hr>
  <div class="basic-form">
  								<form action="" method="POST">                                              
                                        <div class="form-group">
                                            <label class="mb-0">Master BIO:</label>
        <?php $file_bio = "_masters/".$user_id.".txt"; 
        		if (file_exists($file_bio)) { $bio_data = file_get_contents($file_bio); }
        		 else { $bio_data = 'Write about You and Your specialisation'; }
        		?>
                                 
                                          
                                          
                                            <textarea name="bio" class="form-control h-150px muted mt-0" rows="6" placeholder="" ><?php $bio_data = str_replace("*", "\n", $bio_data); echo $bio_data; ?></textarea>
                                        <p class="muted small">Fill 'Master BIO' only if You want to register as Master to add events, classes, sessions, concerts, etc.  </p>
                                        </div>
                                        <div class="form-check mb-3">
                                                    <input type="checkbox" name="agreement" class="form-check-input" value="" required checked> - I agree the Terms of services </label>
                                            </div>
                               <div class="row">      
                               <div class="col-6 float-left">       
                                     <input type="submit"  class="btn btn-primary" name="" value="Update BIO">
								   </form>
								</div>
                               <div class="col-6 text-right">       
      								<form action="" method="POST">                                              
                                     <input type="submit"  class="btn btn-danger" name="deletebio" value="Remove BIO">
									</form>                               
								 </div>     
                                </div>
                              <hr>  
                           <div class="text-center">    
                            <a href="?logout" class="btn btn-outline-secondary float-center">LOGOUT</a>
                        </div>
                        </div>  
                    </div>
                </div>
    
    
    <?php }          
                