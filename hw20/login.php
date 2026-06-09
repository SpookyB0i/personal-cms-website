<?php
session_start();

echo '
  <section class="post-wrapper-top">
    <div class="container">
      <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
        <ul class="breadcrumb">
          <li><a href="index.php?page=home">Home</a></li>
          <li>Login</li>
        </ul>
        <h2>Login page</h2>
      </div>

    </div>
  </section>
  <!-- end post-wrapper-top -->';

echo '<section class="section1">
		<div class="container clearfix">
			<div class="content col-lg-12 col-md-12 col-sm-12 clearfix">';

if(!isset($_POST['submit'])){

	echo '<div class="col-lg-6 col-md-6 col-sm-6">
			<h4 class="title">Login</h4>
			  <div id="message"></div>';

	echo '<form method="post" action"">';
	
	//----------Username----------
	switch(true){
			case(isset($_GET['error']) && strstr($_GET['error'], "userNull")):
				echo'<div class="form-group has-error">
					  <input type="text" name="username" class="form-control" id="contact-subject" placeholder="Username">
					  
					  <div class="error-message">Username cannot be blank!</div>
					 </div>';
			break;
			
			default:	//default view
				echo '<div class="form-group">
						  <input type="text" name="username" class="form-control" id="contact-name" placeholder="Username">
						</div>';
				break;
	}

	//----------Password----------
	switch(true){
			case(isset($_GET['error']) && strstr($_GET['error'], "passNull")):
						echo'<div class="form-group has-error">
							  <input type="password" name="password" class="form-control" id="contact-subject" placeholder="Password">

							  <div class="error-message">Password cannot be blank!</div>
							 </div>';
					break;

					default:	//default view
						echo '<div class="form-group">
								  <input type="password" name="password" class="form-control" id="contact-name" placeholder="Password">
								</div>';
						break;
	}

	//----------Submit Button----------
	echo '<div class="form-send">
			  <input type="submit" name="submit" value="submit" class="btn btn-large btn-primary">
			</div>
	  </form>';
	
	
	

}
else{
	$errors="";
	
	$username=$_POST['username'];
	$_SESSION['userData']=$_POST['username'];
	if($username=="")
		$errors.="userNull";
	
	$password=$_POST['password'];
	$_SESSION['passData']=$_POST['password'];
	if($password=="")
		$errors.="passNull";
	
	if($errors!=="")
		redirect("index.php?page=login&error=$errors");
	else
	{
		$salt="CS4413SP26";
		$hash=hash('sha256', $password.$salt);
		
		$dblink=db_connect("admin");
		
		$username = $dblink -> real_escape_string($_POST['username']);
		$password = $dblink -> real_escape_string($_POST['password']);
		
		$sql="Select `auto_id` from `accounts` where `logon`='$hash' and `username`='$username'";

		$result=$dblink->query($sql) or
			die("Something went wrong with $sql".$dblink->error);

		if($result->num_rows<=0)	//did not get a match
			redirect("index.php?page=login&errMsg=InvalidAcctInfo");
		else
		{
			$salt=microtime();
			$sid=hash('sha256', $salt.$password);

			$sql="Update `accounts` set `sid`='$sid' where `logon`='$hash' and `username`='$username'";

			$dblink->query($sql) or
				die("Something went wrong with $sql".$dblink->error);

				
			redirect("index.php?page=results&sid=$sid");
		}
	}
}

echo '</div>';

	switch(true){
		case(isset($_GET['msg']) && strstr($_GET['msg'], "AccountCreated")):
			echo '<div class="col-lg-6 col-md-6 col-sm-6">
				  	<h4 class="title">Success!</h4>
					  <h3 style="color: green">Your Account Was Created!</h3>
					  <!-- contact_details -->
					</div>

				   <div class="clearfix"></div>';
			break;

		case(isset($_GET['errMsg']) && strstr($_GET['errMsg'], "InvalidAcctInfo")):
			echo '<div class="col-lg-6 col-md-6 col-sm-6">
				  	<h4 class="title">Error!</h4>
					  <h3 style="color: red">Username or Password is incorrect!</h3>
					  <!-- contact_details -->
					</div>

				   <div class="clearfix"></div>';
			break;
	}

echo '</div>';
echo '</section>';
?>