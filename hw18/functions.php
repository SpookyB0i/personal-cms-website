<?php

function redirect($url)
{
	?>

	<script type="text/javascript">
		document.location.href="<?php echo $url;?>"
	</script>

	<?php
	 die;
}

function db_connect($db){
	//Define credentials
	$un="webuser";
	$pw="WinB4QdOU*Etb[_K";
	$hostname="localhost";
	$db="contact_data";

	//Initialize Connection to DB
	$dblink=new mysqli($hostname, $un, $pw, $db);	//odbc string

	if($dblink->connect_error)
		die("<h2>Connection failed: ".$dblink->connect_error."</h2>");
	
	return $dblink;
}

?>