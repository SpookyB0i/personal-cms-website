<head>
	<script src="assets/js/jquery-3.5.1.js"></script>
</head>

<div class="panel panel-default">
	<div class="panel-heading">Database Entries</div>
	<div class="panel-body">
		<div class="table-responsive">
			<table class="table table-striped">
				<thead>
					<tr>
						<th>First Name</th><th>Last name</th><th>Email</th><th>Phone Number</th><th>Message</th>
					</tr>
				</thead>
				<tbody id="results">

				</tbody>
			</table>
		</div>
	</div>
</div>

<script>
	function refresh_data(){
		$.ajax({
			type: 'get', 
			url: 'query_contacts.php',
			success: function(data){
				$('#results').html(data);	//document.getElementById('results').innterHTML=data;
			}
		});
	}
	
	setInterval(function(){refresh_data();}, 500);
</script>
