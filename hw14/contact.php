<?php
session_start();
include("functions.php");
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Corey's Website HW14 Contact</title>
	
	<link href="assets/img/favicon.png" rel="icon">
	<link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

	<!-- Google Fonts -->
	<link href="https://fonts.googleapis.com/css?family=Ruda:400,900,700" rel="stylesheet">

	<!-- Bootstrap CSS File -->
	<link href="assets/lib/bootstrap/css/bootstrap.min.css" rel="stylesheet">

	<!-- Libraries CSS Files -->
	<link href="assets/lib/font-awesome/css/font-awesome.min.css" rel="stylesheet">
	<link href="assets/lib/prettyphoto/css/prettyphoto.css" rel="stylesheet">
	<link href="assets/lib/hover/hoverex-all.css" rel="stylesheet">
	<link href="assets/lib/jetmenu/jetmenu.css" rel="stylesheet">
	<link href="assets/lib/owl-carousel/owl-carousel.css" rel="stylesheet">

	<!-- Main Stylesheet File -->
	<link href="assets/css/style.css" rel="stylesheet">
	<link rel="stylesheet" href="assets/css/colors/blue.css">
	
</head>

<body>
  <div class="topbar clearfix">
    <div class="container">
      <div class="col-lg-12 text-right">
        <div class="social_buttons">
          <a href="#" data-toggle="tooltip" data-placement="bottom" title="Facebook"><i class="fa fa-facebook"></i></a>
          <a href="#" data-toggle="tooltip" data-placement="bottom" title="Twitter"><i class="fa fa-twitter"></i></a>
          <a href="#" data-toggle="tooltip" data-placement="bottom" title="Google+"><i class="fa fa-google-plus"></i></a>
          <a href="#" data-toggle="tooltip" data-placement="bottom" title="Dribbble"><i class="fa fa-dribbble"></i></a>
          <a href="#" data-toggle="tooltip" data-placement="bottom" title="RSS"><i class="fa fa-rss"></i></a>
        </div>
      </div>
    </div>
    <!-- end container -->
  </div>
  <!-- end topbar -->

  <header class="header">
    <div class="container">
      <div class="site-header clearfix">
        <div class="col-lg-3 col-md-3 col-sm-12 title-area">
          <div class="site-title" id="title">
            <a href="index.html" title="">
              <h4>MAXI<span>BIZ</span></h4>
            </a>
          </div>
        </div>
        <!-- title area -->
        <div class="col-lg-9 col-md-12 col-sm-12">
          <div id="nav" class="right">
            <div class="container clearfix">
              <ul id="jetmenu" class="jetmenu blue">
                <li><a href="index.html">Home</a>
                </li>
				<li><a href="school.html">School</a>
                </li>
				<li><a href="work.html">Games</a>
                </li>
				<li><a href="hobbies.html">Hobbies</a>
                </li>
				<li class="active"><a href="contact.php">Contact</a>
                </li>
              </ul>
            </div>
          </div>
          <!-- nav -->
        </div>
        <!-- title area -->
      </div>
      <!-- site header -->
    </div>
    <!-- end container -->
  </header>
  <!-- end header -->

  <section class="section1">
    <div class="container clearfix">
      <div class="content col-lg-12 col-md-12 col-sm-12 clearfix">
        
		  <?php
		  	if(!isset($_POST['submit'])){
				echo '<div class="col-lg-6 col-md-6 col-sm-6">
						  <h4 class="title">Contact Form</h4>
						  <div id="message"></div>

						  <form action="" method="POST">';
				
				//----------FirstName----------
				switch(true){
					case(isset($_GET['error']) && strstr($_GET['error'], "fnNull")):	//empty first name case
						echo '<div class="form-group has-error">
								  <input type="text" name="firstName" class="form-control" id="contact-name" placeholder="Your First Name">

								  <div class="error-message">First name cannot be blank!</div>
							  </div>';
						break;
						
					case(isset($_GET['error']) && strstr($_GET['error'], "fnInvalid")):	//invalid first name case
						echo '<div class="form-group has-error">
								  <input type="text" name="firstName" class="form-control" id="contact-name" placeholder="Your First Name" value="'.$_SESSION['fnData'].'" >

								  <div class="error-message">First name contains invalid characters!</div>
								</div>';
						break;
						
					case(isset($_SESSION['fnData']) && $_SESSION['fnData'] !== ""):	//success first name
						echo '<div class="form-group has-success">
								  <input type="text" name="firstName" class="form-control" id="contact-name" placeholder="Your First Name" value="'.$_SESSION['fnData'].'" readonly>
								</div>';
						break;
						
					default:	//default view
						echo '<div class="form-group">
								  <input type="text" name="firstName" class="form-control" id="contact-name" placeholder="Your First Name">
								</div>';
						break;
				}
				
				//----------LastName----------
				switch(true){
					case(isset($_GET['error']) && strstr($_GET['error'], "lnNull")):	//empty last name case
						echo '<div class="form-group has-error">
								  <input type="text" name="lastName" class="form-control" id="contact-name" placeholder="Your Last Name">

								  <div class="error-message">Last name cannot be blank!</div>
							  </div>';
						break;
						
					case(isset($_GET['error']) && strstr($_GET['error'], "lnInvalid")):	//invalid last name case
						echo '<div class="form-group has-error">
								  <input type="text" name="lastName" class="form-control" id="contact-name" placeholder="Your Last Name" value="'.$_SESSION['lnData'].'" >

								  <div class="error-message">Last name contains invalid characters!</div>
								</div>';
						break;
						
					case(isset($_SESSION['lnData']) && $_SESSION['lnData'] !== ""):	//success last name case
						echo '<div class="form-group has-success">
								  <input type="text" name="lastName" class="form-control" id="contact-name" placeholder="Your Last Name" value="'.$_SESSION['lnData'].'" readonly>
								</div>';
						break;
						
					default:	//default view
						echo '<div class="form-group">
								  <input type="text" name="lastName" class="form-control" id="contact-name" placeholder="Your Last Name">
								</div>';
						break;
				}

				//----------Email----------
				switch(true){
					case(isset($_GET['error']) && strstr($_GET['error'], "emNull")):	//empty email case
						echo '<div class="form-group has-error">
								  <input type="text" name="email" class="form-control" id="contact-email" placeholder="Your Email">

								  <div class="error-message">Email cannot be blank!</div>
							   </div>';
						break;
						
					case(isset($_GET['error']) && strstr($_GET['error'], "emInvalid")):	//invalid email case
						echo '<div class="form-group has-error">
								  <input type="text" name="email" class="form-control" id="contact-email" placeholder="Your Email " value="'.$_SESSION['emData'].'">

								  <div class="error-message">Must be a vaild email! E.g. @google.com @yahoo.com</div>
							   </div>';
						break;
						
					case(isset($_SESSION['emData']) && $_SESSION['emData'] !== ""):	//success email case
						echo '<div class="form-group has-success">
								  <input type="text" name="email" class="form-control" id="contact-email" placeholder="Your Email" value="'.$_SESSION['emData'].'" readonly>
								</div>';
						break;
						
					default:	//default view case
						echo '<div class="form-group">
								  <input type="text" name="email" class="form-control" id="contact-email" placeholder="Your Email">
							   </div>';
						break;
				}

				//----------Phone Number----------
				switch(true){
					case(isset($_GET['error']) && strstr($_GET['error'], "phNull")):	//empty phone number case
						echo'<div class="form-group has-error">
								  <input type="text" name="phone" class="form-control" id="contact-subject" placeholder="Phone Number">

								  <div class="error-message">Phone number cannot be blank!</div>
								</div>';
						break;
						
					case(isset($_GET['error']) && strstr($_GET['error'], "phInvalid")):	//invalid phone number case
						echo'<div class="form-group has-error">
								  <input type="text" name="phone" class="form-control" id="contact-subject" placeholder="Phone Number" value="'.$_SESSION['phData'].'">

								  <div class="error-message">Phone number can only contain numbers!</div>
								</div>';
								
						break;
						
					case(isset($_SESSION['phData']) && $_SESSION['phData'] !== ""):	//success phone number case
								echo'<div class="form-group has-success">
									  <input type="text" name="phone" class="form-control" id="contact-subject" placeholder="Phone Number" value="'.$_SESSION['phData'].'" readonly>
									</div>';
						break;
						
					default:	//default view casse
						echo'<div class="form-group">
								  <input type="text" name="phone" class="form-control" id="contact-subject" placeholder="Phone Number">
								</div>';
						break;
						
				}
				
				//----------Password----------
				switch(true){
					case(isset($_GET['error']) && strstr($_GET['error'], "pwNull")):	//empty password case
						echo'<div class="form-group has-error">
								  <input type="text" name="password" class="form-control" id="contact-subject" placeholder="Password">
								  
								  <div class="error-message">Password cannot be blank!</div>
							</div>';
						break;
						
					case(isset($_SESSION['pwData']) && $_SESSION['pwData'] !== ""):	//success password case
						echo'<div class="form-group has-success">
								  <input type="text" name="password" class="form-control" id="contact-subject" placeholder="Password" value="'.$_SESSION['pwData'].'" readonly>
							</div>';
						break;
						
					default:	//default view case
						echo'<div class="form-group">
								  <input type="text" name="password" class="form-control" id="contact-subject" placeholder="Password">
							</div>';
						break;
				}
				
				
				//----------Message----------
				switch(true){
					case(isset($_GET['error']) && strstr($_GET['error'], "msNull")):	//empty message case
						echo '<div class="form-group has-error">
								  <textarea class="form-control" name="message" id="contact-message" placeholder="Your Message" rows="5"></textarea>
								  
								  <div class="error-message">Message cannot be blank!</div>
							</div>';
						break;
						
					case(isset($_SESSION['msData']) && $_SESSION['msData'] !== ""):	//success message case
						echo '<div class="form-group has-success">
								  <textarea class="form-control" name="message" id="contact-message" placeholder="Your Message" rows="5" readonly>'.$_SESSION['msData'].'</textarea>
								  
								  <div class="error-message"></div>
							</div>';
						break;
						
					default:	//default view case
						echo '<div class="form-group">
								  <textarea class="form-control" name="message" id="contact-message" placeholder="Your Message" rows="5"></textarea>
								  <div class="error-message"></div>
								</div>';
						break;
				}
				//-----------------------
						
				
				
						echo '
							<div class="form-send">
							  <input type="submit" name="submit" value="submit" class="btn btn-large btn-primary">
							</div>
						  </form>

						</div>

						<div class="col-lg-6 col-md-6 col-sm-6">
						  <h4 class="title">Contact Details</h4>
						  <p>By not contacting me, you\'re missing out on [REDACTED], C̴̛̙̟̼̖͔̣̱̱̫͎̜̐̇̄͛̒͂̅̇̕h̸̢̫̺̩̫̬͈́̇̿̅̒̂̈̏̂̚͝a̷̡̧̧̲͙̘͎̤͎͓̥̯̠̣͋͜ṓ̸̢͚̪̬̬̟̗̾̏̓͗̒̿̾̆̈́̂̑́s̷̜̲̯̖̠̳͕̣̹̯̯͈͊͋̅̌̽̃͛̔̐͜͝, and good times. Why wait when the sun explodes to try opening your mind to the possibilities? We live <small>in a</small> <sub>SIMULATION</sub> N<i>o</i>t<sup>hỉ̴̥̱͙̐͛n̴̩̿̎̾̌͝͠g</sup> is r<small>ea</small><i><sub>l!</sub></i></p>
						  <ul class="contact_details">
							<li><i class="fa fa-envelope-o"></i> corey.benedicto@my.utsa.edu</li>
							<li><i class="fa fa-phone-square"></i> +1 (123)-456-7890</li>
							<li><i class="fa fa-home"></i> 1 UTSA Circle, San Antonio, TX 78249</li>
						  </ul>
						  <!-- contact_details -->
						</div>

						<div class="clearfix"></div>';
			}
		  	else {
				$errors=""; //error string to contain all errors
				
				//---------------------------------------------------------
				$firstName=$_POST['firstName'];
				$_SESSION['fnData']=$_POST['firstName']; //storing var into sessions super-global
				if($firstName=="")
					$errors.="fnNull";
				else if(!preg_match("/^[a-zA-Z-']+$/", $firstName))
					$errors.="fnInvalid";
					
				//---------------------------------------------------------
				$lastName=$_POST['lastName'];
				$_SESSION['lnData']=$_POST['lastName'];	//storing var into sessions super-global
				if($lastName=="")
					$errors.="lnNull";
				else if(!preg_match("/^[a-zA-Z-']+$/", $lastName))
					$errors.="lnInvalid";
				
				//---------------------------------------------------------
				$email=$_POST['email'];
				$_SESSION['emData']=$_POST['email'];
				if($email=="")
					$errors.="emNull";
				else if(!filter_var($email, FILTER_VALIDATE_EMAIL))
					$errors.="emInvalid";
				
				//---------------------------------------------------------
				$phone=$_POST['phone'];
				$_SESSION['phData']=$_POST['phone'];
				if($phone=="")
					$errors.="phNull";
				else if(!ctype_digit($phone))
					$errors.="phInvalid";
				
				//---------------------------------------------------------
				$password=$_POST['password'];
				$_SESSION['pwData']=$_POST['password'];
				if($password=="")
					$errors.="pwNull";
				
				//---------------------------------------------------------
				$message=$_POST['message'];
				$_SESSION['msData']=$_POST['message'];
				if($message=="")
					$errors.="msNull";
				

				
				
				if($errors!=="")	//an error was found
					redirect("contact.php?error=$errors");	//reloads page with parameters
				else{
					echo '<div class="col-lg-6 col-md-6 col-sm-6">
							  <h4 class="title">Contact Form Details</h4>
							  <p>First Name: '.$firstName.'</p>
							  <p>Last Name: '.$lastName.'</p>
							  <p>Email: '.$email.'</p>
							  <p>Phone Number: '.$phone.'</p>
							  <p>Password: '.$password.'</p>
							  <p>Message: '.$message.'</p>
						  </div>

						  <div class="col-lg-6 col-md-6 col-sm-6">
							<h4 class="title">Form Received</h4>
							<p>Thanks for getting in contact. We\'ll reach out soon!</p>
							<a class="button small" href="contact.php">Fill out another form</a>
						  </div>

						  <div class="clearfix"></div>';	
							
						session_unset();	//clears all var in current session
					}
			}
		  
		  ?>
		  
        <div class="divider" ></div>

        <h4 class="title">Social Media</h4>
        <div class="col-lg-3 col-md-3 col-sm-3">
          <div class="servicebox text-center">
            <div class="service-icon">
              <div class="dm-icon-effect-1" data-effect="slide-bottom">
                <a href="#" class=""> <i class="dm-icon fa fa-facebook fa-3x"></i> </a>
              </div>
              <div class="servicetitle">
                <h4>Facebook</h4>
              </div>
            </div>
            <!-- service-icon -->
          </div>
          <!-- servicebox -->
        </div>
        <!-- large-3 -->

        <div class="col-lg-3 col-md-3 col-sm-3">
          <div class="servicebox text-center">
            <div class="service-icon">
              <div class="dm-icon-effect-1" data-effect="slide-bottom">
                <a href="#" class=""> <i class="dm-icon fa fa-twitter fa-3x"></i> </a>
              </div>
              <div class="servicetitle">
                <h4>Twitter</h4>
              </div>
            </div>
            <!-- service-icon -->
          </div>
          <!-- servicebox -->
        </div>
        <!-- large-3 -->

        <div class="col-lg-3 col-md-3 col-sm-3">
          <div class="servicebox text-center">
            <div class="service-icon">
              <div class="dm-icon-effect-1" data-effect="slide-bottom">
                <a href="#" class=""> <i class="dm-icon fa fa-google-plus fa-3x"></i> </a>
              </div>
              <div class="servicetitle">
                <h4>Google Plus</h4>
              </div>
            </div>
            <!-- service-icon -->
          </div>
          <!-- servicebox -->
        </div>
        <!-- large-3 -->

        <div class="col-lg-3 col-md-3 col-sm-3">
          <div class="servicebox text-center">
            <div class="service-icon">
              <div class="dm-icon-effect-1" data-effect="slide-bottom">
                <a href="#" class=""> <i class="dm-icon fa fa-youtube fa-3x"></i> </a>
              </div>
              <div class="servicetitle">
                <h4>Youtube</h4>
              </div>
            </div>
            <!-- service-icon -->
          </div>
          <!-- servicebox -->
        </div>
        <!-- large-3 -->

      </div>
      <!-- end content -->
    </div>
    <!-- end container -->
  </section>
  <!-- end section -->

  <footer class="footer">
    <div class="container">
      <div class="widget col-lg-3 col-md-3 col-sm-12">
        <h4 class="title">About us</h4>
        <p>Here at Corey Benedicto, we strive to provide quality chaos. Either in HoI4, War Thunder, or Fortnite, if you're having a good time, then Corey will make sure to inconvenience you.</p>
        <a class="button small" href="#">read more</a>
      </div>
      <!-- end widget -->
      <div class="widget col-lg-3 col-md-3 col-sm-12">
        <h4 class="title">Want to kill a God?</h4>
        <ul class="recent_posts">
          <li>
            <a href="home1.html#">
						<img src="https://images.squarespace-cdn.com/content/v1/5f0fbf800a74b243176ec3fa/1598676162311-A7IIIBL34ZTAPLC8E8TO/MW-creature-Dagoth_Ur.jpg" alt="" />Dagoth Ur - Bounty: $17,800,000,000</a>
            <a class="readmore" href="#">read more</a>
          </li>
          <li>
            <a href="home1.html#">
						<img src="https://i.ytimg.com/vi/zyPKV-xOf6M/maxresdefault.jpg" alt="youcantfindme" />Abaloth, Bringer of Chaos - Bounty: <small>Y̴̱̠͙̯̤̠̻̯̩̬̺̰̻̮͗O̴̢̢̜̜̲̖̲̺̤̝̊͌͋͗̇̊̌͛U̸̻̝͚͉̖͔͕͐͐̋̽̄̇̈̓̈̔̏̈́̑͘̚ ̶̧̢͔͇̬̼̈́͒̍̀͋̓̏̐͛̚͘C̶̖̲͑̀̐̅̊̒͠Ā̷̛͎̙̖̗̘̻̺͇͇̞̹̦̥̀̒͒́̂Ņ̴̺̗̠͖̻̯̅͠ͅ'̷̧͕̩̤̥͇̪͙̫̽̊ͅT̷̢̧̢̰͖͈̘̲̣̠̖̟̜̙̒̓̐̂̈̑̑͘͝ ̷̡̧̙̲̰̮̗̘̪͕̔̀̄K̷̛͍͎̘͔̗̝̹̥̓̀̐͒̃I̶̧̩̹̭̝͙̠͓̣̰̺̳̳͒̈̿̔͛̅̀͠͝ͅL̸̡͍̥̺̗͈̻̪̅͒͐͋L̷̪̜̙̙̹͚̰͔̍̃̌͐͑͂̄̓̄͘̕͠ ̵̢̛͊͌͋̈̀͆͊́͘͝M̶̢͖̥͎͙̯̤̫̀͆̽́̉͂͗́̾̈́E̶̩͎̖̟̯̓̑͛̒̒̍̄͌̿͘͝ͅ</small></a>
            <a class="readmore" href="#">read more</a>
          </li>
        </ul>
        <!-- recent posts -->
      </div>
      <!-- end widget -->
      <div class="widget col-lg-3 col-md-3 col-sm-12">
        <h4 class="title">Get In Touch</h4>
        <ul class="contact_details">
          <li><i class="fa fa-envelope-o"></i> corey.benedicto@my.utsa.edu</li>
          <li><i class="fa fa-phone-square"></i> +1 (123)-456-7890</li>
          <li><i class="fa fa-home"></i> 1 UTSA Circle, San Antonio, TX 78249</li>
          <li><a href="#"><i class="fa fa-map-marker"></i> View large map</a></li>
        </ul>
        <!-- contact_details -->
      </div>
      <!-- end widget -->
      <div class="widget col-lg-3 col-md-3 col-sm-12">
        <h4 class="title">Folks who've taken the plunge</h4>
        <ul class="flickr">
          <li><a href="#"><img alt="" src="assets/img/flickr_01.jpg"></a></li>
          <li><a href="#"><img alt="" src="assets/img/flickr_02.jpg"></a></li>
          <li><a href="#"><img alt="" src="assets/img/flickr_03.jpg"></a></li>
          <li><a href="#"><img alt="" src="assets/img/flickr_04.jpg"></a></li>
          <li><a href="#"><img alt="" src="assets/img/flickr_05.jpg"></a></li>
          <li><a href="#"><img alt="" src="assets/img/flickr_06.jpg"></a></li>
          <li><a href="#"><img alt="" src="assets/img/flickr_07.jpg"></a></li>
          <li><a href="#"><img alt="" src="assets/img/flickr_08.jpg"></a></li>
        </ul>
      </div>
      <!-- end widget -->
    </div>
    <!-- end container -->

    <div class="copyrights">
      <div class="container">
        <div class="col-lg-6 col-md-6 col-sm-12 columns footer-left">
          <p>Copyright © 2014 - All rights reserved.</p>
          <div class="credits">
            <!--
              You are NOT allowed to delete the credit link to TemplateMag with free version.
              You can delete the credit link only if you bought the pro version.
              Buy the pro version with working PHP/AJAX contact form: https://templatemag.com/maxibiz-bootstrap-business-template/
              Licensing information: https://templatemag.com/license/
            -->
            Created with MaxiBiz template by <a href="https://templatemag.com/">TemplateMag</a>
          </div>
        </div>
        <!-- end widget -->
        <div class="col-lg-6 col-md-6 col-sm-12 columns text-right">
          <div class="footer-menu right">
            <ul class="menu">
              <li><a href="index.html">Home</a></li>
              <li><a href="about.html">About</a></li>
              <li><a href="#">Sitemap</a></li>
              <li><a href="#">Site Terms</a></li>
              <li><a href="contact">Contact</a></li>
            </ul>
          </div>
        </div>
        <!-- end large-6 -->
      </div>
      <!-- end container -->
    </div>
    <!-- end copyrights -->
  </footer>
  <!-- end footer -->
  <div class="dmtop">Scroll to Top</div>

  <!-- JavaScript Libraries -->
	
  <script src="lib/jquery/jquery.min.js"></script>
  <script src="lib/bootstrap/js/bootstrap.min.js"></script>
  <script src="lib/prettyphoto/js/prettyphoto.js"></script>
  <script src="lib/isotope/isotope.min.js"></script>
  <script src="lib/hover/hoverdir.js"></script>
  <script src="lib/hover/hoverex.min.js"></script>
  <script src="lib/unveil-effects/unveil-effects.js"></script>
  <script src="lib/owl-carousel/owl-carousel.js"></script>
  <script src="lib/jetmenu/jetmenu.js"></script>
  <script src="lib/animate-enhanced/animate-enhanced.min.js"></script>
  <script src="lib/easypiechart/easypiechart.min.js"></script>

  <!-- Template Main Javascript File -->
  <script src="js/main.js"></script>

</body>
</html>