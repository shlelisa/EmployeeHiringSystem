<?php include("adminHeader.php"); ?>
<html>
<head>
	<meta content='width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0, shrink-to-fit=no' name='viewport' />
</head>
	<body style="background-color:white;width:cover;">
	<br><br><br><br>
	
      <div style="background-color:white;margin-left:300px;padding:50px;margin-right:30px;margin-top:30px"class="card-box mb-20">
	  
	  
	 <?php
    include "connection.php";
    $sql = mysqli_query($conn, "select * from feedback where see='no' ORDER BY id ASC");
	$numRows=mysqli_num_rows($sql);
	if($numRows>0){
    while ($row = mysqli_fetch_array($sql))
    { ?>
								
								
									<div class="notif-center">
										<a href="feedback.php?notification=<?php echo $row['id'];?>">											 
											<div class="notif-content">
												<span class="block">												    
													<i class="fa fa-comments-o" aria-hidden="true"></i> <?php echo "New feedback/question is rised: ".$row['subject'];  ?>
												</span>
											</div>
										</a>
									</div>
								
								<?php }}else{
									echo "No new Feedback";
								} ?>
	
							


	  
	  </div>
	  </body>


</html>

	<script src="vendors/scripts/core.js"></script>
	<script src="vendors/scripts/script.min.js"></script>
	<script src="vendors/scripts/process.js"></script>
	<script src="vendors/scripts/layout-settings.js"></script>
<?php include("adminfooter.php"); ?>
