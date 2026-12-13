<?php

if (empty($language)) $language = "en";
$events_link = "yoga-massage-events-".$language.".php";
$yoga_link = "private-yoga-classes-madeira_".$language.".php";
$massage_link = "thai-yoga-massage-madeira_".$language.".php";
$events_link = "yoga-teacher-madeira-".$language.".php";


if (empty($lang_file)) {
$lang_file = "en.php";
require ("$lang_file");
}



?>
        <!-- Navigation-->
     <nav class="navbar navbar navbar-expand-lg navbar-light fixed-top" id="mainNav">
  <div class="container-fluid">
    <a class="navbar-brand" href="https://shantihome.pt"><i class="fa fa-home" aria-hidden="true"></i></a>
  <!--   <button class="navbar-toggler navbar-toggler navbar-toggler-right text-primary" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
    -->            
    <button class="navbar-toggler navbar-toggler-right" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation" style="text-shadow: 0.5px 0px 0 #000, 0px 0px 0 #000, 0px 0px 0 #000, 0px 0px 0 #000;">
                    <i class="fas fa-bars"></i>    </button>
    <div class="collapse navbar-collapse text-white" id="navbarSupportedContent">
      <ul class="navbar-nav ms-auto">
    <!--  <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Yoga classes
          </a>
          <ul class="dropdown-menu" aria-labelledby="navbarDropdown" style="opacity: 0.9;">
            <li class=""><a class="dropdown-item  pt-2 pb-0 text-center " href="#Classes">Classes</a></li>
            <li><a class="dropdown-item   pt-2 pb-0 text-center" href="schedule.php">Schedule</a></li>
            <li><a class="dropdown-item  pt-2 pb-0 text-center" href="schedule.php">Prices</a></li>
          </ul>
        </li> -->
        <li class="nav-item">
          <a class="nav-link" href="events.php"><?php echo $menu_1; ?></a>
        </li>
                    <li class="nav-item">
          <a class="nav-link" href="<?php echo $yoga_link; ?>"><?php echo $menu_2; ?></a>
        </li>
            <li class="nav-item">
          <a class="nav-link" href="<?php echo $massage_link; ?>"><?php echo $menu_3; ?></a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="index.php#about" ><?php echo $menu_4; ?></a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="blog.php" ><?php echo $menu_5; ?></a>
        </li>
               <li class="nav-item">
          <a class="nav-link"  href="yogishome.php" active><?php echo $menu_6; ?></a>
        </li>
                <li class="nav-item">
          <a class="nav-link" href="#contacts"><?php echo $menu_7; ?></a>
        </li>
      </ul>
      <?php    
      if (!empty($en_link)) echo "<a href=\"$en_link\" class=\"h2 text-decoration-none px-3\">$en_flag</a>";
      if (!empty($ru_link)) echo "<a href=\"$ru_link\" class=\"h2 text-decoration-none px-3\">$ru_flag</a>";
      if (!empty($pt_link)) echo "<a href=\"$pt_link\" class=\"h2 text-decoration-none px-3\">$pt_flag</a>";
      ?>
    </div>
  </div>
</nav>
 
    