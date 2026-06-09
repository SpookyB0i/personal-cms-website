<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Contact PHP</title>
	<link rel="stylesheet" href="assets/css/bootstrap.min.css">
</head>

<body>
	<div id="page">
		<h1>Contact Form</h1>
		<h2>Please fill out the following form:</h2>
		
		<form method="get" action="results.php">
			<div class="form-group">
				<label class="control-label">First Name:</label>
				<input type="text" class="form-control" name="firstname">
				<span id="UNfeedback" class="help-block"></span>
			</div>
			
			<div class="form-group">
				<label class="control-label">Last Name:</label>
				<input type="text" class="form-control" name="lastname">
				<span id="UNfeedback" class="help-block"></span>
			</div>
			
			<div class="form-group">
				<label class="control-label">Email:</label>
				<input type="text" class="form-control" name="email">
				<span id="UNfeedback" class="help-block"></span>
			</div>
			
			<div class="form-group">
				<label class="control-label">Create Username:</label>
				<input type="text" class="form-control" name="username">
				<span id="UNfeedback" class="help-block"></span>
			</div>
			
			<div class="form-group">
				<label class="control-label" for="inputSuccess1">Create Password:</label>
				<input type="text" class="form-control" name="password" aria-describedby="helpBlock2">
				<span id="UNfeedback" class="help-block"></span>
			</div>
			
			 <input class="btn btn-success" type="submit" name="submit" value="submit">

		</form>
	</div>
</body>
</html>