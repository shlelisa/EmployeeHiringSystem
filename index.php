
<html class="no-js" lang="en">
<meta http-equiv="content-type" content="text/html;charset=utf-8" />
<?php include('header.php');  ?>
<body>


   
	    <div class="header-overlay-content">
        <!-- overlay-menu-item -->
        <div class="overlay overlay-hugeinc gradient-transparent overlay-menu-item">
            <button type="button" class="overlay-close">Close</button>
           
        </div> <!-- /.overlay-menu-item -->

        


    <!-- ====== Slider Area ====== --> 
    <div class="slider-area">
        <div class="pogoSlider">
            <div class="pogoSlider-slide overlay-gradient" data-transition="expandReveal" data-duration="1000" style="background-image:url(assets/images/bhuEmployee.png);">
                <div class="container-slider one">                    
                    <div class="row">
                        <div class="col-md-12">
                            <div class="slider-text-content">
                                <h3 class="pogoSlider-slide-element" data-in="slideDown" data-out="slideUp" data-duration="500" data-delay="500">Good Service is our passion</h3>
                                <h2 class="pogoSlider-slide-element" data-in="slide-left" data-out="slideUp" data-duration="500" data-delay="500">BHU Employee Hiring System </h2>
                                <p class="pogoSlider-slide-element" data-in="slideDown" data-out="slideUp" data-duration="500" data-delay="500">It is our mission to assist you in finding your profitable and do the job based on your ability!</p>
                                
                            </div><!-- /.text-content -->
                        </div><!-- /.col-md-12 -->
                    </div><!-- /.row -->
                </div><!-- /.container-slider -->
            </div>
            <div class="pogoSlider-slide  overlay-gradient" data-transition="expandReveal" data-duration="1000" style="background-image:url(assets/images/bhuPres.png);">
                <div class="container-slider one">                    
                    <div class="row">
                        <div class="col-md-12">
                              <div class="slider-text-content">
                                <h3 class="pogoSlider-slide-element" data-in="slideDown" data-out="slideUp" data-duration="500" data-delay="500">Good Service is our passion</h3>
                                <h2 class="pogoSlider-slide-element" data-in="slide-left" data-out="slideUp" data-duration="500" data-delay="500">BHU Employee Hiring System </h2>
                                <p class="pogoSlider-slide-element" data-in="slideDown" data-out="slideUp" data-duration="500" data-delay="500">It is our mission to assist you in finding your profitable and do the job based on your ability!</p>
                                
                            </div><!-- /.text-content -->
                        </div><!-- /.col-md-12 -->
                    </div><!-- /.row -->
                </div><!-- /.container-slider -->
            </div>
			<div class="pogoSlider-slide overlay-gradient" data-transition="expandReveal" data-duration="1000" style="background-image:url(assets/images/bhuPres1.png);">
                <div class="container-slider one">                    
                    <div class="row">
                        <div class="col-md-12">
                              <div class="slider-text-content">
                                <h3 class="pogoSlider-slide-element" data-in="slideDown" data-out="slideUp" data-duration="500" data-delay="500">Good Service is our passion</h3>
                                <h2 class="pogoSlider-slide-element" data-in="slide-left" data-out="slideUp" data-duration="500" data-delay="500">BHU Employee Hiring System </h2>
                                <p class="pogoSlider-slide-element" data-in="slideDown" data-out="slideUp" data-duration="500" data-delay="500">It is our mission to assist you in finding your profitable and do the job based on your ability!</p>
                                
                            </div><!-- /.text-content -->
                        </div><!-- /.col-md-12 -->
                    </div><!-- /.row -->
                </div><!-- /.container-slider -->
            </div>
			
			
        </div><!-- .pogoSlider -->
    </div><!-- /.slider-area -->

   


    
  
	    <!-- ====== Gallery Area ====== --> 
    <div class="gallery-area">
        <div class="container-fluid">
            <div class="container-large-device">
                <div class="row">
                    <div class="col-md-12">
                        <div class="gallery-left-content">
                            <div class="row">
							
								<?php
								include"connection.php";
				$fileEx="";
				$sql=mysqli_query($conn,"SELECT * FROM employee ORDER BY job_id DESC Limit 10");
				$cnt=1;
				for($i=0; $row=mysqli_fetch_array($sql); $i++){   
				$fileE=$row['photo'];
               ?>
			
							
                                <div class="col-md-4 col-sm-6 col-xs-6">
								

                                    <a class="image-pop-up" href="userPhoto/<?php echo $row['photo']; ?>">
                                                                      <?php if($row['photo']==""){ ?>
   <?php } else {?>
                                  <p style="color:black; width:450px; border-radius:15px;height:500px; background-image: url('userPhoto/<?php echo htmlentities($row['photo']); ?>'); background-size: cover; background-position: center;"><?php echo $row['role']; ?></p>
   <?php } ?>
                                    </a>
									
						  
									
									
									
                                </div><!-- /.col-md-4 -->
									<?php } ?>
								
								
								
                            </div><!-- /.row -->
                        </div><!-- /.left-content -->
                    </div><!-- /.col-md-7 -->
                    <div class="col-md-7">
                        <div class="gallery-right-content">
                            <h2>Our<br/>Employee Photo Gallery </h2>
                            <h3>Best of our <br/>Event portfolio Photos</h3>
                            <a href="gallery.php" class="button nevy-button">All Photos</a>
                        </div><!-- /.right-content -->
                    </div><!-- /.col-md-5 -->
                </div><!-- /.row -->
            </div><!-- /.container-large-device  -->
        </div><!-- /.container-fluid-->
    </div><!-- /.gallery-area -->
	
	
    <!-- ====== Blog Area ======= --> 
    <div class="blog-area bg-gray-color">
        <div class="container">
            <div class="col-md-12">
                <div class="heading-content-one">
                    <h2 class="title">Blog</h2>
                    <h5 class="sub-title">Our News</h5>
                </div><!-- /.blog-heading-content -->
            </div><!-- /.col-md-12 -->
            <div class="row">
			
				<?php
				$sql=mysqli_query($conn,"SELECT * FROM news ORDER BY id DESC Limit 3");
				$cnt=1;
				for($i=0; $row=mysqli_fetch_array($sql); $i++){   
               ?>
			
                <div class="col-md-4 col-sm-6 col-xs-6">
                    <article class="post">
                        <figure class="post-thumb">
                            <a href="blog-single.php?id=<?php echo $row['id'];?>">
						
							
							
                                <?php if($row['photo']==""){ ?>
   <img   src="NewsPhoto/noimage.png"><?php } else {?>
   <img  style="width:700px;height:350px" src="NewsPhoto/<?php echo htmlentities($row['photo']);?>">
   <?php } ?>
                            </a>
                        </figure><!-- /.post-thumb -->
                        <div class="post-content">  
                            <div class="entry-meta">
                                <span class="entry-date">
                                    <?php echo $row['date']; ?>
                                </span>
                               
                            </div><!-- /.entry-header -->
                            <div class="entry-header">
                                <h3><a href="blog-single.php?id=<?php echo $row['id'];?>"><?php echo htmlentities($row['title']);?></a></h3>
                            </div><!-- /.entry-header -->
                           
                        </div><!-- /.post-content -->
                    </article><!-- /.post -->
                </div><!-- /.col-md-4 -->
				
				
				
					<?php } ?>
				
				
			<!-- /.col-md-4 -->
            </div><!-- /.row -->
            <a href="blog.php" class="button">show all</a>
        </div><!-- /.container -->
    </div><!-- /.Blog-area-->




    <!-- ====== Contact Area ======= --> 
    <div class="contact-area pd-zero">
        <div class="container-fluid pd-zero">
            <div class="row">
                <div class="col-md-7">
                    <div class="map-left-content">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d248.15927059448393!2d38.22525072873824!3d5.6334802374467525!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x17ba4dd5355e275f%3A0xf80aff5a0d886d52!2sBHU%20Admin%20Building!5e0!3m2!1sen!2set!4v1716800190211!5m2!1sen!2set" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div><!-- /.mapl-left-content -->
                </div><!-- /.col-md-7 -->
                <div class="col-md-5">
                    <div class="heading-content-two available">
                        <h2 class="title">We Are Available</h2>
                        <h5 class="sub-title">Our online support service is always 24/7 Hours</h5>
                    </div><!-- /.testimonial-heading-content -->
                    <div class="map-right-content">
                        <div class="row">
                            <div class="col-md-6 col-sm-6">
                                <div class="contact">
                                    <h4><i class="fa fa-address-book"></i>Address</h4>
                                    <p>Bule Hora University, Admin Building</p>
                                </div><!-- /.contact -->
                            </div><!-- /.col-md-6 -->
                            <div class="col-md-6 col-sm-6">
                                <div class="contact">
                                    <h4><i class="fa fa-envelope"></i>Mail</h4>
                                    <a href="mailto:bhu.info@bhu.edu.et"><p> bhu.info@bhu.edu.et</p></a>
                                </div><!-- /.contact -->
                            </div><!-- /.col-md-6 -->
                        </div><!-- /.row -->
                        <div class="row">
                            <div class="col-md-6 col-sm-6">
                                <div class="contact">
                                    <h4><i class="fa fa-phone-square"></i>Call</h4>
                                    <p><a href="tel:+251970463204">+2519999-999-999 </a></p>
                                </div><!-- /.contact -->
                            </div><!-- /.col-md-6 --> <div class="contact">
                            <h4><i class="fa fa-user"></i>Social account</h4>
                            <div class="social-icon">
                                <a href="https://www.facebook.com/BuleHoraUniversity"><i class="fa fa-facebook"></i></a>
                                <a href="https://t.me/BuleHoraUniversity"><i class="fa fa-telegram"></i></a>
                               
                            </div><!-- /.Social-icon -->
                        </div><!-- /.contact -->
                        </div><!-- /.row -->
                    </div><!-- /.map-right-content -->
                </div><!-- /.col-md-5 -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div><!-- /.contact-area -->
    
    <?php include('footer.php');  ?>
    <!-- All The JS Files
    ================================================== --> 
    <script src="assets/js/vendor/jquery-1.12.4.min.js"></script>
    <script src="assets/js/plugins.js"></script>
    <script src="assets/js/main.js"></script> <!-- main-js -->
	
</body>
</html>
