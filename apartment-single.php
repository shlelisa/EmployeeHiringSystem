 
 	<?php  
	include('header.php'); 
	include_once"connection.php";


	
	$message="";
	$mess="";
	$photo="";
	$username="";
	if(isset($_POST['booking'])){
		if($_SESSION['alogin']==""){
			echo'<script type="text/javascript">window.location="login.php?page=apartment-single"; </script>';
	}else{
			$startDate=mysqli_real_escape_string($conn,$_POST['startDate']);
			$endDate=mysqli_real_escape_string($conn,$_POST['endDate']);
			$address=mysqli_real_escape_string($conn,$_POST['address']);
			
			$fullname=mysqli_real_escape_string($conn,$_POST['fullname']);
			$phonenumber=mysqli_real_escape_string($conn,$_POST['phonenumber']);
			$email=mysqli_real_escape_string($conn,$_POST['email']);
			$familymember=mysqli_real_escape_string($conn,$_POST['familymember']);
			$children=mysqli_real_escape_string($conn,$_POST['children']);
			$yourmessage=mysqli_real_escape_string($conn,$_POST['yourmessage']);
			$identityCard=$_FILES['identityCard']['name'];
			move_uploaded_file($_FILES["identityCard"]["tmp_name"],"RentHomePhoto/".$_FILES["identityCard"]["name"]);
			
			$selectQuery=mysqli_query($conn,"SELECT * FROM rent_home WHERE job_id='".$_GET['job_id']."'");
			$row=mysqli_fetch_array($selectQuery);
			$category=$row['category'];
			$house_id=$row['job_id'];
			$price=$row['rent'];
			$rentingMethod=$row['rentingMethod'];
			
			
			$id=$_SESSION['alogin'];
			$selectq=mysqli_query($conn,"SELECT * FROM new_user WHERE user_id='$id'");
			while($data=mysqli_fetch_array($selectq)){
			$photo=$data['photo'];
			$username=$data['username'];
			if(empty($photo)){
				$photo="noimage.png";
			}
			}
			$query="INSERT INTO booked_home(id,fullname,phone,email,family_member,children,address,category,price,house_id,payment,start_date,end_date,message,photo,identityCard,status,username,rentingMethod,see)
			VALUES('$house_id','$fullname','$phonenumber','$email','$familymember','$children','$address','$category','$price','$house_id','0','$startDate','$endDate','$yourmessage','$photo','$identityCard','booked','$username','$rentingMethod','no')";
			$runquery=mysqli_query($conn,$query);
			if($runquery){
				$mess="please pay the payment go to your info!";
				echo'<script type="text/javascript">window.location="profile.php?payMessage=make your payment"; </script>';
				
			}else{
				$message=" ".mysqli_error();
			}
	    }		
	 }
	
	?>

<meta http-equiv="content-type" content="text/html;charset=utf-8" />


<body>
    

   
    <!-- ====== Header Overlay Content ====== -->
    <div class="header-overlay-content">
        <!-- overlay-menu-item -->
        <div class="overlay overlay-hugeinc gradient-transparent overlay-menu-item">
            <button type="button" class="overlay-close">Close</button>
           
          
        </div> <!-- /.overlay-menu-item -->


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

<?php $query=mysqli_query($conn,"select * from job where job_id = '".$_GET['job_id']."'");
$cnt=1;
while($row=mysqli_fetch_array($query))
{ ?>
    				<div class="family-apartment-content mobile-extend">
                        <div class="tb">
                            <div class="tb-cell">
        					   <h3 class="apartment-title"><?php echo $row['title']; ?> </h3>
                            </div><!-- /.tb-cell -->
                            <div class="tb-cell">
							  <p class="apartment-title"><?php echo $row['job_description']; ?> </p>
                            </div><!-- /.tb-cell -->
                        </div><!-- /.tb -->
    					
    					<p ><?php echo $row['about_home']; ?></p>
    					<div class="price-details">
    						<h3>Price Details-</h3>
    						<ul>
    							<li><span>Rent/<?php echo $row['rentingMethod'];?> : </span> <?php echo $row['rent']; ?></li>
    							<li><span>Security Deposit :</span> <?php echo $row['start_date']; ?> to <?php echo $row['end_date']; ?></li>
    							<li><span>Flat Release Policy :</span> 3 months earlier notice required</li>
    						</ul>
    					</div><!-- /.price -->

    					<div class="property-details">
    						<h3>Property Details-</h3>
    						<ul>
    							<li><span>Address :</span> <?php echo $row['home_location']; ?></li>
    							<li><span>Area :</span> <?php echo $row['size']; ?></li>
								<li><span>Additional Facilities :</span> <?php echo $row['additional_facility']; ?> </li>
    						</ul>
    					</div><!-- /.Property -->
    					
    					
    				</div><!-- /.family-apartment-content -->
					
<?php } ?>
                    <div class="hidden-md hidden-lg text-center extend-btn">
                        <span class="extend-icon">
                            <i class="fa fa-angle-down"></i>
                        </span>
                    </div>
			    </div> <!-- /.col-md-8 -->






    			<div class="col-md-4">
                    <div class="apartment-sidebar">                    
        				<div class="widget_rental_search clerafix">					
        					<div class="form-border gradient-border">
        						<form method="post" enctype="multipart/form-data" class="advance_search_query booking-form">
        							<div class="form-bg seven">
        								<div class="form-content">
                                            <h2 class="form-title">Book This Apartment</h2>
        									<div class="form-group">
        									   
											   
						
        									</div><!-- /.form-group -->
        									
        								</div><!-- /.form-content -->
        							</div><!-- /.form-bg -->
        						</form> <!-- /.advance_search_query -->
        					</div><!-- /.form-border -->
        				</div><!-- /.widget_rental_search -->
                    </div><!-- /.apartment-sidebar -->
    			</div> <!-- .col-md-4 -->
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

