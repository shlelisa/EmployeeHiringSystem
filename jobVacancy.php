<?php  include('header.php');?>
<style>

a:hover{
	
	color:black;
}

</style>
    <!-- ====== Page Header ====== --> 
    <div class="page-header default-template-gradient">
        <div class="container">
            <div class="row">
                <div class="col-md-12">                
                    <h2 class="page-title">Vacant Position</h2>
                    <p class="page-description">All Job Vacancy List</p>        
                </div><!-- /.col-md-12 -->
            </div><!-- /.row-->
        </div><!-- /.container-fluid -->           
    </div><!-- /.page-header -->
	
	

					<?php
												include"connection.php";
												
												$todayDate=date("Y-m-d H:i");
												
                        $sql = mysqli_query($conn, "SELECT * FROM job 
                            WHERE college='approved' 
                            AND academic='approved' 
                            AND hrm_manager='approved' 
                            AND status='posted' 
                            AND posted_date <= '$todayDate'
                            AND expired_date >= '$todayDate' 
                            ORDER BY job_id DESC");
							
						
 
							
						$rowExist=mysqli_num_rows($sql);
						if($rowExist>0){
			
				for($i=0; $row=mysqli_fetch_array($sql); $i++){   

               ?>   
                              		<a href="VacantJob-single.php?job_id=<?php echo $row['job_id']; ?>">			
									<div style="border-radius:10px;padding:10px 10px; margin: 10px 10px; background-color:white" class='col-md-4 col-sm-6 col-xs-6'>
				 
				
                                        
											
											 <h4>Job Title: <?php echo $row['job_title']; ?></h4>
											 
                                             <p><b>Job Description</b> <br/> <?php echo substr($row['job_description'], 0, 50); ?>...</p>
 
                                         
										 
                                     </div>
									</a>
									  <?php } }else{?>


                                            <h1> No vacant position is posted Yet! </h1>


									  <?php } ?>
									  <br/>
									  <br/> <br/> <br/> <br/> <br/> <br/> 
	<?php  include('footer.php');?>
								


