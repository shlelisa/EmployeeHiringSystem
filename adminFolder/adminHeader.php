<?php include "connection.php";
session_start();

if ($_SESSION['alogin'] != 0 && $_SESSION['arole'] !='user')
{

?>

<!DOCTYPE html>
<meta http-equiv="content-type" content="text/html;charset=utf-8" />
<head>
	<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
	<title>Bule Hora University Employee Hiring System</title>
	<meta content='width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0, shrink-to-fit=no' name='viewport' />
	<link rel="stylesheet" href="assets/css/bootstrap.min.css">
	<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i">
	<link rel="stylesheet" href="assets/css/ready.css">
	<link rel="stylesheet" href="assets/css/demo.css">

	
</head>
<body   style="background-color:#333333">
<div  style="background-color:#343a40" class="main-header">
			<div class="logo-header">
				<a href="../index.php" class="logo">
					<img style="width:110px;height:70px; background-color:transparent" src="../assets/images/logo.png" alt="Employee Hiring Logo"/>
				</a>
			</div>
			
			
			
			<nav class="navbar navbar-header navbar-expand-lg">
			
				<div class="container-fluid">
				<marquee> <h2  style="color:#FF7F50">Bule Hora University Employee Hiring System </h2></marquee>
					<ul  style="margin-right:50px;" class="navbar-nav topbar-nav ml-md-auto align-items-center">
						
    <?php
	/*
    include "connection.php";
    $sql = mysqli_query($conn, "select * from user where see='no'");
	$num1=mysqli_num_rows($sql);
	*/
    ?>	
	 <?php
	
    include "connection.php";
	$num1=0;
	$num2=0;
	$num3=0;
	$num4=0;
	
	
	
	if($_SESSION['arole']=="hrm_manager"){
    $sql = mysqli_query($conn, "select * from user WHERE see='no'");
	$num1=mysqli_num_rows($sql);
	
    ?>	
	 <?php
  
    $sql = mysqli_query($conn, "select * from candidate  WHERE see='no' ");
	$num2=mysqli_num_rows($sql);
	}
    ?>
	 <?php
   if($_SESSION['arole'] !="department_head"){
    $sql = mysqli_query($conn, "select * from job  WHERE see='no'");
	$num3=mysqli_num_rows($sql);
   }
    ?>
	
	
	 <?php
	 if($_SESSION['arole']=="hrm_manager"){
    $sql = mysqli_query($conn, "select * from feedback  WHERE see='no' ");
	$num4=mysqli_num_rows($sql);
	 }
    ?>				
	
	
	 <?php
  
    $sql = mysqli_query($conn, "select * from chat  WHERE see='no' AND reciever='".$_SESSION['alogin']."' ");
	$chat=mysqli_num_rows($sql);
    ?>	
	
							<li class="nav-item dropdown hidden-caret">
							<a class="nav-link dropdown-toggle" href="#" id="chatMessage" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
								<i style="color:white" class="fa fa-envelope" aria-hidden="true"></i>
								<?php if($chat!=0){?>
									
								<span class="notification"><?php echo $chat; ?></span>
								
								<?php }?>
							</a>
							
							
							
							
							
							<ul class="dropdown-menu notif-box" aria-labelledby="chatMessage">
								<li>
									<div class="dropdown-title">You have <?php echo $chat; ?> new message</div>
								</li>
								
    <?php
    include "connection.php";
    $sql = mysqli_query($conn, "select * from chat WHERE see='no' AND reciever='".$_SESSION['alogin']."'");
	
	if( $sql){
    while ($row = mysqli_fetch_array($sql))
    { ?>
								
								<li>
									<div class="notif-center">
										<a href="chat.php?id=<?php echo $row['id'];?>&& rec=<?php echo $row['sender']; ?> && sen=<?php echo $row['reciever'];?>">
										
										<?php 


$send=$row['sender'];
$rec=$row['reciever'];

$_SESSION['getSender']=$send;
$_SESSION['getReciever']=$rec;

										?>
											<div class="notif-icon notif-primary"> <i class="la la-user-plus"></i> </div>
											<div class="notif-content">
												<span class="block">
													<?php echo substr($row['message'],0,10);  ?>
												</span>
											</div>
										</a>
									</div>
								</li>
	<?php }
	}else{
		echo mysqli_error($conn);
	} ?>
							</ul>
						</li>


						
						<li class="nav-item dropdown hidden-caret">
							<a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
								<i style="color:white" class="la la-bell"></i>
								<?php if($num1+$num2+$num3+$num4!=0){?>
									
								<span class="notification"><?php echo $num1+$num2+$num3+$num4; ?></span>
								
								<?php }?>
							</a>
							
							
							
							
							
							<ul class="dropdown-menu notif-box" aria-labelledby="navbarDropdown">
								<li>
									<div class="dropdown-title">You have <?php echo $num1+$num2+$num3+$num4; ?> new notification</div>
								</li>
								
    <?php
    include "connection.php";
    $sql = mysqli_query($conn, "select * from user WHERE see='no'");
    while ($row = mysqli_fetch_array($sql))
    { ?>
								
								<li>
									<div class="notif-center">
										<a href="users.php?notification=<?php echo $row['user_id'];?>">
											<div class="notif-icon notif-primary"> <i class="la la-user-plus"></i> </div>
											<div class="notif-content">
												<span class="block">
													<?php echo "New user registered <br>".$row['fname'];  ?>
												</span>
											</div>
										</a>
									</div>
								</li>
								<?php } ?>
								 <?php
    
	if($_SESSION['arole']=="hrm_manager"){
    $sql = mysqli_query($conn, "select * from candidate WHERE see='no'");
    while ($row = mysqli_fetch_array($sql))
    { ?>
								
								<li>
									<div class="notif-center">
										<a href="candidate.php?notification=<?php echo $row['candidate_id'];?>">
											<div class="notif-icon notif-primary"> <i class="la la-home"></i> </div>
											<div class="notif-content">
												<span class="block">
													<?php echo "New candidate is apply the job ".$row['user_id']; ?>
												</span>
												
											</div>
										</a>
									</div>
								</li>
	<?php } }?>
				  			 <?php
    
    $sql = mysqli_query($conn, "select * from job WHERE see='no'");
    while ($row = mysqli_fetch_array($sql))
    { ?>
								
								<li>
									<div class="notif-center">
										<a href="job.php?notification=<?php echo $row['job_id'];?>">
											<div class="notif-icon notif-primary"> <i class="la la-home"></i> </div>
											<div class="notif-content">
												<span class="block">
													<?php echo "New job is requested from ".$row['requested_from']; ?>
												</span>
												
											</div>
										</a>
									</div>
								</li>
								<?php } ?>
												  			 <?php
  
    $sql = mysqli_query($conn, "select * from feedback WHERE see='no'");
    while ($row = mysqli_fetch_array($sql))
    { ?>
								
								<li>
									<div class="notif-center">
										<a href="feedback.php?notification=<?php echo $row['id'];?>">
											<div class="notif-icon notif-primary"> <i class="la la-comment-o"></i> </div>
											<div class="notif-content">
												<span class="block">
													<?php echo "New comment is sent by ".$row['name']; ?>
												</span>
												
											</div>
										</a>
									</div>
								</li>
								<?php } ?>
							</ul>
						</li>
	
						
						
						
						
	<?php
    include "connection.php";
    $sql = mysqli_query($conn, "select * from user where username='".$_SESSION['ausername']."' AND role !='user'");
    while ($row = mysqli_fetch_array($sql))
    { ?>	
						
					<li class="nav-item dropdown">
					<a class="dropdown-toggle profile-pic" data-toggle="dropdown" href="#" aria-expanded="true"><span ><?php echo $row['username']; ?></span></span> 
			       
				   <img style="color:white; background-color:transparent;border-radius:50%;width:80px;height:65px" src="../userPhoto/<?php if($row['photo']==""){echo "noimage.png";}else{echo $row['photo'];} ?>" alt="profile picture">
								 
							</a>
							<ul class="dropdown-menu dropdown-user">

									<div class="dropdown-divider"></div>
									<a class="dropdown-item" href="profile.php"><i class="ti-user"></i> My Profile</a>
									
									<div class="dropdown-divider"></div>
									<a class="dropdown-item" href="../reset-password.php"><i class="ti-lock"></i> Change Password</a>
									<div class="dropdown-divider"></div>
									<a class="dropdown-item" href="../logout.php"><i class="fa fa-power-off"></i> Logout</a>
								</ul>
								<!-- /.dropdown-user -->
						</li>
						
						<?php
    } ?>	
						</ul>
					</div>
			</nav>
		</div>
		
		
		
		
			<div style="background-color:#343a40"class="sidebar">
			<br><br>
			<div class="scrollbar-inner sidebar-wrapper">
<?php			
$role="";
if(isset($_SESSION['arole'])){
$role=$_SESSION['arole'];
}
?>					
					<ul class="nav">
					
					
<?php if($role =="hrm_manager" || $role =="ITadmin"){ ?>
						<li class="nav-item">
							<a href="index.php">
								<i class="la la-dashboard"></i>
								<p>Home</p>
								
							</a>
						</li>
<?php  } ?>
						<li class="nav-item">
							
								<ul class="dropdown">

									
									
									
									
									</ul>
						</li>
						
						
						
						
<?php if($role =="hrm_manager" || $role =="ITadmin"){ ?>						
						<li class="nav-item"><a   href="users.php"><i class="la la-user"></i><p>Manage User</p></a></li>
<?php } ?>
						
						

						<li class="nav-item"><a href="job.php"><i class="la la-th"></i><p>Manage Job</p></a></li>
						
<?php if($role =="hrm_manager" || $role =="ITadmin"){ ?>	
						<li  class="nav-item"><a  href="candidate.php"><i class="la la-user"></i><p>Manage Candidate</p></a></li>
<?php } ?>

						
<?php if($role =="hrm_manager" || $role =="ITadmin"){ ?>
						<li  class="nav-item"><a  href="candidateSelectedForExam.php"><i class="la la-user"></i><p>Selected Candidate For Exam</p></a></li>							
						<li  class="nav-item"><a  href="interview.php"><i class="la la-user"></i><p>Manage Interview</p></a></li>
						<li  class="nav-item"><a  href="employee.php"><i class="la la-user"></i><p>Manage Employee</p></a></li>
						
						
						
						<li  class="nav-item"><a href="news.php"><p><i class="fa fa-newspaper-o" aria-hidden="true"></i> Manage News</p></a></li>
						<li  class="nav-item"><a href="feedback.php"><i class="la la-comment"></i><p>Replay Feedback</p></a></li>
						
						
						
						
						
						
						
						<li class="nav-item">
							<a href="backup.php">
								<i class="la la-comment"></i>
								<p>BackUp Database</p>
								
							</a>
						</li>
						<?php  } ?>

					</ul>
				</div>
			</div>
	


<?php

}
else
{
    header("location:../login.php");
}

?>
</body>