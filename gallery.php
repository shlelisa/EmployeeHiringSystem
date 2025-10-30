<?php  include('header.php'); ?>



<h1 style="color:green; font-size:30px; font-weight:bold; text-align:center;">All Our Employee Photo Gallery</h>
    <!-- ====== Gallery Area ====== --> 
    <div class="gallery-area">
        <div class="container-fluid">
            <div class="container-large-device">
                <div class="row">
                    <div class="col-md-13">
                        <div class="gallery-left-content">
                            <div class="row">
							
								<?php
								include("connection.php");
				$sql=mysqli_query($conn,"SELECT * FROM employee ORDER BY id DESC");
				
				for($i=0; $row=mysqli_fetch_array($sql); $i++){   
               ?>
			
							
                                <div class="col-md-4 col-sm-6 col-xs-6">
                                    <a class="image-pop-up" style="width:100px; height:50px" href="userPhoto/<?php echo $row['photo']; ?>">
                                    <?php if($row['photo']==""){ ?><?php } else {?>
                                  <p style="color:black; width:450px; border-radius:15px;height:500px; background-image: url('userPhoto/<?php echo htmlentities($row['photo']); ?>'); background-size: cover; background-position: center;"><?php echo $row['role']; ?></p>


                                   <?php } ?>
                                    </a>
                                </div><!-- /.col-md-4 -->
									<?php } ?>
							
								
								
                            </div><!-- /.row -->
                        </div><!-- /.left-content -->
                    </div><!-- /.col-md-7 -->
                  
                </div><!-- /.row -->
            </div><!-- /.container-large-device  -->
        </div><!-- /.container-fluid-->
    </div><!-- /.gallery-area -->

<?php  include('footer.php'); ?>