<?php
session_start();
include("functions.php");
?>
<!doctype html>

  <section class="section1">
    <div class="container clearfix">
      <div class="content col-lg-12 col-md-12 col-sm-12 clearfix">
        
		  <?php
		  	if(!isset($_POST['submit'])){
				echo '<div class="col-lg-6 col-md-6 col-sm-6">
						  <h4 class="title">Contact Form</h4>
						  <div id="message"></div>

						  <form action="index.php?page=contact" method="POST">';
				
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
					redirect("index.php?page=contact&error=$errors");	//reloads page with parameters
				else{
					
					//Define credentials
					$un="webuser";
					$pw="WinB4QdOU*Etb[_K";
					$hostname="localhost";
					$db="contact_data";
				
					//Debugging (could also view in terminal: tail -f /var/log/nginx/error.log)
					//ini_set('display_errors', 1);
					//ini_set('display_startup_errors', 1);
					//error_reporting(E_ALL);
					
					//Initialize Connection to DB
					$dblink=new mysqli($hostname, $un, $pw, $db);	//odbc string
					
					if($dblink->connect_error)
						die("<h2>Connection failed: ".$dblink->connect_error."</h2>");
					
					//Escaping strings
					$firstName = $dblink -> real_escape_string($_POST['firstName']);
					$lastName = $dblink -> real_escape_string($_POST['lastName']);
					$email = $dblink -> real_escape_string($_POST['email']);
					$phone = $dblink -> real_escape_string($_POST['phone']);
					$password = $dblink -> real_escape_string($_POST['password']);
					$message = $dblink -> real_escape_string($_POST['message']);
					
					$sql="Insert into `contact_info` 
					(`firstName`, `lastName`, `email`, `phone`, `password`, `message`) 
					values 
					('$firstName', '$lastName', '$email', '$phone', '$password', '$message')";
					
					$dblink->query($sql) or
						die("<h2>Something went wrong with: $sql</h2><p>".$dblink->error."</p>");	//would never do this in the real world
				
					echo '<h2>Data successfully sent to the database!</h2>
					
						<div class="col-lg-6 col-md-6 col-sm-6">
								<h4 class="title">Form Received</h4>
								<p>Thanks for getting in contact. We\'ll reach out soon!</p>
								<a class="button small" href="index.php?page=contact">Fill out another form</a>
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
