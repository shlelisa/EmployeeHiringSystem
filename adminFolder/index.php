<?php include("adminHeader.php"); ?>

<!DOCTYPE html>
<html>
<meta http-equiv="content-type" content="text/html;charset=utf-8" />
<head>

	<title>Bule Hora University Employee Hiring System</title>

</head>
	<br><br><br>
<body>
	<div class="wrapper">
			
			<div style="margin-top:10px;border-radius:10px;background-color:#d4cfcf" class="main-panel">
				<div style="border-radius:10px;padding:10px"class="content">
					<div  class="container-fluid">
						
						<div style="background-color:white;padding:10px" class="row">
							<div class="col-md-3">
								<div class="card card-stats card-warning">
									<div class="card-body ">
										<div class="row">
											<div class="col-5">
												<div class="icon-big text-center">
													<a style="text-decoration:none;color:white" href="users.php"><i class="la la-users"></i></a>
												</div>
											</div>
											<div class="col-7 d-flex align-items-center">
											<?php 
include"connection.php";
$row="";
$role="";
if(isset($_SESSION['arole'])){
$role=$_SESSION['arole'];
}


if($role=="hrm_manager"){
$sql=mysqli_query($conn,"select * from user");
$row=mysqli_num_rows($sql);

?>


												<div class="numbers">
													<p class="card-category"><a style="text-decoration:none;color:white" href="users.php">Users</a></p>
													<h4 class="card-title"><a style="text-decoration:none;color:white" href="users.php"><?php echo $row; ?></a></h4>
												</div>
												

											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-md-3">
								<div class="card card-stats card-success">
									<div class="card-body ">
										<div class="row">
											<div class="col-5">
												<div class="icon-big text-center">
													<a style="text-decoration:none;color:white" href="candidate.php"><i class="la la-home"></i></a>
												</div>
											</div>
											<div class="col-7 d-flex align-items-center">
<?php 
include"connection.php";
$row="";
$sql=mysqli_query($conn,"select * from candidate");
$row=mysqli_num_rows($sql);?>
												<div class="numbers">
													<p class="card-category"><a style="text-decoration:none;color:white" href="candidate.php">Candidate</a></p>
													<h4 class="card-title"><a style="text-decoration:none;color:white" href="candidate.php"><?php echo $row; ?></a></h4>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-md-3">
								<div class="card card-stats card-danger">
									<div class="card-body">
										<div class="row">
											<div class="col-5">
												<div class="icon-big text-center">
													<a style="text-decoration:none;color:white" href="department.php"><i class="la la-home"></i></a>
												</div>
											</div>
											<div class="col-7 d-flex align-items-center">
<?php 
include"connection.php";
$row="";
$sql=mysqli_query($conn,"select * from department ");
$row=mysqli_num_rows($sql);?>
												<div class="numbers">
													<p class="card-category"><a style="text-decoration:none;color:white" href="department.php">Department</a></p>
													<h4 class="card-title"><a style="text-decoration:none;color:white" href="department.php"><?php  echo $row; ?></a></h4>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-md-3">
								<div class="card card-stats card-primary">
									<div class="card-body ">
										<div class="row">
											<div class="col-5">
												<div class="icon-big text-center">
													<a style="text-decoration:none;color:white" href="employee.php"><i class="la la-home"></i></a>
												</div>
											</div>
											<div class="col-7 d-flex align-items-center">
<?php 
include"connection.php";
$row="";
$sql=mysqli_query($conn,"select * from employee");
$row=mysqli_num_rows($sql);?>
												<div class="numbers">
													<p class="card-category"><a style="text-decoration:none;color:white" href="employee.php">Employee</a></p>
													<h4 class="card-title"><a style="text-decoration:none;color:white" href="employee.php"><?php  echo $row; ?></a></h4>
												</div>
												
											
												
											</div>
										</div>
									</div>
								</div>
							</div>
						    <div  class="col-md-3">
								<div style="background-color:red"class="card card-stats">
									<div class="card-body ">
										<div class="row">
											<div class="col-5">
												<div class="icon-big text-center icon-warning">
													<a style="text-decoration:none;color:white" href="feedback.php"><i class="la la-home"></i></a>
												</div>
											</div>
											<div class="col-7 d-flex align-items-center">
<?php 
include"connection.php";
$row="";
$sql=mysqli_query($conn,"select * from feedback");
$row=mysqli_num_rows($sql);?>
												<div class="numbers">
													<p class="card-category"><a style="text-decoration:none;color:white" href="feedback.php">Feedback</a></p>
													<h4 class="card-title"><a style="text-decoration:none;color:white" href="feedback.php"><?php echo $row; ?></a></h4>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-md-3">
								<div style="background-color:green"class="card card-stats">
									<div class="card-body ">
										<div class="row">
											<div class="col-5">
												<div class="icon-big text-center">
													<a style="text-decoration:none;color:white" href="interview.php"><i class="la la-home"></i></a>
												</div>
											</div>
											<div class="col-7 d-flex align-items-center">
<?php 
include"connection.php";
$row="";
$sql=mysqli_query($conn,"select * from interview");
$row=mysqli_num_rows($sql);?>
												<div class="numbers">
												<p class="card-category"><a style="text-decoration:none;color:white" href="interview.php">Interview</a></p>
													<h4 class="card-title"><a style="text-decoration:none;color:white" href="interview.php"><?php echo $row; ?></a></h4>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-md-3">
								<div style="background-color:red"class="card card-stats">
									<div class="card-body">
										<div class="row">
											<div class="col-5">
												<div class="icon-big text-center">
													<a style="text-decoration:none;color:white" href="job.php"><i class="la la-home"></i></a>
												</div>
											</div>
											<div class="col-7 d-flex align-items-center">
<?php 
include"connection.php";
$row="";
$sql=mysqli_query($conn,"select * from job");
$row=mysqli_num_rows($sql);?>
												<div class="numbers">
													<p class="card-category"><a style="text-decoration:none;color:white" href="job.php">Job</a></p>
													<h4 class="card-title"><a style="text-decoration:none;color:white" href="job.php"><?php echo $row; ?></a></h4>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-md-3">
								<div style="background-color:green"class="card card-stats">
									<div class="card-body">
										<div class="row">
											<div class="col-5">
												<div class="icon-big text-center">
													<a style="text-decoration:none;color:white" href="news.php"><i class="la la-home"></i></a>
												</div>
											</div>
											<div class="col-7 d-flex align-items-center">
											<?php 
include"connection.php";
$row="";
$sql=mysqli_query($conn,"select * from news");
$row=mysqli_num_rows($sql);?>
												<div class="numbers">
													<p class="card-category"><a style="text-decoration:none;color:white" href="news.php">News</a></p>
													<h4 class="card-title"><a style="text-decoration:none;color:white" href="news.php"><?php echo $row;?></a></h4>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
							
							
						</div>
						<div style="width:100%" class="row row-card-no-pd">
							<div class="col-md-12">
								<div class="card">
									<div class="card-body">
										<div class="progress-card">
<?php 
$row="";
$sql=mysqli_query($conn,"select * from user");
$row=mysqli_num_rows($sql);?>
											<div class="d-flex justify-content-between mb-1">
												<span class="text-muted">Number of user</span>
												<span class="text-muted fw-bold"><?php echo $row; ?></span>
											</div>
											
											<div class="progress mb-2" style="height: 7px;">
												<div class="progress-bar bg-success" role="progressbar" style="width: <?php echo $row/100; ?>%" aria-valuenow="<?php echo $row/100; ?>" aria-valuemin="0" aria-valuemax="100" data-toggle="tooltip" data-placement="top" title="78%"></div>
											</div>
										</div>
										<div class="progress-card">
<?php 
$row="";
$sql=mysqli_query($conn,"select * from candidate");
$row=mysqli_num_rows($sql);?>
											<div class="d-flex justify-content-between mb-1">
												<span class="text-muted">Number of Candidate</span>
												<span class="text-muted fw-bold"><?php echo $row; ?></span>
											</div>
											<div class="progress mb-2" style="height: 7px;">
												<div class="progress-bar bg-info" role="progressbar" style="width: <?php echo $row/100; ?>%" aria-valuenow="<?php echo $row; ?>" aria-valuemin="0" aria-valuemax="100" data-toggle="tooltip" data-placement="top" title="65%"></div>
											</div>
										</div>
<?php 
$row="";
$sql=mysqli_query($conn,"select * from employee");
$row=mysqli_num_rows($sql);?>
										<div class="progress-card">
											<div class="d-flex justify-content-between mb-1">
												<span class="text-muted">Number of Employee </span>
												<span class="text-muted fw-bold"><?php echo $row; ?></span>
											</div>
											<div class="progress mb-2" style="height: 7px;">
												<div class="progress-bar bg-primary" role="progressbar" style="width:<?php echo $row/100; ?>%" aria-valuenow="<?php echo $row; ?>" aria-valuemin="0" aria-valuemax="100" data-toggle="tooltip" data-placement="top" title="70%"></div>
											</div>
										</div>
<?php 
$row="";
$sql=mysqli_query($conn,"select * from interview");
$row=mysqli_num_rows($sql);?>

										<div class="progress-card">
											<div class="d-flex justify-content-between mb-1">
												<span class="text-muted">Total Number of Interview</span>
												<span class="text-muted fw-bold"><?php echo $row; ?></span>
											</div>
											<div class="progress mb-2" style="height: 7px;">
												<div class="progress-bar bg-warning" role="progressbar" style="width: <?php echo $row; ?>%" aria-valuenow="<?php echo $row; ?>" aria-valuemin="0" aria-valuemax="1000" data-toggle="tooltip" data-placement="top" title="<?php echo $row; ?>%"></div>
											</div>
										</div>
										
										<?php 
$row="";
$sql=mysqli_query($conn,"select * from job");
$row=mysqli_num_rows($sql);?>

										<div class="progress-card">
											<div class="d-flex justify-content-between mb-1">
												<span class="text-muted">Total Number of Job</span>
												<span class="text-muted fw-bold"><?php echo $row; ?></span>
											</div>
											<div class="progress mb-2" style="height: 7px;">
												<div class="progress-bar bg-warning" role="progressbar" style="width: <?php echo $row; ?>%" aria-valuenow="<?php echo $row; ?>" aria-valuemin="0" aria-valuemax="1000" data-toggle="tooltip" data-placement="top" title="<?php echo $row; ?>%"></div>
											</div>
										</div>
										
										
										
									</div>
								</div>
							</div>
							
						</div>
						
					</div>
				</div>
		
			</div>
		</div>	
</body>      
</html>
<br>
<?php include("adminfooter.php"); } ?>