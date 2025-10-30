<?php  include"adminHeader.php"; ?>
				
<head>
	<!-- Basic Page Info -->
	<meta charset="utf-8">

	<!-- Site favicon -->
	<link rel="apple-touch-icon" sizes="180x180" href="vendors/images/apple-touch-icon.png">
	<link rel="icon" type="image/png" sizes="32x32" href="vendors/images/favicon-32x32.png">
	<link rel="icon" type="image/png" sizes="16x16" href="vendors/images/favicon-16x16.png">


	<!-- CSS -->
	<link rel="stylesheet" type="text/css" href="vendors/styles/core.css">
	<link rel="stylesheet" type="text/css" href="vendors/styles/icon-font.min.css">
	<link rel="stylesheet" type="text/css" href="src/plugins/datatables/css/dataTables.bootstrap4.min.css">
	<link rel="stylesheet" type="text/css" href="src/plugins/datatables/css/responsive.bootstrap4.min.css">
	<link rel="stylesheet" type="text/css" href="vendors/styles/style.css">

	
</head>
			<?php  
			 include("connection.php");
			 
			 
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'phpmailer/src/Exception.php';
require 'phpmailer/src/PHPMailer.php';
require 'phpmailer/src/SMTP.php';

	function decryptData($data, $key) {
    $data = base64_decode($data);
    $cipher = "aes-256-cbc";
    $ivlen = openssl_cipher_iv_length($cipher);
    $iv = substr($data, 0, $ivlen);
    $ciphertext = substr($data, $ivlen);
    return openssl_decrypt($ciphertext, $cipher, $key, $options=0, $iv);
}
			 
			 
			 
			 $mess="";
	         $message="";
	         $eduLevel="";
	
	
	if(isset($_POST['automaticSelection'])) {
    $candidate_id = $_POST['candidate_id'];
    $personRequired = $_POST['personRequired'];
    
    $selectCandidate = mysqli_query($conn, "SELECT * FROM candidate WHERE candidate_id='$candidate_id'");
    
    if($selectCandidate) {
		
		
		
        $row = mysqli_fetch_array($selectCandidate);
        $job_id = $row['job_id'];
        $selectJob=mysqli_query($conn,"SELECT * FROM job WHERE job_id='$job_id'");
		
		while($data=mysqli_fetch_array($selectJob)){
		
		$experience=$data['experience'];
		$education_level=$data['education_level'];
              
		if($education_level=="1"){
			$eduLevel=1;
		}
		if($education_level=="2"){
			$eduLevel=2;
		}
		if($education_level=="3"){
			$eduLevel=3;
		}
		if($education_level=="4"){
			$eduLevel=4;
		}
		if($education_level=="5"){
			$eduLevel=5;
		}
		
		
 $selectRows = mysqli_query($conn, "SELECT * FROM candidate WHERE job_id='$job_id' AND experience >= '$experience' AND education_level >= '$eduLevel'");
 $rows=mysqli_num_rows($selectRows);
if($rows>0){
        // Select candidates with the highest CGPA for the job
        $selectCand = mysqli_query($conn, "UPDATE candidate SET status='selected' WHERE job_id='$job_id' AND experience >= '$experience' AND education_level >= '$eduLevel' ORDER BY cgpa DESC LIMIT $personRequired");
    }else{
		$message ="NO Person is qualified for the position";
	}
	}

if($selectCand) {
	$selectEmail=mysqli_query($conn,"SELECT u.email FROM user u JOIN candidate c ON u.user_id = c.user_id WHERE c.status = 'selected'");
	
	
    $num=mysqli_num_rows(mysqli_query($conn,"SELECT * FROM candidate WHERE status='selected'"));
		
	if($num>0)	{
		
		
     $selectCandidateData=mysqli_query($conn, "SELECT * FROM candidate WHERE status = 'selected'");
     while($selectCandidate = mysqli_fetch_array($selectCandidateData)){
		 
	$insertSelectedCandidate = mysqli_query($conn, "INSERT INTO selected_candidate_for_exam (candidate_id, user_id, job_id) VALUES ('" . $selectCandidate['candidate_id'] . "', '" . $selectCandidate['user_id'] . "', '" . $selectCandidate['job_id'] . "')");
	
	
	if(!$insertSelectedCandidate){
		$message=mysqli_error($insertSelectedCandidate);
	}
		
		
		
		
	while($data=mysqli_fetch_array($selectEmail)){
		
		
		
				
	$mail = new PHPMailer(true);
	
	$mail->isSMTP();
	$mail->Host = 'smtp.gmail.com';
	$mail->SMTPAuth ='true';
	$mail->Username ='cpalelisa@gmail.com';
	$mail->Password = 'xjasjwrafopzzafx';
	$mail->SMTPSecure = 'ssl';
    $mail->Port =465;
	
	$mail->setFrom('cpalelisa@gmail.com');
	
	$mail->addAddress($data['email']);
	
	$mail->isHTML(true);
	
	$mail->Subject ="Congratulation";
$mail->Body = "Congratulations! We're thrilled to inform you that you've been selected for the position you applied for at our company.

To learn more about the next steps and complete the onboarding process, please click the link below:

<a href='http://10.160.22.190:8080/employee-hiring/selectedCandidate.php?job_id=".$job_id."'>Click here to access your onboarding information</a>";


	 $mail->send();
	 $message = "Selection Success";	
	 
	 
	}

		}
		
		
	}else{
		$message="No Person is Selected";
		
	}
		
		
	 
        } else {
            $message = mysqli_error($conn);
        }
    } else {
        $message = mysqli_error($conn);
    }
	
	
	
}

	
	
	
	
	
	
 if (isset($_GET['notification']))
{
    $notification = $_GET['notification'];
    $notificationQuery = "UPDATE candidate SET see='yes' WHERE candidate_id='$notification'";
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
            
if(isset($_GET['delete_id']))
{
	$id=$_GET['delete_id'];
	$deletequery="DELETE FROM candidate WHERE candidate_id='$id'";
	$rundeletequery=mysqli_query($conn,$deletequery);
	if($rundeletequery){
	  $message="deleted";
	}else{
		
		 $message="Error ".mysqli_connect_errno();
		}
} 
 

if(isset($_GET['not_selected']))
{
	$not_selected=$_GET['not_selected'];
	$deletequery="UPDATE candidate SET status='not_selected' WHERE candidate_id='$not_selected'";
	$rundeletequery=mysqli_query($conn,$deletequery);
	if($rundeletequery){
	  $mess="not_selected";
	}else{
		  
		 $message="Error ".mysqli_connect_errno();
		}
}

if(isset($_GET['selected']))
{
	
	$selected=$_GET['selected'];
	$update="UPDATE candidate SET status='selected' WHERE candidate_id='$selected'";
	$sel="SELECT user_id,job_id FROM candidate where candidate_id='$selected'";
	$query=mysqli_query($conn,$sel);
	$dat=mysqli_fetch_assoc($query);
	$user_id=$dat['user_id'];
	$job_id=$dat['job_id'];
	
	
	$selectquery=mysqli_query($conn,"SELECT * FROM user WHERE user_id='$user_id'");
	$fetchdata=mysqli_fetch_assoc($selectquery);
	$email=$fetchdata['email'];
	$update=mysqli_query($conn,$update);
	if($update){
		
		
	$insertSelectedCandidate=mysqli_query($conn,"INSERT INTO selected_candidate_for_exam(candidate_id,user_id,job_id)VALUES('$selected','$user_id','$job_id')");
	if(!$insertSelectedCandidate){
		$message=mysqli_error($insertSelectedCandidate);
	}

	$mail = new PHPMailer(true);
	
	$mail->isSMTP();
	$mail->Host = 'smtp.gmail.com';
	$mail->SMTPAuth ='true';
	$mail->Username ='cpalelisa@gmail.com';
	$mail->Password = 'xjasjwrafopzzafx';
	$mail->SMTPSecure = 'ssl';
    $mail->Port =465;
	
	$mail->setFrom('cpalelisa@gmail.com');
	
	$mail->addAddress($email);
	
	$mail->isHTML(true);
	
	$mail->Subject ="Congratulation";
    $mail->Body = "Congratulations, you are selected for the job you applied for in our company.";
	$mail->send();
				
				
				
				
				
           
	}else{
		 $message="Error ".mysqli_connect_errno();
		}
} 


if (isset($_GET['post'])) {
	
    $job_id = $_GET['post'];
    $data="";
    // Select all candidates who passed for the given job_id
    $selectPassedCandidate = mysqli_query($conn, "SELECT user_id FROM candidate WHERE status='passed' AND job_id='$job_id'");
    $selectJobTitle = mysqli_query($conn, "SELECT * FROM job WHERE job_id='$job_id'");
	
	// Check if query execution was successful
    if (!$selectJobTitle) {
        die("Error fetching passed job: " . mysqli_error($conn));
    }else{
		$data=mysqli_fetch_assoc($selectJobTitle);
	}
	
    // Check if query execution was successful
    if (!$selectPassedCandidate) {
        die("Error fetching passed candidates: " . mysqli_error($conn));
    }

    // Initialize description and title
    $description = "";
    $title = "";

    // Fetch candidate details and construct description
    while ($row = mysqli_fetch_assoc($selectPassedCandidate)) {
        $user_id = $row['user_id'];
        if (empty($title)) {
            $title = $data['job_title']; // Fetch the title from the first candidate row
        }

        // Fetch user details using user_id
        $selectUser = mysqli_query($conn, "SELECT fname, lname FROM user WHERE user_id='$user_id'");
        if ($selectUser) {
            $userRow = mysqli_fetch_assoc($selectUser);
            $description .= $userRow['fname'] . " " . $userRow['lname'] . ", "; // Append user name to description
        } else {
            echo '<script type="text/javascript">
                    alert("Error fetching user details: ' . mysqli_error($conn) . '");
                  </script>';
        }
    }

    // Remove the trailing comma and space from description
    $description = rtrim($description, ", ");

    // Prepare the insert query for the news table
    $photo = 'noimage.png'; // You can customize the photo as per your requirement
    $date = date('Y-m-d H:i:s'); // Current date and time

    $insertNewsQuery = "INSERT INTO news (title, description, photo, date) VALUES ('$title', '$description', '$photo', '$date')";

    // Execute the insert query
    $insertNews = mysqli_query($conn, $insertNewsQuery);

    // Check if the insertion was successful
    if ($insertNews) {
        echo '<script type="text/javascript">
                alert("News entry created successfully.");
              </script>';
    } else {
        echo '<script type="text/javascript">
                alert("Error creating news entry: ' . mysqli_error($conn) . '");
              </script>';
    }
}


?>




				<!-- Export Datatable start -->
				<br><br><br>
				<div style="margin-left:300px;padding:50px;margin-right:30px;margin-top:30px"class="card-box mb-20">
					
					<div class="pd-2">
					    <span><?php  echo $message; ?></span>
						<h4 style="text-align:center" class="text-blue h4">Candidate Detail</h4>
					</div>
					<div class="pb-20">
						<table class="table hover multiple-select-row data-table-export nowrap">
						
							<thead>
								<tr>
								 	<th>Candidate_id</th>
									<th>User_id</th>
									<th>job_id</th>
									
									<th>resume</th>
									<th>cover_letter</th>
									<th>experience</th>
									<th>education_level</th>
									
									<th>cgpa</th>
									<th>applied_date</th>
									<th>Status</th>
									
									<th>Action</th>
									
								</tr>
							</thead>
							<tbody>
							
<?php
$sql=mysqli_query($conn,"select * from candidate ORDER BY job_id DESC");

while($row=mysqli_fetch_array($sql))
{
?>	
	
								<tr>
								    <td><?php echo htmlentities($row['candidate_id']);?></td>
								    <td><?php echo htmlentities($row['user_id']);?></td>
									 <td><?php echo htmlentities($row['job_id']);?></td>
									  <td><?php echo  substr($row['resume'],0,5);?></td>
									   <td><?php echo  substr($row['cover_letter'],0,5);?></td>
									    <td><?php echo htmlentities($row['experience']);?></td>
										 <td>
										 <?php if($row['education_level']=="1"){
											 echo "HighSchool";
										 }else if($row['education_level']=="2"){
											  echo "Associate";
										 }else if($row['education_level']=="3"){
											  echo "Bachelor";
										 }else if($row['education_level']=="4"){
											  echo "Master";
										 }else{
											  echo "Doctorate";
										 }?></td>
										 
										   <td><?php echo htmlentities($row['cgpa']);?></td>
										    <td><?php echo htmlentities($row['applied_date']);?></td> 
											<td><?php echo htmlentities($row['status']);?></td>
									
								
									<td>
              						<div class="dropdown">
											<a class="btn btn-link font-24 p-0 line-height-1 no-arrow dropdown-toggle" href="#" role="button" data-toggle="dropdown">
												<i class="dw dw-more"></i>
											</a>
											<div class="dropdown-menu dropdown-menu-right dropdown-menu-icon-list">
											
											   <a class="dropdown-item" data-toggle="modal" type="button" data-target="#view_modal<?php echo $row['candidate_id']?>"><p style="color: royalblue;"><i class="fa fa-eye"></i> View</p></a>
												
												<!-- HTML code with the modal trigger -->
												<a class="dropdown-item" data-toggle="modal" data-target="#automaticSelection<?php echo $row['candidate_id']?>"><p style="color: royalblue;"><i class="fa fa-check" aria-hidden="true"></i> Automatic Selection</p></a>
												
												<a class="dropdown-item" href="?selected=<?php echo $row['candidate_id']?>"><i class="fa fa-check-square"></i>Selected</a>
												
												<a class="dropdown-item" href="?not_selected=<?php echo $row['candidate_id']?>"><i class="fa fa-ban" aria-hidden="true"></i>Not selected</a>
												
												<a class="dropdown-item" href="?post=<?php echo $row['job_id']?>"><i class="fa fa-ban" aria-hidden="true"></i>Post</a>
													
												<a class="dropdown-item" href="?delete_id=<?php echo $row['candidate_id']?>"><i class="dw dw-delete"></i>Delete</a>
													
											</div>
										</div>
										</td>
									
									
					              
				
								</tr>

<div style="margin-left:300px" class="modal fade bs-example-modal-xl" id="view_modal<?php echo $row['candidate_id']?>" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
						<div class="modal-dialog modal-xl modal-dialog-centered">
						<div style="width:800px" class="modal-content">
						
						  <div style="width:800px" class="modal-body">
						  <div class="login-wrap d-flex align-items-center flex-wrap justify-content-center">
		                  <div class="container">
			 <div class="row align-items-center">
				<div class="col-md-20">
					<div class="pd-30 card-box mb-30">
					
					<div class="pull-center">
						<center><h4><p class="mb-60">View User Information</p></h4></center>
						</div>
					<form name="dept" method="post" enctype="multipart/form-data">
						<div class="row">
						
							
								<div class="col-md-4 col-sm-12">
								<div class="form-group">
									<label>User Id</label>
									<input type="text" name="fname" class="form-control"readonly value="<?php echo $row['user_id']?>">
								</div>
								</div>
								<div class="col-md-4 col-sm-12">
								<div class="form-group">
									<label>Job Id</label>
									<input type="text" name="lname" class="form-control" readonly value="<?php echo $row['job_id']?>">
								</div>
								</div>
								<div class="col-md-4 col-sm-12">
								<div class="form-group">
									<label>Experience</label>
									<input type="text" name="gender" class="form-control"readonly value="<?php echo $row['experience']?>">
								</div>
							</div>	
							
							<div class="col-md-4 col-sm-12">
								<div class="form-group">
									<label>Education Level</label>
									<input type="text" name="phone" class="form-control" readonly value="<?php echo $row['education_level']?>">
								</div>
								</div>
								<div class="col-md-4 col-sm-12">
								<div class="form-group">
									<label>CGPA</label>
									<input type="text" name="email" class="form-control" readonly value="<?php echo $row['cgpa']?>">
								</div>
								</div>
								<div class="col-md-4 col-sm-12">
								<div class="form-group">
									<label>Applied date</label>
									<input type="date" name="username" class="form-control" readonly value="<?php echo $row['applied_date']?>">
								</div>
							</div>	
							<div class="col-md-4 col-sm-12">
								<div class="form-group">
									<label>Status</label>
									<input type="text" name="password" class="form-control" readonly value="<?php echo $row['status']?>">
								</div>
							</div>	
							
							
							
							
<div class="col-md-4 col-sm-12">
  <div class="form-group">
    <label>Cover Letter</label><br>
    <a href="download.php?file=<?php echo 'cover_letter'; ?>&id=<?php echo $row['candidate_id']; ?>" target="_blank">View Cover Letter</a>
  </div>
</div>

<div class="col-md-4 col-sm-12">
  <div class="form-group">
    <label>Resume/CV</label><br>
    <a href="download.php?file=<?php echo 'resume'; ?>&id=<?php echo $row['candidate_id']; ?>" target="_blank">View Resume/CV</a>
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
											
<div style="margin-left:300px" class="modal fade bs-example-modal-xl"  id="automaticSelection<?php echo $row['candidate_id']?>"  tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
						<div class="modal-dialog modal-xl modal-dialog-centered">
						<div style="width:500px" class="modal-content">
						
						  <div style="width:500px" class="modal-body">
						  <div class="login-wrap d-flex align-items-center flex-wrap justify-content-center">
		                  <div class="container">
			 <div class="row align-items-center">
				<div class="col-md-20">
					<div class="pd-30 card-box mb-30">
					
					<div class="pull-center">
						<center><h4><p class="mb-60">Select Candidate Automatically</p></h4></center>
						</div>
					<form name="dept" method="post" enctype="multipart/form-data">
						<div class="row">


                              <input type="hidden" name="candidate_id" value="<?php echo $row['candidate_id']; ?>">
                                 
                           

                              <div class="col-md-6 col-sm-12">
								<div class="form-group">
									<label>Person Required</label>
									<input type="number" name="personRequired" class="form-control" required min="1">
								</div>
								</div>
				         	</div>
							
							
							
							  <div class="modal-footer">
				              <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>				             
				              <button type="submit" name="automaticSelection" class="btn btn-primary">Select Automatically</button>
								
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
											

<?php  }?>
								
							</tbody>
						</table>
					</div>
				</div>
				<!-- Export Datatable End -->
		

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
	<script src="vendors/scripts/datatable-setting.js"></script></body>

<?php  include("adminfooter.php"); ?>