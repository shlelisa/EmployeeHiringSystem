    <link rel="stylesheet" href="assets/css/plugins.css">
    <link rel="stylesheet" href="assets/css/colors.css">
    <link rel="stylesheet" href="style.css">
	   <link href="https://fonts.googleapis.com/css?family=Playfair+Display:400,400i,700,700i,900,900i%7cPoppins:300,400,500,600,700" rel="stylesheet">   
    
		<link rel="stylesheet" type="text/css" href="adminFolder/vendors/styles/core.css">
	<link rel="stylesheet" type="text/css" href="adminFolder/vendors/styles/icon-font.min.css">
	<link rel="stylesheet" type="text/css" href="adminFolder/src/plugins/datatables/css/dataTables.bootstrap4.min.css">
	<link rel="stylesheet" type="text/css" href="adminFolder/src/plugins/datatables/css/responsive.bootstrap4.min.css">
	<link rel="stylesheet" type="text/css" href="adminFolder/vendors/styles/style.css">


 	<?php  
	session_start();
	include_once"connection.php";
	
$mess="";
$message="";

	

	if (isset($_SESSION['alogin'])) {
    $user_id = $_SESSION['alogin'];
    $job_id = isset($_GET['job_id']) ? $_GET['job_id'] : null;
	
	
    $selectEmp = mysqli_query($conn,"SELECT * FROM user WHERE user_id = '$user_id'");
	$getData=mysqli_fetch_array($selectEmp);
	
	if($getData['role']=="department_head" ||  $getData['role']=="college_dean" ||  $getData['role']=="academic_staff" ||  $getData['role']=="hrm_manager" ||  $getData['role']=="ITadmin")
	{
		echo '<script>alert("You are already our company employee.");</script>';
        echo '<script type="text/javascript">window.location="jobVacancy.php"; </script>';
        exit();
	}
	

  


    // Check if the user is an employee
    $employeeStmt = $conn->prepare("SELECT * FROM employee WHERE user_id = ?");
    $employeeStmt->bind_param("s", $user_id);
    $employeeStmt->execute();
    $employeeResult = $employeeStmt->get_result();

    if ($employeeResult->num_rows > 0) {
        echo '<script>alert("You are already our company employee.");</script>';
        echo '<script type="text/javascript">window.location="jobVacancy.php"; </script>';
        exit();
    }

    // Check if the user has already applied for the job
    if ($job_id) {
        $candidateStmt = $conn->prepare("SELECT * FROM candidate WHERE user_id = ? AND job_id = ?");
        $candidateStmt->bind_param("ss", $user_id, $job_id);
        $candidateStmt->execute();
        $candidateResult = $candidateStmt->get_result();

        if ($candidateResult->num_rows > 0) {
            echo '<script>alert("You have already applied for the position.");</script>';
            echo '<script type="text/javascript">window.location="jobVacancy.php"; </script>';
            exit();
        }
    }
} else {
    echo '<script>alert("Please log in first.");</script>';
    echo '<script type="text/javascript">window.location="login.php"; </script>';
    exit();
}

// Close the prepared statements and the database connection
if (isset($employeeStmt)) {
    $employeeStmt->close();
}
if (isset($candidateStmt)) {
    $candidateStmt->close();
}
	




	$page="";
	$message="";
	
	$photo="";
	$username="";
	$eduLevel="";
	
	if(!isset($_SESSION['skill'])){
		$_SESSION['skill']="";
	}
	if(!isset($_SESSION['cgpa'])){
		$_SESSION['cgpa']="";
	}
	if(!isset($_SESSION['education_level'])){
		$_SESSION['education_level']="";
	}
	if(!isset($_SESSION['resume'])){
		$_SESSION['resume']="";
	}
	if(!isset($_SESSION['letter'])){
		$_SESSION['letter']="";
	}
	if(!isset($_SESSION['experience'])){
		$_SESSION['experience']="";
	}
	
	
	
	
// Function to encrypt data
function encryptData($data, $key) {
  $cipher = "aes-256-cbc";
  $ivlen = openssl_cipher_iv_length($cipher);
  $iv = openssl_random_pseudo_bytes($ivlen);
  $ciphertext = openssl_encrypt($data, $cipher, $key, $options=0, $iv);
  return base64_encode($iv.$ciphertext);
}

// ... rest of the code ...

if(isset($_POST['apply'])) {
  $resume = $_FILES['resume']['name'];
  $letter = $_FILES['letter']['name'];
  $experience = $_POST['experience'];

  $education_level = mysqli_real_escape_string($conn, $_POST['educationLevel']);

$eduLevel = 0; // Initialize $eduLevel to 0 (default)

switch($education_level) {
  case "HighSchool": $eduLevel = 1; break;
  case "Associate": $eduLevel = 2; break;
  case "Bachelor": $eduLevel = 3; break;
  case "Master": $eduLevel = 4; break;
  case "Doctorate": $eduLevel = 5; break;
}

  $skill = mysqli_real_escape_string($conn, $_POST['skill']);
  $cgpa = mysqli_real_escape_string($conn, $_POST['cgpa']);
  $user_id = $_SESSION['alogin'];
  $job_id = $_GET['job_id'] ?? 0; // Using null coalescing operator to provide default value
  $currentDate = date("Y-m-d");

  if(empty($user_id)) {
     echo '<script type="text/javascript">window.location="login.php"; </script>';
  }

  // Read file contents
  $resumeContent = file_get_contents($_FILES['resume']['tmp_name']);
  $letterContent = file_get_contents($_FILES['letter']['tmp_name']);

  $encryptionKey = '2024-software-engineering-GC'; // Change to your key

  // Encrypt file contents
  $encryptedResumeContent = encryptData($resumeContent, $encryptionKey);
  $encryptedLetterContent = encryptData($letterContent, $encryptionKey);

  // Save encrypted files using original filenames
  $resumeFilePath = "userResumes/" . $resume;
  $letterFilePath = "userResumes/" . $letter;

  // Ensure the directory exists
  $directory = dirname($resumeFilePath);
  if (!is_dir($directory)) {
    mkdir($directory, 0755, true);
  }

  if (file_put_contents($resumeFilePath, $encryptedResumeContent) !== false && file_put_contents($letterFilePath, $encryptedLetterContent) !== false) {
    // Insert data into the database
    $query = "INSERT INTO candidate (see, user_id, job_id, cgpa, skill_and_qualification, education_level, experience, cover_letter, resume, status, applied_date)
                VALUES ('no', ?, ?, ?, ?, ?, ?, ?, ?, 'applied', ?)";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, 'iisssisss', $user_id, $job_id, $cgpa, $skill, $eduLevel, $experience, $letter, $resume, $currentDate);

    if(mysqli_stmt_execute($stmt)) {
      echo '<script>alert("Application Sent Successfully, Wait for the Feedback!");</script>';
      echo '<script type="text/javascript">window.location="profile.php?applicationSent=Wait the Feedback!"; </script>';
    } else {
      $mess= "Error: " . mysqli_stmt_error($stmt);
    }

    mysqli_stmt_close($stmt);
  } else {
    $mess= "Sorry, there was an error saving the encrypted files.";
  }
}

	?>

	
	

<div  style="margin-top:20px; margin-left:32%" class="col-md-4">
                    <div class="apartment-sidebar">                    
        				<div class="widget_rental_search clerafix">					
        					<div class="form-border gradient-border">
						
        						<form method="post" enctype="multipart/form-data" onSubmit="trimInput();" class="advance_search_query booking-form">
        							<div class="form-bg seven">
        								<div class="form-content">
                                            <h2 style="text-align:center" class="form-title">Apply For Job</h2>
											
											<div class="form-group">
												<label for="educationLevel">Education Level:</label>
												<select id="educationLevel" required name="educationLevel">
													

													<option value="" <?php if($_SESSION['education_level']==0){}?> disabled selected>Select Education Level</option>
													<option value="HighSchool" <?php if($_SESSION['education_level']=="HighSchool"){echo "selected";}?>> High School Diploma</option>
													<option value="Associate" <?php if($_SESSION['education_level']=="Associate"){echo "selected";}?>> Associate Degree</option>
													<option value="Bachelor" <?php if($_SESSION['education_level']=="Bachelor"){echo "selected";}?>> Bachelor's Degree</option>
													<option value="Master" <?php if($_SESSION['education_level']=="Master"){echo "selected";}?>> Master's Degree</option>
													<option value="Doctorate" <?php if($_SESSION['education_level']=="Doctorate"){echo "selected";}?>> Doctorate (Ph.D.)</option>
													<!-- Add more options as needed -->
												</select>
											</div>

        									<div class="form-group">
                            					<label>Skill and Qualification</label>
<input type="text" name="skill" pattern="^(?=.*[^\s].*[^\s].*[^\s]).*$" required value="<?php echo htmlentities(htmlentities($_SESSION['skill'])); ?>" autocomplete="off"><br>
											  
        									</div><!-- /.form-group -->
        									<div class="form-group">
												<label>Work Experience</label>
												<input type="number" name="experience" min="0" value="<?php echo htmlentities($_SESSION['experience']); ?>" required step="0.01" autocomplete="off"><br>
											</div><!-- /.form-group -->

											<div class="form-group">
												<label>CGPA</label>
												<input type="number" required name="cgpa" step="0.01" min="0"  max="4.0" value="<?php echo htmlentities($_SESSION['cgpa']); ?>" autocomplete="off" class="input-text"><br>
											</div><!-- /.form-group -->

                                            <div class="form-group">
                                                <label>Cover Letter</label>
                                                <input type="file"  name="letter" required autocomplete="off" value="<?php echo htmlentities($_SESSION['letter']); ?>" class="input-text"><br>
											  
                                            </div><!-- /.form-group -->
											  <div class="form-group">
                                                <label>Resume/CV</label>
                                                <input type="file" name="resume" required autocomplete="off" value="<?php echo htmlentities($_SESSION['resume']); ?>" class="input-text"><br>
											  
                                            </div><!-- /.form-group -->
											 
        									<div class="form-group">
        										<input  type="submit" name="apply" class="button default-template-gradient button-radius" value="Apply Job">
        									</div><!-- /.form-group -->
											<span style="color:green"><?php echo $mess; ?></span>
											<span style="color:red"><?php echo $message; ?></span>
        								</div><!-- /.form-content -->
        							</div><!-- /.form-bg -->
        						</form> <!-- /.advance_search_query -->
							
        					</div><!-- /.form-border -->
        				</div><!-- /.widget_rental_search -->
                    </div><!-- /.apartment-sidebar -->
    			</div> <!-- .col-md-4 -->
				

				<script src="assets/js/vendor/jquery-1.12.4.min.js"></script>
	<script src="assets/js/plugins.js"></script>
	<script src="assets/js/main.js"></script> <!-- main-js -->