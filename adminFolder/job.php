	<?php 
	
	include("adminHeader.php"); 
	include("connection.php");
	$message="";
	$mess="";
	
	
if (isset($_GET['approve'])) {
    $job_id = $_GET['approve'];
    $getId = $_SESSION['alogin'];

    $selectRole = mysqli_query($conn, "SELECT * FROM user WHERE user_id='". $_SESSION['alogin']."'");
    $getRole = mysqli_fetch_assoc($selectRole);
    $role=$getRole['role'];
	
	
	
	    $selectJob=mysqli_query($conn,"SELECT * FROM job WHERE job_id='$job_id'");
		$data=mysqli_fetch_array($selectJob);
		$college=$data['college'];
		$academic=$data['academic'];
		$hrm_manager=$data['hrm_manager'];
		
		
    if ($role == 'college_dean') {
        $approveQuery = mysqli_query($conn, "UPDATE job SET college='approved' WHERE job_id='" . $job_id . "'");
		
		
		$message = "Approved Successfully";
    } else if ($role == 'academic_staff') {
		if($college=='approved'){
        $approveQuery = mysqli_query($conn, "UPDATE job SET academic='approved' WHERE job_id='" . $job_id . "'");
		
		$message = "Approved Successfully";
	}else{
		$message="First, College should have approve";
	}
    } else if ($role == 'hrm_manager') {
		if($college=='approved' && $academic=='approved'){
        $approveQuery = mysqli_query($conn, "UPDATE job SET hrm_manager='approved' WHERE job_id='" . $job_id . "'");
		
		$message = "Approved Successfully";
		
		}else{
		$message="First,the College AND Academic should have approve";
	}
    } else {
       $message = "You doesn't have Privilege to change";
    }
}







	if (isset($_POST['rejectRequest'])) {
    $job_id = $_POST['job_id'];
    $getId = $_SESSION['alogin'];
    
    // Fetch the user ID and role associated with the job
    $selectUser = mysqli_query($conn, "SELECT * FROM job WHERE job_id='$job_id'");
    $getUser = mysqli_fetch_assoc($selectUser);
    $user_id = $getUser['user_id'];
    $userR = $getUser['role'];

    $sender = $getId;
    $reciver = $user_id;
    $reason = $_POST['reason'];
    $see = "no";

    // Fetch the role of the current user
    $selectRole = mysqli_query($conn, "SELECT * FROM user WHERE user_id='$getId'");
    $getRole = mysqli_fetch_assoc($selectRole);
    $role = $getRole['role'];

    if ($selectRole) {
        if ($role == 'college_dean' && $userR != "academic_staff" && $userR != "hrm_manager") {
            $approveQuery = mysqli_query($conn, "UPDATE job SET college='rejected', status='not_posted' WHERE job_id='$job_id'");
            $message = "Rejected Successfully";
            
            $stmt = $conn->prepare("INSERT INTO chat (sender, reciever, message, see, user_id, sent, recieved) VALUES (?, ?, ?, ?, ?, 'yes', 'no')");
            $stmt->bind_param('ssssi', $sender, $reciver, $reason, $see, $sender);
            
            if ($stmt->execute()) {
                $message = "Message sent to the requester";
            } else {
                $message = $stmt->error;
            }
            $stmt->close();
        } else if ($role == 'academic_staff' && $userR != "hrm_manager") {
            $approveQuery = mysqli_query($conn, "UPDATE job SET academic='rejected', status='not_posted' WHERE job_id='$job_id'");
            $message = "Rejected Successfully";

            $stmt = $conn->prepare("INSERT INTO chat (sender, reciever, message, see, user_id, sent, recieved) VALUES (?, ?, ?, ?, ?, 'yes', 'no')");
            $stmt->bind_param('ssssi', $sender, $reciver, $reason, $see, $sender);
            
            if ($stmt->execute()) {
                $message = "Message sent to the requester";
            } else {
                $message = $stmt->error;
            }
            $stmt->close();
        } else if ($role == 'hrm_manager') {
            $approveQuery = mysqli_query($conn, "UPDATE job SET hrm_manager='rejected', status='not_posted' WHERE job_id='$job_id'");
            $message = "Rejected Successfully";

            $stmt = $conn->prepare("INSERT INTO chat (sender, reciever, message, see, user_id, sent, recieved) VALUES (?, ?, ?, ?, ?, 'yes', 'no')");
            $stmt->bind_param('ssssi', $sender, $reciver, $reason, $see, $sender);
            
            if ($stmt->execute()) {
                $message = "Message sent to the requester";
            } else {
                $message = $stmt->error;
            }
            $stmt->close();
        } else {
            $message = "You don't have the privilege to change";
        }
    } else {
        $message = mysqli_error($conn);
    }
}



	if (isset($_GET['notification']))
{
    $notification = $_GET['notification'];
    $notificationQuery = "UPDATE job SET see='yes' WHERE job_id='$notification'";
    $notificationQueryrun = mysqli_query($conn, $notificationQuery);
    if ($notificationQueryrun)
    {
        $message = "Seen";
    }
    else
    {
        $message = "not Seen".mysqli_error;
    }
}
	
	
	
	
	
if (isset($_POST['expiredAfter']))
{
	
    $status = $_POST['job_id'];

	$todayDate=date("Y-m-d H:i");
	
	$daysToAdd=$_POST['expired_after'];
	$refNumber=$_POST['refNumber'];
	$expiredDate = strtotime($todayDate . " + $daysToAdd days");
    $expiredDate = date("Y-m-d H:i:s", $expiredDate); // Ensure consistent format

	
	
    $selectPost =mysqli_query($conn,"SELECT * FROM job WHERE job_id='$status'");
	
	$fetch=mysqli_fetch_array($selectPost);
	$college=$fetch['college'];
	$academic=$fetch['academic'];
	$hrm_manager=$fetch['hrm_manager'];
	
	if($college=="approved" && $academic=="approved" && $hrm_manager=="approved"){
		
	
		
		
			$id=$_SESSION['alogin'];
		
		
		$selectRole=mysqli_query($conn,"SELECT * FROM user WHERE user_id='$id'");
		$data=mysqli_fetch_array($selectRole);
		$role=$data['role'];
		
		if($role == "hrm_manager"){
	
	       $notificationQuery = "UPDATE job SET refNumber='$refNumber',status='posted', posted_date='$todayDate', expired_date='$expiredDate' WHERE job_id='$status'";
    $notificationQueryrun = mysqli_query($conn, $notificationQuery);
    if ($notificationQueryrun)
    {
        $message ="Posted";
    }
    else
    {
        $mess ="Not Posted".mysqli_error($notificationQueryrun);
    }
	
			
		}else{
  $mess="You haven't the privilege to Post";
	
	}
}else{
	 $mess ="First All Staff should have approve the request";
}
}





	
	
	if (isset($_GET['id_delete']))
{
    $delid = $_GET['id_delete'];
    $deletequery = "DELETE FROM job WHERE job_id='$delid'";
    $rundeletequery = mysqli_query($conn, $deletequery);
    if ($rundeletequery)
    {
        $mess = "deleted";
    }
    else
    {
        $mess =mysqli_error($rundeletequery);
    }
}
	$jobPhoto="";
	$eduLevel="";
	if (isset($_POST['updateJobInfo']))
{
         $job_id = mysqli_real_escape_string($conn,$_POST['job_id']);
		 
         $job_title=mysqli_real_escape_string($conn,$_POST['job_title']); 
		 
		 $job_description=mysqli_real_escape_string($conn,$_POST['job_description']);
		 
		 $position=mysqli_real_escape_string($conn,$_POST['position']);
		 
		 $job_time=mysqli_real_escape_string($conn,$_POST['job_time']); 
		 
		 $job_type=mysqli_real_escape_string($conn,$_POST['job_type']); 
		 
		 $place_of_work=mysqli_real_escape_string($conn,$_POST['place_of_work']); 
		 
		 $education_level=mysqli_real_escape_string($conn,$_POST['education_level']); 
		 
		  $personRequired=mysqli_real_escape_string($conn,$_POST['personRequired']); 
		 
		 
	   if($education_level=="HighSchool"){
			$eduLevel=1;
		}
		if($education_level=="Associate"){
			$eduLevel=2;
		}
		if($education_level=="Bachelor"){
			$eduLevel=3;
		}
		if($education_level=="Master"){
			$eduLevel=4;
		}
		if($education_level=="Doctorate"){
			$eduLevel=5;
		}
		
		 
		 
		 
		 
		 
		 
		 
		 $experience=$_POST['experience']; 
		 
		 $salary_details=mysqli_real_escape_string($conn,$_POST['salary_details']); 
		 
		
   
         
		 
	     $Photo=$_FILES['photo']['name'];
		 
		 
		
		 
if(empty($Photo)){
	$selectPhoto=mysqli_query($conn,"select photo from job WHERE job_id='$job_id'");
	$data=mysqli_fetch_assoc($selectPhoto);
	$photo=$data['photo'];
		#move_uploaded_file($_FILES["photo"]["tmp_name"],"../userPhoto/".$_FILES["photo"]["name"]);
	
}
	    move_uploaded_file($_FILES["photo"]["tmp_name"],"../userPhoto/".$_FILES["photo"]["name"]);


  
    $updatequery = mysqli_query($conn, "UPDATE job SET personRequired='$personRequired',photo='$Photo', job_title='$job_title',
	job_description='$job_description',position='$position',job_time='$job_time',
	job_type='$job_type',place_of_work='$place_of_work',education_level='$eduLevel',
	experience='$experience',salary_details='$salary_details' WHERE job_id='$job_id'");
    if ($updatequery)
    {
        $message = "Data updated";
    }
    else
    {
        $mess = "Error ". mysqli_error($updatequery);
    }
}


$requested_from="";
$user_id ="";
if(isset($_POST['addJobInfo'])){
	
		 $job_title=$_POST['job_title']; 
		 $job_description=$_POST['job_description'];
		 $position=$_POST['position'];
		 $job_time=$_POST['job_time']; 
		 $job_type=$_POST['job_type']; 
		 $place_of_work=$_POST['place_of_work']; 
		 $education_level=$_POST['education_level']; 
		 $personRequired=$_POST['personRequired']; 
		 
		 
		 if($education_level=="HighSchool"){
			$eduLevel=1;
		}
		if($education_level=="Associate"){
			$eduLevel=2;
		}
		if($education_level=="Bachelor"){
			$eduLevel=3;
		}
		if($education_level=="Master"){
			$eduLevel=4;
		}
		if($education_level=="Doctorate"){
			$eduLevel=5;
		}
		 
		 
		 
		 
		 $experience=$_POST['experience']; 
		 $salary_details=$_POST['salary_details']; 
		 $requested_date=$_POST['requested_date']; 
		 
		 
		     if (isset($_SESSION['alogin'])) {
				  $user_id = $_SESSION['alogin'];
				 
				} else {
				  $mess="No user logged in";
				}
		
			 
			
			
			$selectUser=mysqli_query($conn,"SELECT * FROM user WHERE user_id='$user_id'");

										
			$row=mysqli_fetch_assoc($selectUser);	
			
			$role=$row['role'];#Warning: Trying to access array offset on value of type null in C:\xampp\htdocs\Employee-Hiring\adminFolder\job.php on line 98
			
			if($role=="department_head"){
				
				$requested_from=$row['department']; 
				
					
			}else if($role=="college_dean"){
				
				$requested_from=$row['college']; 
				
			}else if($role=="academic_staff"){
				
				$requested_from="academic_staff"; 
				
			}else if($role=="hrm_manager"){
				
				$requested_from="hrm_manager"; 
				
			}else{
				
			  $mess="Error ". mysqli_connect_errno();
			  
			}
		 
		 
		$photo= $_FILES['photo']['name'];
		 


		 
		 $insertQuery=mysqli_query($conn,"INSERT INTO job(personRequired,see,photo,job_title,job_description,position,job_time,job_type,place_of_work,education_level,experience,salary_details,requested_date,requested_from,user_id)
		 VALUES('$personRequired','no','$photo','$job_title','$job_description','$position','$job_time','$job_type','$place_of_work','$eduLevel','$experience','$salary_details','$requested_date','$requested_from','$user_id')");
		 
		 if( $insertQuery){
			 move_uploaded_file($_FILES["photo"]["tmp_name"],"../userPhoto/".$_FILES["photo"]["name"]);
			 $message="New Job added Succesfully";
		 }else{
			  $mess="Error ".mysqli_error($insertQuery);
		 }
	}


?>	
	

	<!-- CSS -->
	<link rel="stylesheet" type="text/css" href="vendors/styles/core.css">
	<link rel="stylesheet" type="text/css" href="vendors/styles/icon-font.min.css">
	<link rel="stylesheet" type="text/css" href="src/plugins/datatables/css/dataTables.bootstrap4.min.css">
	<link rel="stylesheet" type="text/css" href="src/plugins/datatables/css/responsive.bootstrap4.min.css">
	<link rel="stylesheet" type="text/css" href="vendors/styles/style.css">
				
				<br><br><br>
				<div style="margin-left:300px;padding:50px;margin-right:30px;margin-top:30px" class="card-box mb-20">
					
					<div class="pd-2">
					<span style="color:green"><?php  echo $message; ?></span>
					<span style="color:red"><?php  echo $mess; ?></span>
						<h4 style="text-align:center" class="text-blue h4">Job Detail</h4>
					<a style="margin-left:80%; width:150px; border-radius:10px" class="dropdown-item" data-toggle="modal" type="button" data-target="#addNewPosition"><p style="color: royalblue;"><i class="fa fa-plus-square-o" aria-hidden="true"></i> Request new Job</p></a>








											<!-- modal add new job method-->
										
		<div style="margin-left:250px" class="modal fade bs-example-modal-xl" id="addNewPosition" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
						<div class="modal-dialog modal-xl modal-dialog-centered">
						<div style="width:800px" class="modal-content">
						
						  <div style="width:800px" class="modal-body">
						  <div class="login-wrap d-flex align-items-center flex-wrap justify-content-center">
		                  <div class="container">
			              <div class="row align-items-center">
				<div class="col-md-20">
				
				
				
				
					<div class="pd-30 card-box mb-30">
					<div class="pull-center">
						<center><h4><p class="mb-60">Add new Job Detail</p></h4></center>
						</div>
					<form name="dept" method="post" enctype="multipart/form-data">
						<div class="row">
						
								<div class="col-md-8 col-sm-12">
								<div class="form-group">
									<label>Job Title</label>
									<input type="text" name="job_title" required class="form-control" >
								</div>
								</div>
								<div class="col-md-12 col-sm-12">
								<div class="form-group">
									<label>Job Description</label><br>
									<textarea rows="4" cols="50" name="job_description" required ></textarea>
								</div>
							</div>	
								<div class="col-md-4 col-sm-12">
								<div class="form-group">
									<label>Person Required</label>
									<input type="number" name="personRequired" required class="form-control">
								</div>
								</div>
						
								<div class="col-md-4 col-sm-12">
								<div class="form-group">
									<label>Position</label>
									<input type="text" name="position" required class="form-control">
								</div>
								</div>
								<div class="col-md-4 col-sm-12">
								<div class="form-group">
									<label>Job Time</label>
									<input type="text" name="job_time" required class="form-control" >
								</div>
							</div>	
							
							<div class="col-md-4 col-sm-12">
								<div class="form-group">
									<label>Job Type</label>
									<input type="text" name="job_type" required class="form-control" >
								</div>
								</div>
								<div class="col-md-4 col-sm-12">
								<div class="form-group">
									<label>Place of Work</label>
									<input type="text" name="place_of_work" class="form-control">
								</div>
								</div>
								
							<div class="col-md-6 col-sm-12">
								<div class="form-group">
												<label for="educationLevel">Education Level:</label>
												<select id="educationLevel" required name="education_level">
													<option value="" disabled selected>Select Education</option>
													<option value="HighSchool">High School Diploma</option>
													<option value="Associate">Associate Degree</option>
													<option value="Bachelor">Bachelor's Degree</option>
													<option value="Master">Master's Degree</option>
													<option value="Doctorate">Doctorate (Ph.D.)</option>
													<!-- Add more options as needed -->
												</select>
									</div>
								</div>
								

								<div class="col-md-4 col-sm-12">
								<div class="form-group">
									<label>Experience</label>
									<input type="number" step="any" name="experience" class="form-control">
								</div>
							</div>	
								
								<div class="col-md-4 col-sm-12">
								<div class="form-group">
									<label>Salary Details</label>
									<input type="text" name="salary_details" class="form-control">
								</div>
							</div>	
					
								<div class="col-md-4 col-sm-12">
								<div class="form-group">
									<label>Requested Date</label>
									<input type="date" name="requested_date" required class="form-control">
								</div>
								</div>
								
								<div class="col-md-4 col-sm-12">
								<div class="form-group">
									<label>Photo is Available</label>
									<input type="file" name="photo" class="form-control">
								</div>
								</div>
								
						</div>
						
						
				<div class="modal-footer">
				<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
				<button type="submit" name="addJobInfo" class="btn btn-primary">Add New Job</button>
								
						</div>
						</form>	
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
					
	
					
					
					
					<div class="pb-20">
						<table class="table hover multiple-select-row data-table-export nowrap">
						
							<thead>
								<tr>
								

									<th>Job id</th>
									<th>Job title</th>
									<th>Job description</th>
									<th>Requested from</th>
									<th>Person Required</th>
									<th>Position</th>
									<th>Job time</th>
									
									<th>Job type</th>
									<th>Place of Work</th>
									<th>Educational Level</th>
									<th>Experience</th>
									<th>Salary Details</th>
									<th>Posted date</th>
									<th>Expired date</th>
									<th>Status</th>
									<th>College Approval</th>
									<th>Academic Approval</th>
									<th>HRM Approval</th>
									<th>Action</th>
								</tr>
							</thead>
							<tbody>
							
<?php

$role="";

if(isset($_SESSION['arole'])){
$role=$_SESSION['arole'];
}

$sel=mysqli_query($conn,"SELECT * FROM user WHERE user_id='".$_SESSION['alogin']."'");
$data=mysqli_fetch_array($sel);
$sql="";

if($role=="department_head"){
	$sql = mysqli_query($conn, "select * from job WHERE requested_from='".$data['department']."'");
}
else if($role=="college_dean"){
$selectDep=mysqli_query($conn,"SELECT * FROM user WHERE college='".$data['college']."'");

while($rawData=mysqli_fetch_array($selectDep)){

$sql = mysqli_query($conn, "select * from job WHERE requested_from='".$data['college']."' OR requested_from='".$rawData['department']."'");

}	
}
else{
$sql = mysqli_query($conn, "select * from job");
}



	
	while ($row = mysqli_fetch_array($sql))
{
?>	
	
								<tr>
								    <td><?php echo htmlentities($row['job_id']); ?></td>
								    <td><?php echo substr($row['job_title'],0,5); ?></td>
								
									<td><?php echo substr($row['job_description'],0,5); ?></td>
									<td><?php echo htmlentities($row['requested_from']); ?></td>
									<td><?php echo htmlentities($row['personRequired']); ?></td>
									<td><?php echo htmlentities($row['position']); ?></td>
									<td><?php echo htmlentities($row['job_time']); ?></td>
									<td><?php echo htmlentities($row['job_type']); ?></td>
									<td><?php echo htmlentities($row['place_of_work']); ?></td>
									<td><?php echo htmlentities($row['education_level']); ?></td>
									<td><?php echo htmlentities($row['experience']); ?></td>
									<td><?php echo htmlentities($row['salary_details']); ?></td>
									<td><?php echo htmlentities($row['posted_date']); ?></td>
									<td><?php echo htmlentities($row['expired_date']); ?></td>

									<td><?php 
									if($row['status']=='not_posted') {echo'<img style="width:50px;height:30px"  src="../assets/images/post.png">';}
								    else if($row['status']=='posted'){echo'<img style="width:50px;height:30px"  src="../assets/images/posted.png">';}?>
									</td>
									
									<td><?php 
									if($row['college']=='approved') {echo'<img style="width:50px;height:30px"  src="../assets/images/approved.png">';}
								    else if($row['college']=='rejected'){echo'<img style="width:50px;height:30px"  src="../assets/images/disapproved.png">';}?>
									</td>
									<td><?php 
									if($row['academic']=='approved') {echo'<img style="width:50px;height:30px"  src="../assets/images/approved.png">';}
								    else if($row['status']=='rejected'){echo'<img style="width:50px;height:30px"  src="../assets/images/disapproved.png">';}?>
									</td>
									<td><?php 
									if($row['hrm_manager']=='approved') {echo'<img style="width:50px;height:30px"  src="../assets/images/approved.png">';}
								    else if($row['hrm_manager']=='rejected'){echo'<img style="width:50px;height:30px"  src="../assets/images/disapproved.png">';}?>
									</td>
									
									<td>
									<div class="dropdown">
											<a class="btn btn-link font-24 p-0 line-height-1 no-arrow dropdown-toggle" href="#" role="button" data-toggle="dropdown">
												<i class="dw dw-more"></i>
											</a>
											<div class="dropdown-menu dropdown-menu-right dropdown-menu-icon-list">
											
											    <a  class="dropdown-item" data-toggle="modal" type="button" data-target="#addNewPosition"><p style="color: royalblue;"><i class="fa fa-plus-square-o" aria-hidden="true"></i>Add new Job </p></a>
											    <a class="dropdown-item" data-toggle="modal" type="button" data-target="#updaterentprocess_modal<?php echo $row['job_id'] ?>"><p style="color: royalblue;"><i class="fa fa-edit"></i>Edit </p></a> 
												<a class="dropdown-item" data-toggle="modal" type="button" data-target="#viewretprocess_modal<?php echo $row['job_id'] ?>"><p style="color: royalblue;"><i class="fa fa-eye"></i>View </p></a>
					                           
												<?php if($_SESSION['arole'] !="department_head"){ ?>
												<a class="dropdown-item" href="?approve=<?php echo $row['job_id'] ?>"><i class="fa fa-check" aria-hidden="true"></i>Approve</a>
												<?php }?>
												
												<a class="dropdown-item" data-toggle="modal" type="button" data-target="#reject_modal<?php echo $row['job_id'] ?>"><p style="color: royalblue;"><i class="fa fa-ban" aria-hidden="true"></i>Reject </p></a>
					                           
												
												
											<!--	<a class="dropdown-item" href="?post=<?php echo $row['job_id'] ?>"><i class="fa-solid fa-upload"  aria-hidden="true"></i>Post</a>-->
												
												
												<?php if($role=="hrm_manager"){
													
													if($row['status'] !='posted' && $row['college'] =='approved' && $row['academic'] =='approved' && $row['hrm_manager'] =='approved' ){
														
													     ?>
												  <a class="dropdown-item" data-toggle="modal" type="button" data-target="#post_modal<?php echo $row['job_id'] ?>"><p style="color: royalblue;"><i class="fa-solid fa-upload"  aria-hidden="true"></i>Post </p></a>
					                                   
													<?php } ?>
											   
												<a class="dropdown-item" href="?id_delete=<?php echo $row['job_id'] ?>"><i class="dw dw-delete"></i>Delete</a>
												
												<?php if($row['status'] =='posted'){
													?>
												
											    <a class="dropdown-item" data-toggle="modal" type="button" data-target="#download<?php echo $row['job_id'] ?>"><p style="color: royalblue;"><i class="fa fa-download" aria-hidden="true"></i>Download </p></a>
					                             
													<?php } ?>
											<?php } ?>
												
												
												
											</div>
										</div>
									  </td>
									
								</tr>
				

<div style="margin-left:250px;" class="modal fade bs-example-modal-xl" id="download<?php echo $row['job_id'] ?>" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
  
  	<div class="modal-dialog modal-xl modal-dialog-centered">
	<div style="width:800px" class="modal-content">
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
                    <div class="family-apartment-content mobile-extend">
                        <div class="tb">
                            <div class="tb-cell">
                                <h2 class="apartment-title">Job Title : <?php echo $row['job_title']; ?></h2>
                                <br>
                                <p><b>Job Description</b><br><?php echo $row['job_description']; ?></p>
                            </div><!-- /.tb-cell -->
                        </div><!-- /.tb -->
                        <div class="property-details">
                            <h3>Requirement Details-</h3>
                            <ul>
                                <li><span>Position :</span> <?php echo $row['position']; ?></li>
                                <li><span>Job Time :</span> <?php echo $row['job_time']; ?></li>
                                <li><span>Job Type :</span> <?php echo $row['job_type']; ?></li>
                                <li><span>Place of Work :</span> <?php echo $row['place_of_work']; ?></li>
                                <li><span>Education Level :</span> <?php
                                    if ($row['education_level'] == 1) {
                                        echo "HighSchool Diploma";
                                    } else if ($row['education_level'] == 2) {
                                        echo "Associate Degree";
                                    } else if ($row['education_level'] == 3) {
                                        echo "Bachelor's Degree";
                                    } else if ($row['education_level'] == 4) {
                                        echo "Masters Degree";
                                    } else {
                                        echo "Doctorate(Ph.D)";
                                    };
                                    ?>
                                </li>
                                <li><span>Experience :</span> <?php echo $row['experience']; ?></li>
                                <li><span>Salary Details :</span> <?php echo $row['salary_details']; ?></li>
                                <li><span>Started Date :</span> <?php echo $row['posted_date']; ?></li>
                                <li><span>Expired Date :</span> <?php echo $row['expired_date']; ?></li>
                            </ul>
							
							
                        </div><!-- /.Property -->

                        <!-- Download as PDF button -->
            <div style="text-align:center; margin-top: 20px;">
			
            <button 
            onclick="window.location.href='downloadJob.php?download=<?php echo $row['job_id']; ?>'" 
            style="
                display: inline-block;
                padding: 10px 20px;
                font-size: 16px;
                color: #fff;
                background-color: #007bff;
                border: none;
                border-radius: 5px;
                cursor: pointer;
                text-decoration: none;
                margin: 10px 0;
                transition: background-color 0.3s ease;
            "
            onmouseover="this.style.backgroundColor='#0056b3'"
            onmouseout="this.style.backgroundColor='#007bff'"
        >
            Download as PDF
        </button>
    </div>

                    </div><!-- /.family-apartment-content -->
                </div> <!-- /.col-md-8 -->
            </div> <!-- /.row -->
        </div> <!-- /.container -->
    </div> <!-- /.appartment-single-area -->

    <!-- All The JS Files -->
    <script src="assets/js/vendor/jquery-1.12.4.min.js"></script>
    <script src="assets/js/plugins.js"></script>
    <script src="assets/js/main.js"></script> <!-- main-js -->
</div>
</div>
</div>








											<!--  Reject modal -->
										
		<div style="margin-left:250px" class="modal fade bs-example-modal-xl" id="reject_modal<?php echo $row['job_id'] ?>" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
						<div class="modal-dialog modal-xl modal-dialog-centered">
						<div style="width:500px" class="modal-content">
						
						  
						  <div class="login-wrap d-flex align-items-center flex-wrap justify-content-center">
		                  <div class="container">
			              <div class="row align-items-center">
						  
						  
						  
						  
						  
				<div class="col-md-20">
					<div class="pd-30 card-box mb-30">
					
					<div class="pull-center">
						<center><h4><p class="mb-60">Reason for Rejection</p></h4></center>
						</div>
					<form name="dept" method="post" enctype="multipart/form-data">
						<div class="row">
								<input type="hidden" name="job_id" value="<?php echo $row['job_id']; ?>" class="form-control" >
								<div class="col-md-12 col-sm-12">
								<div class="form-group">
									<label>Write the Reason</label>
									<textarea type="text" name="reason" required class="form-control" ></textarea>
								</div>
								</div>
						</div>	
				<div class="modal-footer">
				<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
				<button type="submit" name="rejectRequest" class="btn btn-primary">Submit Reason</button>
								
						</div>
						
						
						</form>
							
							
					</div>
							
				</div>
				
				
				
				
				
			</div>
		</div>
	</div>
		
		
			
						</div>
						</div>
						</div>	
								
												<!-- modal post job method-->
										
		<div style="margin-left:250px" class="modal fade bs-example-modal-xl" id="post_modal<?php echo $row['job_id'] ?>" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
						<div class="modal-dialog modal-xl modal-dialog-centered">
						<div style="width:500px" class="modal-content">
						
						  
						  <div class="login-wrap d-flex align-items-center flex-wrap justify-content-center">
		                  <div class="container">
			              <div class="row align-items-center">
						  
						  
						  
						  
						  
				<div class="col-md-20">
					<div class="pd-30 card-box mb-30">
					
					<div class="pull-center">
						<center><h4><p class="mb-60">Post new Job</p></h4></center>
						</div>
					<form name="dept" method="post" enctype="multipart/form-data">
						<div class="row">
								<input type="hidden" name="job_id" value="<?php echo $row['job_id']; ?>" class="form-control" >
								<div class="col-md-8 col-sm-12">
								<div class="form-group">
									<label>Expired After</label>
									<input type="number" name="expired_after" required class="form-control" >
								</div>
								</div>
								
								<div class="col-md-8 col-sm-12">
								<div class="form-group">
									<label>Ref. Number</label>
									<input type="text" name="refNumber" pattern="^\s*[^\s]{3,}\s*$" required class="form-control" >
								</div>
								</div>
								
						</div>	
				<div class="modal-footer">
				<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
				<button type="submit" name="expiredAfter" class="btn btn-primary">Post New Job</button>
								
						</div>
						
						
						</form>
							
							
					</div>
							
				</div>
				
				
				
				
				
			</div>
		</div>
	</div>
		
		
			
						</div>
						</div>
						</div>	
				
								
												<!-- modal add new job method-->
										
		<div style="margin-left:250px" class="modal fade bs-example-modal-xl" id="addNewPosition" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
						<div class="modal-dialog modal-xl modal-dialog-centered">
						<div style="width:800px" class="modal-content">
						
						  <div style="width:800px" class="modal-body">
						  <div class="login-wrap d-flex align-items-center flex-wrap justify-content-center">
		                  <div class="container">
			              <div class="row align-items-center">
				<div class="col-md-20">
					<div class="pd-30 card-box mb-30">
					
					<div class="pull-center">
						<center><h4><p class="mb-60">Add new Job Detail</p></h4></center>
						</div>
					<form name="dept" method="post" enctype="multipart/form-data">
						<div class="row">
						
								<div class="col-md-8 col-sm-12">
								<div class="form-group">
									<label>Job Title</label>
									<input type="text" name="job_title" required class="form-control" >
								</div>
								</div>
								<div class="col-md-12 col-sm-12">
								<div class="form-group">
									<label>Job Description</label><br>
									<textarea rows="4" cols="50" name="job_description" required ></textarea>
								</div>
							</div>	
								<div class="col-md-4 col-sm-12">
								<div class="form-group">
									<label>Person Required</label>
									<input type="number" name="personRequired" required class="form-control">
								</div>
								</div>
						
								<div class="col-md-4 col-sm-12">
								<div class="form-group">
									<label>Position</label>
									<input type="text" name="position" required class="form-control">
								</div>
								</div>
								<div class="col-md-4 col-sm-12">
								<div class="form-group">
									<label>Job Time</label>
									<input type="text" name="job_time" required class="form-control" >
								</div>
							</div>	
							
							<div class="col-md-4 col-sm-12">
								<div class="form-group">
									<label>Job Type</label>
									<input type="text" name="job_type" required class="form-control" >
								</div>
								</div>
								<div class="col-md-4 col-sm-12">
								<div class="form-group">
									<label>Place of Work</label>
									<input type="text" name="place_of_work" class="form-control">
								</div>
								</div>
								
							<div class="col-md-6 col-sm-12">
								<div class="form-group">
												<label for="educationLevel">Education Level:</label>
												<select id="educationLevel" required name="education_level">
													<option value="" disabled selected>Select Education</option>
													<option value="HighSchool">High School Diploma</option>
													<option value="Associate">Associate Degree</option>
													<option value="Bachelor">Bachelor's Degree</option>
													<option value="Master">Master's Degree</option>
													<option value="Doctorate">Doctorate (Ph.D.)</option>
													<!-- Add more options as needed -->
												</select>
									</div>
								</div>
								

								<div class="col-md-4 col-sm-12">
								<div class="form-group">
									<label>Experience</label>
									<input type="number" step="any" name="experience" class="form-control">
								</div>
							</div>	
								
								<div class="col-md-4 col-sm-12">
								<div class="form-group">
									<label>Salary Details</label>
									<input type="text" name="salary_details" class="form-control">
								</div>
							</div>	
					
								<div class="col-md-4 col-sm-12">
								<div class="form-group">
									<label>Requested Date</label>
									<input type="date" name="requested_date" required class="form-control">
								</div>
								</div>
								
								<div class="col-md-4 col-sm-12">
								<div class="form-group">
									<label>Photo is Available</label>
									<input type="file" name="photo" class="form-control">
								</div>
								</div>
								
						</div>
						
						
				<div class="modal-footer">
				<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
				<button type="submit" name="addJobInfo" class="btn btn-primary">Add New Job</button>
								
						</div>
						
						
						</form>
							
							
					</div>
							
				</div>
			</div>
		</div>
	</div>
		</div>
		
			
						</div>
						</div>
						</div>						
								
									<!-- modal view-->
		<div style="margin-left:10%" class="modal fade bs-example-modal-xl" id="viewretprocess_modal<?php echo $row['job_id'] ?>" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
						<div class="modal-dialog modal-xl modal-dialog-centered">
						<div style="width:800px" class="modal-content">
						
						  <div style="width:800px" class="modal-body">
						  <div class="login-wrap d-flex align-items-center flex-wrap justify-content-center">
		                  <div class="container">
			              <div class="row align-items-center">
				<div class="col-md-20">
					<div class="pd-30 card-box mb-30">
					
					<div class="pull-center">
						<center><h4><p class="mb-60">View Job Detail</p></h4></center>
						</div>
					<form name="dept" method="post" enctype="multipart/form-data">
						<div class="row">
						<div class="col-md-4 col-sm-12">
								<div class="form-group">
									<label>Job id</label>
									<input type="text" name="job_id" class="form-control"readonly value="<?php echo $row['job_id'] ?>">
								</div>
								</div>
								<div class="col-md-8 col-sm-12">
								<div class="form-group">
									<label>Job Title</label>
									<input type="text" name="job_title" class="form-control"readonly value="<?php echo $row['job_title'] ?>">
								</div>
								</div>
								<div class="col-md-12 col-sm-12">
								<div class="form-group">
									<label>Job Description</label><br>
									<textarea rows="4" cols="50" name="job_description"    readonly ><?php echo $row['job_description'] ?></textarea>
								</div>
							</div>	
							
						      <div class="col-md-4 col-sm-12">
								<div class="form-group">
									<label>Person Required</label>
									<input type="number" name="personRequired" class="form-control" readonly value="<?php echo $row['personRequired'] ?>">
								</div>
								</div>
								
								<div class="col-md-4 col-sm-12">
								<div class="form-group">
									<label>Position</label>
									<input type="text" name="position" class="form-control" readonly value="<?php echo $row['position'] ?>">
								</div>
								</div>
								<div class="col-md-4 col-sm-12">
								<div class="form-group">
									<label>Job Time</label>
									<input type="text" name="job_time" class="form-control" readonly value="<?php echo $row['job_time'] ?>">
								</div>
							</div>	
							
							<div class="col-md-4 col-sm-12">
								<div class="form-group">
									<label>Job Type</label>
									<input type="text" name="job_type" class="form-control" readonly value="<?php echo $row['job_type'] ?>">
								</div>
								</div>
								<div class="col-md-4 col-sm-12">
								<div class="form-group">
									<label>Place of Work</label>
									<input type="text" name="place_of_work" class="form-control" readonly value="<?php echo $row['place_of_work'] ?>">
								</div>
								</div>
								
								<div class="col-md-4 col-sm-12">
								<div class="form-group">
									<label>Education Level</label>
									<input type="text" name="education_level" class="form-control" readonly value="<?php echo $row['education_level'] ?>">
								</div>
								</div>
								

								<div class="col-md-4 col-sm-12">
								<div class="form-group">
									<label>Experience</label>
									<input type="number" step="any" name="experience" class="form-control"readonly value="<?php echo $row['experience']?>">
								</div>
							</div>	
								
								<div class="col-md-4 col-sm-12">
								<div class="form-group">
									<label>Salary Details</label>
									<input type="text" name="salary_details" class="form-control" readonly value="<?php echo $row['salary_details']?>">
								</div>
							</div>	
							<div class="col-md-4 col-sm-12">
								<div class="form-group">
									<label>Requested From</label>
									<input type="text" name="requested_from" class="form-control" readonly value="<?php echo $row['requested_from']?>">
								</div>
							</div>	
				         	<div class="col-md-4 col-sm-12">
								<div class="form-group">
									<label>Requested Date</label>
									<input type="date" name="requested_date" class="form-control" readonly value="<?php echo $row['requested_date'] ?>">
								</div>
								</div>
								<div class="col-md-4 col-sm-12">
								<div class="form-group">
									<label>Posted Date</label>
									<input type="date" name="posted_date" class="form-control" readonly value="<?php echo $row['posted_date'] ?>">
								</div>
								</div>
							<div class="col-md-4 col-sm-12">
								<div class="form-group">
									<label>Expired Date</label>
									<input type="date" name="expired_date" class="form-control" readonly value="<?php echo $row['expired_date'] ?>">
								</div>
							</div>	
							<div class="col-md-4 col-sm-12">
								<div class="form-group">
									<label>Photo</label>
									
									<img style="width:200px;height:130px" readonly src="../userPhoto/<?php if($row['photo']==""){echo "noImageAvailable.png";}else{echo $row['photo'];}?>" alt="no image exist">
									
								</div>
							</div>	
						</div>
						</form>
							
							
					</div>
							
				</div>
			</div>
		</div>
	</div>
		</div>
		
			<div class="modal-footer">
				<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
				
								
						</div>
						</div>
						</div>
						</div>
						
						
										<!-- modal edit class-->
										
		<div style="margin-left:250px" class="modal fade bs-example-modal-xl" id="updaterentprocess_modal<?php echo $row['job_id'] ?>" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
						<div class="modal-dialog modal-xl modal-dialog-centered">
						<div style="width:800px" class="modal-content">
						
						  <div style="width:800px" class="modal-body">
						  <div class="login-wrap d-flex align-items-center flex-wrap justify-content-center">
		                  <div class="container">
			              <div class="row align-items-center">
				<div class="col-md-20">
					<div class="pd-30 card-box mb-30">
					
					<div class="pull-center">
						<center><h4><p class="mb-60">Edit Job Detail</p></h4></center>
						</div>
					<form name="dept" method="post" enctype="multipart/form-data">
						<div class="row">
						
								
									
									<input type="hidden" name="job_id" class="form-control"  value="<?php echo $row['job_id'] ?>">
							
								<div class="col-md-8 col-sm-12">
								<div class="form-group">
									<label>Job Title</label>
									<input type="text" name="job_title" class="form-control" value="<?php echo $row['job_title'] ?>">
								</div>
								</div>
								<div class="col-md-12 col-sm-12">
								<div class="form-group">
									<label>Job Description</label><br>
									<textarea rows="4" cols="50" name="job_description"     ><?php echo $row['job_description'] ?></textarea>
								</div>
							</div>	
							
						    <div class="col-md-4 col-sm-12">
								<div class="form-group">
									<label>Person Required</label>
									<input type="number" name="personRequired" class="form-control"  value="<?php echo $row['personRequired'] ?>">
								</div>
								</div>
								<div class="col-md-4 col-sm-12">
								<div class="form-group">
									<label>Position</label>
									<input type="text" name="position" class="form-control"  value="<?php echo $row['position'] ?>">
								</div>
								</div>
								<div class="col-md-4 col-sm-12">
								<div class="form-group">
									<label>Job Time</label>
									<input type="text" name="job_time" class="form-control"  value="<?php echo $row['job_time'] ?>">
								</div>
							</div>	
							
							<div class="col-md-4 col-sm-12">
								<div class="form-group">
									<label>Job Type</label>
									<input type="text" name="job_type" class="form-control"  value="<?php echo $row['job_type'] ?>">
								</div>
								</div>
								<div class="col-md-4 col-sm-12">
								<div class="form-group">
									<label>Place of Work</label>
									<input type="text" name="place_of_work" class="form-control"  value="<?php echo $row['place_of_work'] ?>">
								</div>
								</div>
								
								<div class="col-md-6 col-sm-12">
								<div class="form-group">
												<label for="educationLevel">Education Level:</label>
												<select id="educationLevel" required name="education_level">
													<option value="HighSchool" <?php if($row['education_level']=="1"){echo "selected";}?>>High School Diploma</option>	
													<option value="Associate" <?php if($row['education_level']=="2"){echo "selected";}?>>Associate Degree</option>
													<option value="Bachelor" <?php if($row['education_level']=="3"){echo "selected";}?>>Bachelor's Degree</option>
													<option value="Master" <?php if($row['education_level']=="4"){echo "selected";}?>>Master's Degree</option>
													<option value="Doctorate" <?php if($row['education_level']=="5"){echo "selected";}?>>Doctorate (Ph.D.)</option>
													<!-- Add more options as needed -->
												</select>
									</div>
								</div>
								

								<div class="col-md-4 col-sm-12">
								<div class="form-group">
									<label>Experience</label>
									<input type="number" step="any" name="experience" class="form-control" value="<?php echo $row['experience']?>">
								</div>
							</div>	
								
								<div class="col-md-4 col-sm-12">
								<div class="form-group">
									<label>Salary Details</label>
									<input type="text" name="salary_details" class="form-control"  value="<?php echo $row['salary_details']?>">
								</div>
							</div>	
					
								<div class="col-md-4 col-sm-12">
								<div class="form-group">
									<label>Posted Date</label>
									<input type="date" name="posted_date" class="form-control"  value="<?php echo $row['posted_date'] ?>">
								</div>
								</div>
							<div class="col-md-4 col-sm-12">
								<div class="form-group">
									<label>Expired Date</label>
									<input type="date" name="expired_date" class="form-control"  value="<?php echo $row['expired_date'] ?>">
								</div>
							</div>	
							
							<div class="col-md-4 col-sm-12">
								<div class="form-group">
									<label>Photo</label>
									<img style="width:200px;height:130px" src="../userPhoto/<?php if($row['photo']==""){echo "noImageAvailable.png";}else{echo $row['photo'];}?>">
									
									<input type="file" name="photo" class="form-control">
								</div>
							</div>	
							
						</div>
						
				<div class="modal-footer">
				<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
				<button type="submit" name="updateJobInfo" class="btn btn-primary">Save changes</button>
								
						</div>
						</form>
							
							
					</div>
							
				</div>
			</div>
		</div>
	</div>
		</div>
		
			
						</div>
						</div>
						</div>
<?php


}
?>
								
							</tbody>
						</table>
					</div>
				</div>
				
				
	<script src="vendors/scripts/core.js"></script>
	<script src="vendors/scripts/script.min.js"></script>
	<script src="vendors/scripts/process.js"></script>
	<script src="vendors/scripts/layout-settings.js"></script>
	<script src="src/plugins/datatables/js/jquery.dataTables.min.js"></script>
	<script src="src/plugins/datatables/js/dataTables.bootstrap4.min.js"></script>
	<script src="src/plugins/datatables/js/dataTables.responsive.min.js"></script>
	<script src="src/plugins/datatables/js/responsive.bootstrap4.min.js"></script>
	<!-- buttons for Export datatable -->
	<script src="src/plugins/datatables/js/dataTables.buttons.min.js"></script>
	<script src="src/plugins/datatables/js/buttons.bootstrap4.min.js"></script>
	<script src="src/plugins/datatables/js/buttons.print.min.js"></script>
	<script src="src/plugins/datatables/js/buttons.html5.min.js"></script>
	<script src="src/plugins/datatables/js/buttons.flash.min.js"></script>
	<script src="src/plugins/datatables/js/pdfmake.min.js"></script>
	<script src="src/plugins/datatables/js/vfs_fonts.js"></script>
	<!-- Datatable Setting js -->
	<script src="vendors/scripts/datatable-setting.js"></script>
	<?php include("adminfooter.php"); ?>