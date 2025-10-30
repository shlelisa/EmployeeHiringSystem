<?php  include("adminHeader.php"); ?>				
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


// Include PHPMailer library
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'phpmailer/src/Exception.php';
require 'phpmailer/src/PHPMailer.php';
require 'phpmailer/src/SMTP.php';

// Initialize error messages
$mess = "";
$message="";
$todayDate=date("Y-m-d");
		 
					 
if(isset($_GET['id']))
{
	$id=$_GET['id'];
	$deletequery="DELETE FROM interview WHERE id='$id'";
	$rundeletequery=mysqli_query($conn,$deletequery);
	if($rundeletequery){
	  $message="deleted";
	}else{
		 $mess="not deleted";
		}
} 



if(isset($_POST['updateInterview'])){
	
	
	$id=$_POST['id'];
	$interview_date=$_POST['interview_date'];
	$interview_mark=$_POST['interview_mark'];
	$interviewer_id=$_POST['interviewer_id'];
	
	
	$updateInterview=mysqli_query($conn,"UPDATE interview SET interview_date='$interview_date', interview_mark='$interview_mark', interviewer_id='$interviewer_id' WHERE id='$id'");
	
	if($updateInterview){
		$message="Updated Successfully";
	}else{
		$mess=mysqli_error($updateInterview);
	}
	
}


if(isset($_POST['autoSelection'])){
	
	$watchlistCandidate=$_POST['watchlistCandidate'];
	$job_id=$_POST['job_id'];
	$interviewPassMark=$_POST['interviewPassMark'];
	
	
	$selectPer=mysqli_query($conn,"SELECT * FROM job WHERE job_id='$job_id'");
    $per=mysqli_fetch_array($selectPer);
	$personRequired=$per['personRequired'];
	
	$updateStatus=mysqli_query($conn,"UPDATE interview SET status='passed' WHERE job_id='$job_id' AND interview_mark  >= '$interviewPassMark'  ORDER BY interview_mark DESC LIMIT $personRequired");
	
	$watchlist=mysqli_query($conn,"UPDATE interview SET status='watchlist' WHERE status != 'passed' AND job_id='$job_id' AND interview_mark  >= '$interviewPassMark'  ORDER BY id ASC LIMIT $watchlistCandidate");
	if($watchlist)
	{
		
	}else{
		$mess=mysqli_error($conn);
	}
	
	
	
	
	if($updateStatus){
	
	$selectData=mysqli_query($conn,"SELECT * FROM interview WHERE status='passed' AND job_id='$job_id'");
	$numRows=mysqli_num_rows($selectData);
	
	
	
	if($numRows>0)
	{
		$selectDep=mysqli_query($conn,"SELECT * FROM job WHERE job_id='$job_id'");
	    $info=mysqli_fetch_array($selectDep);
		
		while($data=mysqli_fetch_array($selectData))
		{
			
			$selectPhoto=mysqli_query($conn,"SELECT * FROM user WHERE user_id='".$data['user_id']."'");
			$getPhoto=mysqli_fetch_array($selectPhoto);
			
		
			
			$insertQuery=mysqli_query($conn,"INSERT INTO employee(user_id,candidate_id,job_id,work_in,photo,role)
			VALUES('".$data['user_id']."','".$data['candidate_id']."','".$data['job_id']."','".$info['requested_from']."','".$getPhoto['photo']."','".$info['position']."')");
			
			if($insertQuery)
			{
				$message="ALL DONE";
			}else{
				$mess=mysqli_error($insertQuery);
			}
			
		}
	}else{
		$mess="No Person is Qualified for the Position";
	}
	}else{
		$mess=mysqli_error($updateStatus);
	}
	
	
		$updateStatus=mysqli_query($conn,"UPDATE interview SET status='failed' WHERE job_id='$job_id' AND status  != 'passed' AND status  != 'watchlist'");
        if($updateStatus)
		{
			
		}else{
			$mess=mysqli_error($updateStatus);
		}
	
	

}


if(isset($_GET['passed']))
{
	$passed=$_GET['passed'];
	
	$updateStatus=mysqli_query($conn,"UPDATE interview SET status='passed' WHERE id='$passed'");
	
	if($updateStatus)
	{
		$message="Update Success";
	}else{
		$mess=mysqli_error($updateStatus);
	}
}



if(isset($_GET['failed']))
{
	$failed=$_GET['failed'];
	
	$updateStatus=mysqli_query($conn,"UPDATE interview SET status='failed' WHERE id='$failed'");
	
	if($updateStatus)
	{
		$message="Update Success";
	}else{
		$mess=mysqli_error($updateStatus);
	}
}




if(isset($_GET['videoUserLink']) && isset($_GET['videoInterviewerLink']))
{
	$userLink=$_GET['videoUserLink'];
	$interviewerLink=$_GET['videoInterviewerLink'];
	
	function sendEmail($email, $userId)
{
    global $mess; // Access $mess variable within function scope

    try {
        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'cpalelisa@gmail.com';
        $mail->Password = 'xjasjwrafopzzafx';
        $mail->SMTPSecure = 'ssl';
        $mail->Port = 465;

        $mail->setFrom('cpalelisa@gmail.com');
        $mail->addAddress($email);
        $mail->isHTML(true);
        $mail->Subject = "Interview Notification";
        $mail->Body = "WELCOME TO THE INTERVIEW SESSION<br><a href=' https://meet.google.com/ghd-rfgm-pkb'>Click here</a>";
      
        $mail->send();
		$message="Message sent to Candidate AND Interviewer Successfully";
		if($mail->send()){
		 
		}
    } catch (Exception $e) {
        $mess = "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }
}

	
	
	
	
	
	$selectEmail = mysqli_query($conn, "SELECT * FROM interview WHERE interview_date = '$todayDate' AND user_id='$userLink' AND interviewer_id='$interviewerLink'");
	
	
	
	if ($selectEmail) {
    $numRows = mysqli_num_rows($selectEmail);

    if ($numRows > 0) {
        $value = mysqli_fetch_array($selectEmail);
		
            $userId = $value['user_id'];
            $interviewerId = $value['interviewer_id'];

            // Fetch candidate and interviewer email addresses
            $selectUserEmail = mysqli_query($conn, "SELECT email FROM user WHERE user_id = '$userId'");
            $selectInterviewerEmail = mysqli_query($conn, "SELECT email FROM user WHERE user_id = '$interviewerId'");

            if ($selectUserEmail && $selectInterviewerEmail) {
                $userEmail = mysqli_fetch_array($selectUserEmail)['email'];
                $interviewerEmail = mysqli_fetch_array($selectInterviewerEmail)['email'];

                // Send email to candidate
                sendEmail($userEmail, $userId);

                // Send email to interviewer
                sendEmail($interviewerEmail, $interviewerId);
            } else {
                $mess = "Failed to fetch email addresses for user_id: $userId and interviewer_id: $interviewerId";
            }
        
    } else {
        $mess = "No interviews scheduled within this days";
    }
} else {
    $mess = mysqli_error($selectEmail);
}

// Function to send email

// Output any error messages
echo $mess;	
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
				<div style="margin-left:300px;padding:50px;margin-right:30px;margin-top:30px" class="card-box mb-20">
					
					<div class="pd-2">
						<span style="color:red"><?php  echo $mess; ?></span>
					    <span style="color:black"><?php  echo $message; ?></span>
						<h4  style="text-align:center" class="text-blue h4">Interview Table Detail</h4>
						
					</div>
					<div class="pb-20">
						<table class="table hover multiple-select-row data-table-export nowrap">
						
							<thead>
								<tr>
								

									<th>ID</th>
									<th>Candidate ID</th>
									<th>User ID</th>
									<th>Job ID</th>
									<th>Interview Mark</th>
									<th>Interviewer ID</th>
									<th>Interview Date</th>
									<th>Status</th>
									<th>Action</th>
									
								</tr>
							</thead>
							<tbody>
							
<?php
$sql=mysqli_query($conn,"select * from interview");
$cnt=1;
while($row=mysqli_fetch_array($sql))
{
?>	
	
								<tr>
								    <td><?php echo htmlentities($row['id']);?></td>
									<td><?php echo htmlentities($row['candidate_id']);?></td>
									<td><?php echo htmlentities($row['user_id']);?></td>
									<td><?php echo htmlentities($row['job_id']);?></td>
									<td><?php echo htmlentities($row['interview_mark']);?></td>
									
									<td><?php echo htmlentities($row['interviewer_id']);?></td>
									
									<td><?php echo htmlentities($row['interview_date']);?></td>
									
									<td><?php echo htmlentities($row['status']);?></td>
							
									<td>
              						<div class="dropdown">
											<a class="btn btn-link font-24 p-0 line-height-1 no-arrow dropdown-toggle" href="#" role="button" data-toggle="dropdown">
												<i class="dw dw-more"></i>
											</a>
											<div class="dropdown-menu dropdown-menu-right dropdown-menu-icon-list">
											    <a class="dropdown-item" data-toggle="modal" type="button" data-target="#update_modal<?php echo $row['id']?>"><p style="color: royalblue;"><i class="fa fa-edit"></i> Edit</p></a> 
												
												
												<?php if($row['interview_mark'] !=""){ ?>
												<a class="dropdown-item" data-toggle="modal" type="button" data-target="#autoSelection<?php echo $row['job_id']?>"><p style="color: royalblue;"><i class="fa fa-check"></i> Auto Selection</p></a>
												
												<a class="dropdown-item" href="?passed=<?php echo $row['id']?>"><i class="fa fa-check-square"></i>Passed</a>
												
												<a class="dropdown-item" href="?failed=<?php echo $row['id']?>"><i class="fa fa-ban" aria-hidden="true"></i>Failed</a>
												
												<a class="dropdown-item" href="?post=<?php echo $row['job_id']?>"><i class="fa fa-ban" aria-hidden="true"></i>Post</a>
												
												<?php   } ?>
												
												
												<?php # if($row['interview_date']== $todayDate){ ?>
												
                                                <a class="dropdown-item" href="?videoUserLink=<?php echo $row['user_id']?>&videoInterviewerLink=<?php echo $row['interviewer_id']?>"><i class="fa fa-link" aria-hidden="true"></i>Send Interview Link</a>
 												<?php # } ?>
												

												
												<a class="dropdown-item" href="?id=<?php echo $row['id']?>"><i class="dw dw-delete"></i>Delete</a>
													
											</div>
										</div>
										</td>
										
										
										<!-- modal Auto Selection-->
		<div style="margin-left:300px" class="modal fade bs-example-modal-xl" id="autoSelection<?php echo $row['job_id']?>" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
						<div class="modal-dialog modal-xl modal-dialog-centered">
						
						<div style="width:500px" class="modal-content">
						
						  <div style="width:500px" class="modal-body">
						  <div class="login-wrap d-flex align-items-center flex-wrap justify-content-center">
		                  <div class="container">
			              <div class="row align-items-center">
				<div class="col-md-12">
					<div class="pd-20 card-box mb-30">
					<form name="dept" method="post" enctype="multipart/form-data">
					
					<div class="pull-center">
						<center><h4><p class="mb-30">Auto Selection</p></h4></center>
						</div>
						
						<div class="row">
					             <input type="hidden" name="job_id" class="form-control" readonly value="<?php echo $row['job_id']?>">
								<div class="col-md-12 col-sm-12">
								<div class="form-group">
									  <label>Interview Pass Mark</label>									
									  <input type="number" step="0.01" min="0" name="interviewPassMark" class="form-control">
								</div>
								</div>
								
								
								<div class="col-md-12 col-sm-12">
								<div class="form-group">
									  <label>Candidate on Watchlist</label>									
									  <input type="number" min="0" name="watchlistCandidate" class="form-control">
								</div>
								</div>
								
						</div>
						
						<div class="modal-footer">
				<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
				<button type="submit" name="autoSelection" class="btn btn-primary">Auto Selection</button>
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
						
						
						
											
										<!-- modal edit class-->
		<div style="margin-left:300px" class="modal fade bs-example-modal-xl" id="update_modal<?php echo $row['id']?>" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
						<div class="modal-dialog modal-xl modal-dialog-centered">
						
						<div style="width:800px" class="modal-content">
						
						  <div style="width:800px" class="modal-body">
						  <div class="login-wrap d-flex align-items-center flex-wrap justify-content-center">
		                  <div class="container">
			              <div class="row align-items-center">
				<div class="col-md-12">
					<div class="pd-20 card-box mb-30">
					<form name="dept" method="post" enctype="multipart/form-data">
					
					<div class="pull-center">
						<center><h4><p class="mb-30">Update Interview Information</p></h4></center>
						</div>
						
						<div class="row">
					             <input type="hidden" name="id" class="form-control" readonly value="<?php echo $row['id']?>">
								<div class="col-md-4 col-sm-12">
								<div class="form-group">
									  <label>Interview Mark</label>									
									  <input type="number" step="0.01" min="0" name="interview_mark" class="form-control" value="<?php echo $row['interview_mark']?>">
								</div>
								</div>
								<div class="col-md-4 col-sm-12">
								<div class="form-group">
									<label>Interviewer Id</label>
									<input type="number" name="interviewer_id" min="0" class="form-control" value="<?php echo $row['interviewer_id']?>">
								</div>
							</div>	
							
							<div class="col-md-4 col-sm-12">
								<div class="form-group">
									<label>Interview Date</label>
                                    <input type="date" name="interview_date" class="form-control" value="<?php echo $row['interview_date']; ?>">
								</div>
								</div>
	
						</div>
						
						<div class="modal-footer">
				<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
				<button type="submit" name="updateInterview" class="btn btn-primary">Save changes</button>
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
					
					
					
					
					
					
									
								</tr>
								
<?php  }?>
								
							</tbody>
						</table>
					</div>
				</div>
<!-- Export Datatable End -->
					<!-- js -->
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

<?php  include"adminfooter.php"; ?>