<?php
$page=$_GET['page'];

//could use switch or array look up

switch($page){
	case "school":
		echo '<li><a href="index.php?page=home">Home</a></li>
				<li class="active"><a href="index.php?page=school">School</a></li>
				<li><a href="index.php?page=games">Games</a></li>
				<li><a href="index.php?page=hobbies">Hobbies</a></li>
				<li><a href="index.php?page=contact">Contact</a></li>
				<li><a href="index.php?page=results">Results</a></li>';
		break;
	case "games":
		echo '<li><a href="index.php?page=home">Home</a></li>
				<li><a href="index.php?page=school">School</a></li>
				<li class="active"><a href="index.php?page=games">Games</a></li>
				<li><a href="index.php?page=hobbies">Hobbies</a></li>
				<li><a href="index.php?page=contact">Contact</a></li>
				<li><a href="index.php?page=results">Results</a></li>';
		break;
	case "hobbies":
		echo '<li><a href="index.php?page=home">Home</a></li>
				<li><a href="index.php?page=school">School</a></li>
				<li><a href="index.php?page=games">Games</a></li>
				<li class="active"><a href="index.php?page=hobbies">Hobbies</a></li>
				<li><a href="index.php?page=contact">Contact</a></li>
				<li><a href="index.php?page=results">Results</a></li>';
		break;
	case "contact":
		echo '<li><a href="index.php?page=home">Home</a></li>
				<li><a href="index.php?page=school">School</a></li>
				<li><a href="index.php?page=games">Games</a></li>
				<li><a href="index.php?page=hobbies">Hobbies</a></li>
				<li class="active"><a href="index.php?page=contact">Contact</a></li>
				<li><a href="index.php?page=results">Results</a></li>';
		break;
	case "results":
		echo '<li><a href="index.php?page=home">Home</a></li>
				<li><a href="index.php?page=school">School</a></li>
				<li><a href="index.php?page=games">Games</a></li>
				<li><a href="index.php?page=hobbies">Hobbies</a></li>
				<li><a href="index.php?page=contact">Contact</a></li>
				<li class="active"><a href="index.php?page=results">Results</a></li>';
		break;
	default:	//home page
		echo '<li class="active"><a href="index.php?page=home">Home</a></li>
				<li><a href="index.php?page=school">School</a></li>
				<li><a href="index.php?page=games">Games</a></li>
				<li><a href="index.php?page=hobbies">Hobbies</a></li>
				<li><a href="index.php?page=contact">Contact</a></li>
				<li><a href="index.php?page=results">Results</a></li>';
		break;
}

?>