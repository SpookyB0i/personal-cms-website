<?php

	if(!isset($_GET['sid']))
		redirect("index.php?page=login&errMsg=InvalidSid");
	else
	{
		$sid=$_GET['sid'];
		$dblink=db_connect("admin");
		$sql="Select `auto_id` from `accounts` where `sid`='$sid'";
		$result=$dblink->query($sql) or
			die("Something went wrong with $sql".$dblink->error);
		
		if($result->num_rows<=0)	//no valid/current sid found
			redirect("index.php?page=login&errMsg=InvlidSid");
		else
		{
			?>

  <section class="post-wrapper-top">
    <div class="container">
      <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
        <ul class="breadcrumb">
          <li><a href="index.php?page=home">Home</a></li>
          <li>Results</li>
        </ul>
        <h2>Database Entries</h2>
      </div>

    </div>
  </section>
  <!-- end post-wrapper-top -->

<div class="panel panel-default">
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
	
	setInterval(function(){refresh_data();}, 1000);
</script>
<?php
		}
	}
?>