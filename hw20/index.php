<?php
	include("functions.php");

	if(!isset($_GET['page']))
		$page="home";
	else
		$page=$_GET['page'];
?>

<!doctype html>
<html>
<head>
<meta charset="utf-8">
	
<title>
<?php
	$page=$_GET['page'];
	echo "Corey's ".ucfirst($page)." Page";
?>
</title>
	
	 <!-- Favicons -->
  <link href="assets/img/favicon.png" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link href="assets/https://fonts.googleapis.com/css?family=Ruda:400,900,700" rel="stylesheet">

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
            <a href="index.php" title="">
              <h4>MAXI<span>BIZ</span></h4>
            </a>
          </div>
        </div>
        <!-- title area -->
        <div class="col-lg-9 col-md-12 col-sm-12">
          <div id="nav" class="right">
            <div class="container clearfix">
              <ul id="jetmenu" class="jetmenu blue">
                <?php
				  include("navigation.php");
				  ?>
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

  <?php
	$dblink=db_connect("cms");
	$sql="Select * from `pages` where `location`='$page'";
	$results=$dblink->query($sql) or
		die("Something went wrong with $sql<br>".$dblink->error);
		
	$data=$results->fetch_array(MYSQLI_ASSOC);
	if(str_contains($data['data'], '<?php'))
		eval('?>'.$data['data']);
	else
		echo $data['data'];
  ?>

  <section class="section3">
    <div class="container withpadding">
      <div class="message">
        <div class="col-lg-9 col-md-9 col-sm-9">
          <h3>Want to go look more like</h3>
          <p>Has you really been far? Even as decided to use? Even to go look more like? Call 985-655-2500. Go further and even more decided to use. You can really be far as decided twice as much to use and go wish for it. When you decide far even wants to use and go want, then get really far even as decided to use and look more like and go after. It's just common sense!</p>
        </div>
        <div class="col-lg-3 col-md-3 col-sm-12">
          <a class="dmbutton button large pull-right" href="https://www.youtube.com/watch?v=wqTpHhaKtL8" target="_blank"><i class="fa fa-download"></i> APPLY TODAY</a>
        </div>
      </div>
      <!-- end message -->
    </div>
    <!-- end container -->
  </section>
  <!-- end section3 -->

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
              <li><a href="index.php?page=home">Home</a></li>
              <li><a href="#">Sitemap</a></li>
              <li><a href="#">Site Terms</a></li>
              <li><a href="index.php?page=contact">Contact</a></li>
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
  <script src="assets/lib/jquery/jquery.min.js"></script>
  <script src="assets/lib/bootstrap/js/bootstrap.min.js"></script>
  <script src="assets/lib/php-mail-form/validate.js"></script>
  <script src="assets/lib/prettyphoto/js/prettyphoto.js"></script>
  <script src="assets/lib/isotope/isotope.min.js"></script>
  <script src="assets/lib/hover/hoverdir.js"></script>
  <script src="assets/lib/hover/hoverex.min.js"></script>
  <script src="assets/lib/unveil-effects/unveil-effects.js"></script>
  <script src="assets/lib/owl-carousel/owl-carousel.js"></script>
  <script src="assets/lib/jetmenu/jetmenu.js"></script>
  <script src="assets/lib/animate-enhanced/animate-enhanced.min.js"></script>
  <script src="assets/lib/jigowatt/jigowatt.js"></script>
  <script src="assets/lib/easypiechart/easypiechart.min.js"></script>
  <script src="assets/js/jquery-3.5.1.js"></script>

  <!-- Template Main Javascript File -->
  <script src="assets/js/main.js"></script>

</body>
</html>
