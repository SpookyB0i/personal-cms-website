<?php
	include("functions.php");

	$dblink=db_connect("contact_data");
	$sql="Select `firstName`, `lastName`, `email`, `phone`, `message` from `contact_info`";
	$results=$dblink->query($sql) or 
		die("something went wrong with $sql".$dblink->error);

	while($data=$results->fetch_array(MYSQLI_ASSOC))
	{
		echo '<tr>';
		echo '<td>'.$data['firstName'].'</td>';
		echo '<td>'.$data['lastName'].'</td>';
		echo '<td>'.$data['email'].'</td>';
		echo '<td>'.$data['phone'].'</td>';
		echo '<td>'.$data['message'].'</td>';
		echo '</tr>';
	}
?>