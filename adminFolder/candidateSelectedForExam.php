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

			 $mess="";
	         $message="";
	
	
	
	
	








            
if(isset($_GET['delete_id']))
{
	$id=$_GET['delete_id'];
	$deletequery="DELETE FROM selected_candidate_for_exam WHERE id='$id'";
	$rundeletequery=mysqli_query($conn,$deletequery);
	if($rundeletequery){
	  $message="deleted";
	}else{
		
		 $message="Error ".mysqli_connect_errno();
		}
} 
 

if(isset($_GET['failed']))
{
	$not_selected=$_GET['failed'];
	$deletequery="UPDATE selected_candidate_for_exam SET status='failed' WHERE id='$not_selected'";
	$rundeletequery=mysqli_query($conn,$deletequery);
	if($rundeletequery){
	  $mess="not_selected";
	}else{
		  
		 $message="Error ".mysqli_connect_errno();
		}
}

if(isset($_GET['passed']))
{
	
	
	$selected=$_GET['passed'];
	$update="UPDATE selected_candidate_for_exam SET status='passed' WHERE id='$selected'";
	$sel="SELECT user_id,job_id FROM selected_candidate_for_exam where id='$selected'";
	$query=mysqli_query($conn,$sel);
	$dat=mysqli_fetch_assoc($query);
	$user_id=$dat['user_id'];
	$job_id=$dat['job_id'];
	
	
	$selectquery=mysqli_query($conn,"SELECT * FROM user WHERE user_id='$user_id'");
	$fetchdata=mysqli_fetch_assoc($selectquery);
	$email=$fetchdata['email'];
	$update=mysqli_query($conn,$update);
	if($update){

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
    $mail->Body = "Congratulations, you are Passed  the exam you take in our company.";
	$mail->send();
     
	}else{
		 $message="Error ".mysqli_connect_errno();
		}
} 

if(isset($_POST['automaticSelection'])){
	
	
	$job_id=$_POST['job_id'];
	$personRequired=$_POST['personRequired'];
	$passMark=$_POST['passMark'];
	

$selectRequiredPerson=mysqli_query($conn,"SELECT * FROM selected_candidate_for_exam WHERE exam >= '$passMark' AND job_id='$job_id'");
$numRows=mysqli_num_rows($selectRequiredPerson);

if($numRows>0){
	
$selectCandidate = mysqli_query($conn, "UPDATE selected_candidate_for_exam SET status = 'passed'

WHERE exam >= '$passMark' AND job_id = '$job_id'
ORDER BY exam DESC
LIMIT $personRequired");


if($selectCandidate){	
$updateStatus = mysqli_query($conn, "UPDATE selected_candidate_for_exam SET status = 'failed' WHERE status != 'passed' AND job_id = '$job_id'");

}

if(!$selectCandidate){
	 $message="Error ".mysqli_error($selectCandidate);
}else{
		
$selCand=mysqli_query($conn,"SELECT * FROM selected_candidate_for_exam WHERE exam >= '$passMark' AND job_id='$job_id' AND status='passed'");
$numRow=mysqli_num_rows($selCand);

if($numRow >0){
	
	$selectPassed=mysqli_query($conn,"SELECT * FROM selected_candidate_for_exam WHERE job_id='$job_id' AND status='passed'");
	
	while($data=mysqli_fetch_array($selectPassed)){
		
		$insertToInterview=mysqli_query($conn,"INSERT INTO interview(candidate_id,user_id,job_id) VALUES('".$data['candidate_id']."','".$data['user_id']."','".$data['job_id']."')");
		if($insertToInterview){
			$message="Selected Candidate Registered to Interview Table";
		}else{
			$message=mysqli_error($insertToInterview);
		}
	}
	
}
	
	
	
	$selectUser=mysqli_query($conn,"SELECT * FROM selected_candidate_for_exam WHERE status='passed'");
	
	while($data=mysqli_fetch_array($selectUser)){
		
		#$userId=$data['user_id'];
		
		$selectEmail=mysqli_query($conn,"SELECT * FROM user WHERE user_id='".$data['user_id']."'");
		
		while($info=mysqli_fetch_array($selectEmail)){
		
	   $email=$info['email'];
	
	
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
    $mail->Body = "Congratulations, you are Passed  the exam you take in our company.";
	$mail->send();
}
	
}
	
}
	
}else{
	$message="No person is qualified for the position";
}
	
	
	
	
	
}

if(isset($_POST['updateExam'])){
	
	$id=$_POST['id'];
	$exam=$_POST['exam'];
	
	
	$updateExam=mysqli_query($conn,"UPDATE selected_candidate_for_exam SET exam='$exam' WHERE id='$id'");
	
	if($updateExam){
		$message="Exam Value Updated For Candidate ".$id;
	}else{
		$message=mysqli_error($updateExam);
	}
}


if(isset($_POST['updateInterview'])){
	
	$id=$_POST['id'];
	$interview=$_POST['interview'];
	
	
	$updateInterview=mysqli_query($conn,"UPDATE selected_candidate_for_exam SET interview='$interview' WHERE id='$id'");
	
	if($updateInterview){
		$message="Interview Value Updated For Candidate ".$id;
	}else{
		$message=mysqli_error($updateInterview);
	}
}


if (isset($_GET['post'])) {
	
    $job_id = $_GET['post'];
    $data="";
    // Select all candidates who passed for the given job_id
    $selectPassedCandidate = mysqli_query($conn, "SELECT user_id FROM selected_candidate_for_exam WHERE status='passed' AND job_id='$job_id'");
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
								    <th>ID</th>
								 	<th>Candidate_id</th>
									<th>User_id</th>
									<th>job_id</th>
									<th>Exam</th>
									<th>Status</th>
									<th>Action</th>
									
								</tr>
							</thead>
							<tbody>
							
<?php
$sql=mysqli_query($conn,"select * from selected_candidate_for_exam ");

while($row=mysqli_fetch_array($sql))
{
?>	
	
								<tr>
								   <td><?php echo htmlentities($row['id']);?></td>
								    <td><?php echo htmlentities($row['candidate_id']);?></td>
								    <td><?php echo htmlentities($row['user_id']);?></td>
									<td><?php echo htmlentities($row['job_id']);?></td>
									<td><?php echo htmlentities($row['exam']);?></td>	
									<td><?php echo htmlentities($row['status']);?></td>
									
								
									<td>
              						<div class="dropdown">
											<a class="btn btn-link font-24 p-0 line-height-1 no-arrow dropdown-toggle" href="#" role="button" data-toggle="dropdown">
												<i class="dw dw-more"></i>
											</a>
											<div class="dropdown-menu dropdown-menu-right dropdown-menu-icon-list">
											
											 <!--  <a class="dropdown-item" data-toggle="modal" type="button" data-target="#view_modal<?php echo $row['candidate_id']?>"><p style="color: royalblue;"><i class="fa fa-eye"></i> View</p></a>
												-->
												<!-- HTML code with the modal trigger -->
												  <a class="dropdown-item" data-toggle="modal" type="button" data-target="#updateModal<?php echo $row['id']?>"><p style="color: royalblue;"><i class="fa fa-check" aria-hidden="true"></i> Update Exam</p></a>
												
												<?php if($row['exam']!=""){ ?>
												
												<a class="dropdown-item" data-toggle="modal" type="button" data-target="#automaticSelection<?php echo $row['job_id']?>"><p style="color: royalblue;"><i class="fa fa-check" aria-hidden="true"></i> Automatic Selection</p></a>
												<a class="dropdown-item" href="?passed=<?php echo $row['id']?>"><i class="fa fa-check-square"></i>Passed</a>
												
												<a class="dropdown-item" href="?failed=<?php echo $row['id']?>"><i class="fa fa-ban" aria-hidden="true"></i>Failed</a>
												<a class="dropdown-item" href="?post=<?php echo $row['job_id']?>"><i class="fa fa-ban" aria-hidden="true"></i>Post</a>
<?php   } ?>
												
	
												<a class="dropdown-item" href="?delete_id=<?php echo $row['id']?>"><i class="dw dw-delete"></i>Delete</a>
													
											</div>
										</div>
										</td>
									
									
					              
				
								</tr>

<!-- Update Data modal -->

<div style="margin-left:300px" class="modal fade bs-example-modal-xl"  id="updateModal<?php echo $row['id']?>"  tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
						<div class="modal-dialog modal-xl modal-dialog-centered">
						<div style="width:500px" class="modal-content">
						
						  <div style="width:500px" class="modal-body">
						  <div class="login-wrap d-flex align-items-center flex-wrap justify-content-center">
		                  <div class="container">
			 <div class="row align-items-center">
				<div class="col-md-20">
					<div class="pd-30 card-box mb-30">
					
					<div class="pull-center">
						<center><h4><p class="mb-60">Update Candidate Data</p></h4></center>
						</div>
					<form name="dept" method="post" enctype="multipart/form-data">
						<div class="row">
                              <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
							  
                              <div class="col-md-6 col-sm-12">
								<div class="form-group">
									<label>Exam Mark</label>
									<input type="number" name="exam" min="0" required step="0.01" autocomplete="off">
								</div>
								</div>
								
								
								
				         	  </div>
							  <div class="modal-footer">
				              <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>				             
				              <button type="submit" name="updateExam" class="btn btn-primary">Update Exam</button>
								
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
						
						
						

						
						
						
<!-- Automatic Selection -->
<div style="margin-left:300px" class="modal fade bs-example-modal-xl"  id="automaticSelection<?php echo $row['job_id']?>"  tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
						<div class="modal-dialog modal-xl modal-dialog-centered">
						<div style="width:800px" class="modal-content">
						
						  <div style="width:800px" class="modal-body">
						  <div class="login-wrap d-flex align-items-center flex-wrap justify-content-center">
		                  <div class="container">
			 <div class="row align-items-center">
				<div class="col-md-20">
					<div class="pd-30 card-box mb-30">
					
					<div class="pull-center">
						<center><h4><p class="mb-60">Select Candidate Who passed Exam Automatically</p></h4></center>
						</div>
					<form name="dept" method="post" enctype="multipart/form-data">
						<div class="row">
                              <input type="hidden" name="job_id" value="<?php echo $row['job_id']; ?>">
							  
                              <div class="col-md-6 col-sm-12">
								<div class="form-group">
									<label>Pass Mark</label>
									<input type="number" name="passMark" min="0" required step="0.01" autocomplete="off">
								</div>
								</div>
								
								
								<div class="col-md-6 col-sm-12">
								<div class="form-group">
									<label>Person Required</label>
									
									<input type="number" name="personRequired" value="0" class="form-control"  min="0">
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