 
 	<?php  
	include"connection.php";
	
$job_id = "";

// Check if 'job_id' is set in the URL query string
if (!isset($_GET['job_id'])) {
    // Redirect to jobVacancy.php if 'job_id' is not set
    header("Location: jobVacancy.php");
    exit(); // Ensure the script stops executing after the redirect
} else {
    // Assign and sanitize the value of 'job_id' from the query string to the $job_id variable
    $job_id = filter_input(INPUT_GET, 'job_id', FILTER_SANITIZE_NUMBER_INT);
}
	
	
	
	
	
	include('header.php'); 
	
?>





<meta http-equiv="content-type" content="text/html;charset=utf-8" />


<body>
    

   
    <!-- ====== Header Overlay Content ====== -->
    <div class="header-overlay-content">
      

    <!-- ====== Page Header ====== --> 
    <div class="page-header default-template-gradient">
        <div class="container">
            <div class="row">
                <div class="col-md-12">                
                    <h2 class="page-title">Job Vacancy</h2>
                    <p class="page-description">More Details About Vacancy Job</p>        
                </div><!-- /.col-md-12 -->
            </div><!-- /.row-->
        </div><!-- /.container-fluid -->           
    </div><!-- /.page-header -->

   

	<!-- ====== Apartments-Single-Area ======= --> 
	<div class="apartment-single-area">
	  	<div class="container">
		  	<div class="row">
			    <div class="col-md-8">

<?php 


$query=mysqli_query($conn,"select * from job where job_id = '".$_GET['job_id']."'");


$row=mysqli_fetch_assoc($query);

 ?>
    				<div class="family-apartment-content mobile-extend">
                        <div class="tb">
                            <div class="tb-cell">
        					   <h2 class="apartment-title">Job Title : <?php echo $row['job_title']; ?> </h2>
                           <br>
                           
							  <p><b>Job Description</b> <br> <?php echo $row['job_description']; ?> </p>
                            </div><!-- /.tb-cell -->
                        </div><!-- /.tb -->
    					<div class="property-details">
    						<h3>Requirement Details-</h3>
    						<ul>
    						<!--	<li><span>Job Requirement :</span> <?php #echo $row['job_requirement']; ?></li>-->
    							<li><span>Position :</span> <?php echo $row['position']; ?></li>
								<li><span>Job Time :</span> <?php echo $row['job_time']; ?> </li>
								<li><span>Job Type :</span> <?php echo $row['job_type']; ?> </li>
								<li><span>Place of Work :</span> <?php echo $row['place_of_work']; ?> </li>
								<li><span>Education Level :</span> <?php 
								if($row['education_level']==1){echo "HighSchool Diploma";}
								else if($row['education_level']==2){echo "Associate Degree";}
								else if($row['education_level']==3){echo "Bachelor's Degree";}
								else if($row['education_level']==4){echo "Masters Degree";}
								else{echo "Doctorate(Ph.D)";}; 
								?> 
								</li>
								<li><span>Experience :</span> <?php echo $row['experience']; ?> </li>
								<li><span>Salary Details :</span> <?php echo $row['salary_details']; ?> </li>
								<li><span>Started Date :</span> <?php echo $row['posted_date']; ?> </li>
								<li><span>Expired Date :</span> <?php echo $row['expired_date']; ?> </li>
								
    						</ul>
    					</div><!-- /.Property -->
						
        								<div style="align-items:center">
                                            
        									
        									   
											   <h2 style="text-align:center; background-color:green; color:white; border-radius:10px; width:200px" class="form-title"><a href="applyJob.php?job_id=<?php echo $row['job_id']; ?>" >APPLY</a></h2>
						
        									
        								</div><!-- /.form-content -->
    				</div><!-- /.family-apartment-content -->
					
<?php ?>
			    </div> <!-- /.col-md-8 -->






    			
        					
		  	</div> <!-- /.row -->
	  	</div> <!-- /.container -->
  	</div> <!-- /.appartment-single-area -->
	

   <?php include('footer.php'); ?>
	<!-- All The JS Files
	================================================== --> 
	<script src="assets/js/vendor/jquery-1.12.4.min.js"></script>
	<script src="assets/js/plugins.js"></script>
	<script src="assets/js/main.js"></script> <!-- main-js -->
</body>

