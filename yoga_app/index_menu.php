<?php

	$file_data = "_users/".$user_id.".txt";
	if (file_exists($file_data)) { 
	$file_data1 = file($file_data);
	$profile_data = explode("|", $file_data1[0]);
}
 if (!empty($profile_data[9]))  $avatar = "profile_upload/files/".$profile_data[9]; 
else { $avatar = "https://static.vecteezy.com/system/resources/previews/030/504/837/non_2x/avatar-account-flat-isolated-on-transparent-background-for-graphic-and-web-design-default-social-media-profile-photo-symbol-profile-and-people-silhouette-user-icon-vector.jpg";  }      
 
  ?>   

   <!--**********************************
        Main wrapper start
    ***********************************-->
    <div id="main-wrapper">

        <!--**********************************
            Header start
        ***********************************-->
        <div class=" mt-1">    
            <div class="header-content">
                
             <?php if ($page !== "dashboard.php") { ?>  <div class="header-left">
               <a href="?dashboard"> ⬅️ Back </a>
				</div>
				<?php } ?>
                <div class="header-right">
                    <ul class="clearfix">
                        <li class="icons dropdown"><a href="#">
                                <i class="mdi mdi-email-outline"></i>
                                <span class="badge badge-pill gradient-1">3</span>
                            </a>
                           
                        </li>
                        <li class="icons dropdown"><a href="javascript:void(0)">
                                <i class="mdi mdi-bell-outline"></i>
                                <span class="badge badge-pill gradient-2">3</span>
                            </a>
                            
                        </li>
                        <li class="icons   mt-2">
                            <a href="?listoperations" class="btn btn-outline-secondary">€ 0.00 </a>
                        </li>
                        <li class="icons dropdown"><a href="?profile">
                            <div class="user-img c-pointer position-relative" >
                                <span class="activity active"></span>
                                <img src="<?php echo $avatar; ?>" height="40" width="40" alt="">
                            </div>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
        <!--**********************************
            Header end ti-comment-alt
        ***********************************-->

    