<?php

if (empty($language)) $language = "en";
$events_link = "yoga-massage-events-".$language.".php";
$yoga_link = "private-yoga-classes-madeira_".$language.".php";
$massage_link = "thai-yoga-massage-madeira_".$language.".php";
$events_link = "yoga-teacher-madeira-".$language.".php";

?>
<style>
#mainNav .nav-link {
    transition: none;
    color: #000;
}

#mainNav .nav-link:hover {
    color: #64a19d;
}

</style>
       <!-- Navigation-->
 <nav class="navbar navbar-expand-lg navbar-light fixed-top bg-light navbar-shrink" id="mainNav">
  <div class="container-fluid">
    <a class="navbar-brand" href="https://shantihome.pt"><i class="fa fa-home text-dark" aria-hidden="true"></i></a>
  <!--   <button class="navbar-toggler navbar-toggler navbar-toggler-right text-primary" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
    -->            
    <button class="navbar-toggler navbar-toggler-right" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <i class="fas fa-bars"></i>    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link" href="events.php">Events</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="index.php#Classes">Classes</a>
        </li>
            <li class="nav-item">
          <a class="nav-link" href="<?php echo $massage_link; ?>">Massage</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="index.php#about" >About</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="blog.php" >Blog</a>
        </li>
               <li class="nav-item">
          <a class="nav-link"  href="yogishome.php" active>Retreat Center</a>
        </li>
                <li class="nav-item">
          <a class="nav-link" href="#contacts">Contacts</a>
        </li>
      </ul>
    </div>
  </div>
</nav>