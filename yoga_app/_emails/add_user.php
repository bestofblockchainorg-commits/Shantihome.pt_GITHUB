<?php 
error_reporting(E_ALL);
ini_set('display_errors', 1);

$meta_description = "Аппаратные кошельки Trezor T, Trezor One от официального поставщика в Молдове. Курсы и консультации по технологии Блокчейн.";
$meta_title = "Криптовалютные кошельки и курсы по Блокчейн.";
$meta_keywords = "Trezor one, Trezor t, кошелек, криптовалюта, криптовалютный, Ledger, Bitcoin, Ethereum, save, Молдова, купить Trezor, продать Биткойн, хранение криптовалют, ключ приватный, лучший кошелек, Bitcoin, BTC, ETH, Ethereum, USDT, Tether, Litecoin LTC";

include('_functions.php');
include('index_header.php');

if ((!empty($_POST['uemail'])) && (!empty($_POST['check']))) {
	$pin = ($_POST['uemail']); 
	$check = ($_POST['check']);
	if ($check == "P") {
	$result = NewUser($pin);
	$result1 = NewUserBasicCourse($pin);
   echo $result."<hr>";
   echo $result1;
   
  // ----- SEND EMAIL ------
  		include('emails/email_new_user.php');
 
   
   
}
  if ($check !== "P") {  echo "ERROR"; }
}

?>

  <!-- ======= Hero Section ======= -->
  <section id="footer" class="pb-0 mb-0 d-flex align-items-center">

    <div class="container">
      <div class="row text-center pb-4 mb-5"> 
        <form action="" method="POST">
                    <p class="text-white"> EMAIL: </p>
                        <div class=" mb-0 pb-0 text-center">
                            <input   type="text" name="uemail" >
                            <input type="hidden"  value="&#80" name="check">                           
                         <button type="submit"  class="btn btn-outline-dark">ADD USER</button>                                             
        </form>
        
      </div>
    </div>

  </section>
  <!-- End Hero -->

  <section id="education" class="pb-0 mb-0 d-flex align-items-center">

    <div class="container">
        
        <?php 
        
			$file = "users/all_users.txt";
					$users_list = file($file);
					$users_list = array_reverse($users_list);
        	$file1 = "users/basic_course_progression.txt";
        			$users_progression = file($file1);
					$users_progression = array_reverse($users_progression);
	        $file2 = "users/basic_course_tests.txt";
	        		$users_tests = file($file2);
					$users_tests = array_reverse($users_tests);
			
$i=0;
foreach ($users_list as $line)  {
					$users_list = explode("|", $line);	
   echo "$users_list[0] = $users_progression[$i] = $users_tests[$i]";
   echo "<hr>";
$i++;
}

        // ====== get 
        
        ?>
        
        
    </div>

  </section><!-- End Hero -->

 <?php 


?>