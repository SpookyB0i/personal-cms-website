<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>PHP Test Variables</title>
</head>

<body>
	<?php
		$var="wednesday";
		echo 'My variable value is: '.ucfirst($var); #upper-case-first(variable)
	
		echo '<br>';
	
		$temp=ucfirst($var);	#wasteful on memory and processing power
		echo "My varibale value is: $temp";	#Has to be double quotes

	?>
</body>
</html>