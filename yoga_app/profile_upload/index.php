<?php 

// ERROR DISPLAY
 error_reporting(E_ALL);
 ini_set('display_errors', 1);

$page = '';
// ======= USER AUTHORISED ==========
if (isset($_COOKIE['hash_user_id'])) {
// echo "cookie - SET!";
require('../_functions.php');		
$user_id1 = DeCription1($_COOKIE['hash_user_id']);
$user_id2 = explode("|", $user_id1);
if (!empty($user_id2[1])) { $user_id = $user_id2[1];
// echo "USER_ID = $user_id";

if (filter_var($user_id, FILTER_VALIDATE_EMAIL)) $user_file = $user_id;
// echo $user_file."- USER FILE";
}
}


include ('../plugins/php-image-resize-master/lib/ImageResize.php');
use \Gumlet\ImageResize;
//$image = new \Gumlet\ImageResize();
if ( isset($_FILES["file"]["type"]) )
{

	$max_size = 6000 * 6000; 
  $destination_directory = "files/";
  $validextensions = array("jpeg", "jpg", "png");

  $temporary = explode(".", $_FILES["file"]["name"]);
  $file_extension = end($temporary);

$temporary = explode(".", $_FILES["file"]["name"]);
  $file_extension = end($temporary);

  // We need to check for image format and size again, because client-side code can be altered
  if ( (($_FILES["file"]["type"] == "image/png") ||
        ($_FILES["file"]["type"] == "image/jpg") ||
        ($_FILES["file"]["type"] == "image/jpeg")
       ) && in_array($file_extension, $validextensions))
  {
    
    if ( $_FILES["file"]["size"] > ($max_size) ) echo "FILE SIZE ERROR!";
    if ( $_FILES["file"]["size"] < ($max_size) )
    {
      if ( $_FILES["file"]["error"] > 0 )
      {
        echo "<div class=\"alert alert-danger\" role=\"alert\">Error: <strong>" . $_FILES["file"]["error"] . "</strong></div>";
      }
      else
      {
        
   //       $sourcePath = $_FILES["file"]["tmp_name"];
   //       $targetPath = $destination_directory . $_FILES["file"]["name"];
   //       move_uploaded_file($sourcePath, $targetPath);


$temp = explode(".", $_FILES["file"]["name"]);
$filename_redirect = $user_file.'.'. end($temp);
$newfilename =  $destination_directory.$user_file.'.'. end($temp);
if (file_exists($newfilename)) unlink($newfilename);

echo "<hr>NEW FILE = ".$newfilename."<hr>";

$temp_file = $_FILES["file"]["tmp_name"];
$image = new ImageResize($temp_file);
$image->crop(200, 200);

$res = $image->save($newfilename);

// echo $res."<hr>";
// $image->output();

//  $res = move_uploaded_file($_FILES["file"]["tmp_name"], $newfilename);
// echo "RES = $res<hr>";
// echo "<img src=\"$newfilename\"> - new image"; 

// echo "window.location.replace(\"https://shantihome.pt/yoga_app/?profile=1&profileimg=$newfilename\"); ";
  $link = "../?profile=1&profileimg=$filename_redirect";
  header("Location: $link");
  exit;
}

}
}
}


?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="How to create an image upload form without page refresh using Bootstrap, jQuery AJAX and PHP.">
    <meta name="author" content="ShinDarth">

    <title>UPLOAD PROFILE IMAGE</title>

    <link rel="icon" href="../images/favicon.png">
 <!--   <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.2/css/bootstrap-theme.min.css">
   -->
       <link href="../css/style.css" rel="stylesheet">

   
    <style>body { padding-top:50px; }.navbar-inverse .navbar-nav > li > a { color: #DBE4E1; }</style>

    <!--[if IE]>
      <script src="https://cdn.jsdelivr.net/html5shiv/3.7.2/html5shiv.min.js"></script>
      <script src="https://cdn.jsdelivr.net/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
  </head>

  <body>
<?php
include('../index_menu.php');
?>

    <div class="container">
 		<div class=" p-1 text-center">
        <div class="card">
         <div class="card-body">

        <h5 class="card-header">Upload Profile Image</h1>
        <p class="small">Select a PNG or JPEG image, having maximum size <span id="max-size"></span> KB.</p>

        <form  action="" method="POST" enctype="multipart/form-data">
          <div id="image-preview-div" style="display: none" class="col-lg-6 mx-auto">
            <label for="exampleInputFile">Selected image:</label>
            <br>
            <img id="preview-img" src="noimage" class="rounded-circle mw-100" style="max-width: 250px;">
          </div>
          <div class="form-group">
            <input type="file" name="file" id="file" required>
          </div>
          <button class="btn btn-lg btn-primary" id="upload-button" type="submit" disabled>Upload image</button>
        </form>

        <br>
        <div class="alert alert-info" id="loading" style="display: none;" role="alert">
          Uploading image...
          <div class="progress">
            <div class="progress-bar progress-bar-striped active" role="progressbar" aria-valuenow="45" aria-valuemin="0" aria-valuemax="100" style="width: 100%">
            </div>
        </div>
        <div id="message"></div>
      </div>
      </div>
    </div>
    </div>
    </div>
    
    

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.2/js/bootstrap.min.js"></script>
    <script src="upload-image.js"></script>
  </body>
</html>
