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
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
	
</head>
<?php   

include("connection.php");

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'phpmailer/src/Exception.php';
require 'phpmailer/src/PHPMailer.php';
require 'phpmailer/src/SMTP.php';





//error_reporting(0);
$message="";
$mess="";
/*if($_GET['notification']){
	$user_id=$_GET['notification'];
	$query=mysqli_query($conn,"UPDATE user SET see='yes' WHERE user_id='$user_id'");
                
}*/


if (isset($_GET['notification']))
{
    $notification = $_GET['notification'];
    $notificationQuery = "UPDATE user SET see='yes' WHERE user_id='$notification'";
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

if(isset($_GET['user_id']))
{
	$user_id=$_GET['user_id'];
	$deletequery="DELETE FROM user WHERE user_id='$user_id'";
	$rundeletequery=mysqli_query($conn,$deletequery);
	if($rundeletequery){
	  $message="deleted";
	}else{
		 $mess="not deleted :".mysqli_error($conn);
		}
}


if(isset($_POST['updateUserInfo'])){
				 $user_id=$_POST['user_id'];
				 $fname=mysqli_real_escape_string($conn,$_POST['fname']);
				 $lname=mysqli_real_escape_string($conn,$_POST['lname']);
                 
				 
				 $phone=mysqli_real_escape_string($conn,$_POST['phone']);
				 $email=mysqli_real_escape_string($conn,$_POST['email']);
				 $role=mysqli_real_escape_string($conn,$_POST['role']);
				 $username=mysqli_real_escape_string($conn,$_POST['username']);
				 
				 
				 $password=mysqli_real_escape_string($conn,$_POST['password']);
				 $college=$_POST['collegeName'];
				 $department=$_POST['departmentName'];
				 $gender=$_POST['gender'];
				 $status=$_POST['status'];
				 $city=mysqli_real_escape_string($conn,$_POST['city']);
				 $country=mysqli_real_escape_string($conn,$_POST['country']);
				 $birthdate=$_POST['birthdate'];
                 $updated_at=date("Y-m-d");
				 
				 $photo=$_FILES['photo']['name'];
				 
				 
				 if($photo==""){
					 
					 $selectPhoto=mysqli_query($conn,"select photo from user where user_id='$user_id'");
					 $fetchPhoto=mysqli_fetch_assoc($selectPhoto);
					 
					 $photo=$fetchPhoto['photo']; 
					 
				 }else{
				  move_uploaded_file($_FILES["photo"]["tmp_name"],"../userPhoto/".$_FILES["photo"]["name"]);
				 }
				
				$query=mysqli_query($conn,"UPDATE user SET status='$status',fname='$fname',lname='$lname',gender='$gender',phone='$phone',
				email='$email',role='$role',username='$username',password='$password',college='$college',department='$department',gender='$gender',
				city='$city',country='$country',birthdate='$birthdate',updated_at='$updated_at' ,photo='$photo' WHERE user_id='$user_id'");
                if($query){
					 $message="Data Updated!";
					
				}else{
					$mess=" ".mysqli_connect_error($query);
				}
			 }
 
 if(isset($_POST['register'])){
		  
		  $username=mysqli_real_escape_string($conn,$_POST['user']);
		  $email=mysqli_real_escape_string($conn,$_POST['emai']);
		  $phone=mysqli_real_escape_string($conn,$_POST['phon']);
		  $fname=mysqli_real_escape_string($conn,$_POST['fname']);
		  $lname=mysqli_real_escape_string($conn,$_POST['lname']);
		  $city=mysqli_real_escape_string($conn,$_POST['city']);
		  $country=mysqli_real_escape_string($conn,$_POST['country']);
		  
		  $birthdate=$_POST['birthdate'];
		  $created_at=date('y-m-d');
		  
		  
		  $photo=$_FILES['photo']['name'];
		  
		  $gender=$_POST['gen'];
		  $pass=mysqli_real_escape_string($conn,$_POST['pass']);
		  $cpass=mysqli_real_escape_string($conn,$_POST['cpass']);
		  
		  
		  
		  $role=mysqli_real_escape_string($conn,$_POST['role']);
		  
$college = $_POST["collegeName"];
$department = $_POST["departmentName"];
		  
		  $selectQuery=mysqli_query($conn,"select * from user WHERE username='$username'");
		  $row1=mysqli_num_rows($selectQuery);
		  $selectQuery=mysqli_query($conn,"select * from user WHERE email='$email'");
		  $row=mysqli_num_rows($selectQuery);
		    if($pass!=$cpass){
			    $mess="Password not match!";
				exit();
			} if($row>0){
			    $mess="This E-mail is Already Exist!";
				exit();
			} if($row1>0){
			    $mess="This Username is Already Exist!";
			}else{
			  move_uploaded_file($_FILES["photo"]["tmp_name"],"../userPhoto/".$_FILES["photo"]["name"]);
			  
			   $random_number = rand(100000, 999999);
			  
			 $query="INSERT INTO user( see,code, college,department,fname,lname,username,password,email,role,gender,phone,city,country,birthdate,created_at,status,photo)
			 VALUES ('no','$random_number','$college','$department','$fname','$lname','$username','$pass','$email','$role','$gender','$phone','$city','$country','$birthdate','$created_at','in_active','$photo')";
			 $runquery=mysqli_query($conn,$query);
			 if($runquery){
				 
				 
				 
				 
				 
				 
                  $mail = new PHPMailer(true);

try {
    //Server settings
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'cpalelisa@gmail.com';
    $mail->Password = 'xjasjwrafopzzafx';
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS; // or 'ssl'
    $mail->Port = 465;

    //Recipients
    $mail->setFrom('cpalelisa@gmail.com', 'Your Name');
    $mail->addAddress($email);

    //Content
    $mail->isHTML(true);
    $mail->Subject = 'Verification Code';
 $mail->Body = '<a href="http://10.160.22.190:8080/employee-hiring/userVerification.php?email=' . urlencode($email) . '">Click here </a> To activate your email by using, code: ' . $random_number;
    // Enable verbose debug output
    $mail->SMTPDebug =0;

    // Send email
     $mail->send();
	 
       $message='Verification code is sent to your Email Successfully.';
  
} catch (Exception $e) {
    $mess= "Message could not be sent. PHPMailer Error: {$mail->ErrorInfo}";
}
				  
				  
				  
				  
				  
				  
			  }else{
				 $mess= mysqli_error($runquery);
			
			  } 
			  }
			  }

	  

if(isset($_GET['in_active']))
{
	$in_active=$_GET['in_active'];
	$verifyUser="UPDATE user SET status='in_active' WHERE user_id='$in_active'  AND role !='ITadmin'";
	$rundeletequery=mysqli_query($conn,$verifyUser);
	if($rundeletequery){
	  $message="user in_active";
	}else{
		$mess=mysqli_error($rundeletequery);
		}
} if(isset($_GET['active']))
{
	$active=$_GET['active'];
	$verifyUser="UPDATE user SET status='active' WHERE user_id='$active'  AND role !='ITadmin'";
	$rundeletequery=mysqli_query($conn,$verifyUser);
	if($rundeletequery){
	  $message="user Active";
	}else{
		 $mess=mysqli_error($rundeletequery);
		}
} 
if(isset($_GET['suspend']))
{
	$suspend=$_GET['suspend'];
	$verifyUser="UPDATE user SET status='suspend' WHERE user_id='$suspend' AND role !='ITadmin'";
	$rundeletequery=mysqli_query($conn,$verifyUser);
	if($rundeletequery){
	  $message="user suspended";
	}else{
		 $mess=mysqli_error($rundeletequery);
		}
} 

?>




				<!-- Export Datatable start -->
				<br><br><br>
				<div style="margin-left:300px;padding:50px;margin-right:30px;margin-top:30px"class="card-box mb-20">
					
					<div class="pd-2">
						<h4 style="text-align:center" class="text-blue h4">Users Detail</h4>
						<span style="color:red"> <?php echo $mess;  ?> </span>
						<span style="color:green"> <?php echo $message;  ?> </span>
						<a style="margin-left:80%; width:150px; border-radius:10px" class="dropdown-item" data-toggle="modal" type="button" data-target="#add_user"><p style="color: royalblue;"><i class="fa fa-user"></i> Add User</p></a>
					</div>
					<div class="pb-20">
						<table class="table hover multiple-select-row data-table-export nowrap">
						
							<thead>
								<tr>
								    <th>user_id</th>
									<th>First name</th>
									<th>Last name</th>
									<th>username</th>
									
									<th>email</th>
									<th>role</th>
										<th>College</th>
										<th>Department</th>
									<th>gender</th>
									<th>phone</th>
									<th>city</th>
									<th>country</th>
									<th>birthdate</th>
									<th>created_at</th>
									<th>updated_at</th>
									<th>status </th>
									<th>photo</th>
									<th>Action</th>
									
								</tr>
							</thead>
							<tbody>
							
<?php
$sql=mysqli_query($conn,"select * from user ");

while($row=mysqli_fetch_array($sql))
{
?>	
	
								<tr>
								    <td><?php echo htmlentities($row['user_id']);?></td>
								    <td><?php echo htmlentities($row['fname']);?></td>
									 <td><?php echo htmlentities($row['lname']);?></td>
									  <td><?php echo htmlentities($row['username']);?></td>
									  
									    <td><?php echo htmlentities($row['email']);?></td>
										 <td><?php echo htmlentities($row['role']);?></td>
										 
										 <td><?php echo htmlentities($row['college']);?></td>
										 <td><?php echo htmlentities($row['department']);?></td>
										 
										 
										 
										  <td><?php echo htmlentities($row['gender']);?></td>
										   <td><?php echo htmlentities($row['phone']);?></td>
										    <td><?php echo htmlentities($row['city']);?></td> 
											<td><?php echo htmlentities($row['country']);?></td>
											 <td><?php echo htmlentities($row['birthdate']);?></td>
											  <td><?php echo htmlentities($row['created_at']);?></td>
											   <td><?php echo htmlentities($row['updated_at']);?></td>
									<td><?php echo htmlentities($row['status']);?></td>
									<td><?php echo htmlentities($row['photo']);?></td>
								
									
								
									<td>
              						<div class="dropdown">
											<a class="btn btn-link font-24 p-0 line-height-1 no-arrow dropdown-toggle" href="#" role="button" data-toggle="dropdown">
												<i class="dw dw-more"></i>
											</a>
											<div class="dropdown-menu dropdown-menu-right dropdown-menu-icon-list">
											    <a class="dropdown-item" data-toggle="modal" type="button" data-target="#add_user"><p style="color: royalblue;"><i class="fa fa-user"></i> Add User</p></a>
											    <a class="dropdown-item" data-toggle="modal" type="button" data-target="#update_modal<?php echo $row['user_id']?>"><p style="color: royalblue;"><i class="fa fa-edit"></i> Edit</p></a> 
												<a class="dropdown-item" data-toggle="modal" type="button" data-target="#view_modal<?php echo $row['user_id']?>"><p style="color: royalblue;"><i class="fa fa-eye"></i> View</p></a>
												<a class="dropdown-item" href="?in_active=<?php echo $row['user_id']?>"><i class="fa fa-remove"></i>Not active</a>
												<a class="dropdown-item" href="?suspend=<?php echo $row['user_id']?>"><i class="fa fa-check-square"></i>Suspend</a>
												<a class="dropdown-item" href="?active=<?php echo $row['user_id']?>"><i class="fa fa-check-square"></i>Active</a>
												
												<?php if($row['role'] !='ITadmin')
												{
													?>
												<a class="dropdown-item" href="?user_id=<?php echo $row['user_id']?>"><i class="dw dw-delete"></i>Delete</a>
<?php }?>
											</div>
										</div>
										</td>
									
									
					              
				
								</tr>
								

								
								
<div style="margin-left:200px" class="modal fade bs-example-modal-xl" id="add_user" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
						<div class="modal-dialog modal-xl modal-dialog-centered">
						<div style="width:800px" class="modal-content">
						
						  <div style="width:800px" class="modal-body">
						  <div class="login-wrap d-flex align-items-center flex-wrap justify-content-center">
		   
		   <form name="dept" method="post" enctype="multipart/form-data">
		   <div class="container">
			 <div class="row align-items-center">
				<div class="col-md-20">
					<div class="pd-30 card-box mb-30">
					
					<div class="pull-center">
						<center><h4><p class="mb-60">Register New User</p></h4></center>
						</div>

					
					        	<div class="row">
								<div class="col-md-12 col-sm-8">
								<div class="form-group">
									<label>First Name</label>
									<input type="text" minlength="3" maxlength="40" autocomplete="off" pattern="^\s*[^\s]{3,}\s*$" name="fname"required class="form-control" placeholder="First name">
								</div>
								</div>
								
							<div class="col-md-12 col-sm-8">
								<div class="form-group">
									<label>Last Name</label>
									<input type="text" minlength="3" maxlength="40" pattern="^\s*[^\s]{3,}\s*$" autocomplete="off" name="lname"required class="form-control" placeholder="Last name">
								</div>
								</div>
								
								 <div class="col-md-12 col-sm-12">
								 	<div class="form-group row align-items-center">
											<label style="font-size:18px" class="col-sm-1 col-form-label">Gender</label>
											<div class="col-sm-6">
												<div class="custom-control custom-radio custom-control-inline pb-0">
													<input type="radio" id="male" name="gen"  value="male" class="custom-control-input" >
													<label class="custom-control-label" for="male">Male</label>
												</div>
												<div class="custom-control custom-radio custom-control-inline pb-0">
													<input type="radio" id="female" name="gen" value="female" class="custom-control-input" >
													<label class="custom-control-label" for="female">Female</label>
												</div>
												<div class="custom-control custom-radio custom-control-inline pb-0">
													<input type="radio" id="other" name="gen" value="other" class="custom-control-input" >
													<label class="custom-control-label" for="other">Other</label>
												</div>
											</div>
										</div>
								 </div>
								 


								 
							<div class="col-md-12 col-sm-12">
								<div class="form-group">
									<label>Phone number</label>
									<input type="text" pattern="(\+251[0-9]{9}|09[0-9]{8})" autocomplete="off" name="phon"required class="form-control"  placeholder="phone number">
								</div>
								</div>
								<div class="col-md-12 col-sm-12">
								<div class="form-group">
									<label>E-mail</label>
<input type="email" pattern="^(?:[a-zA-Z0-9.!#$%&'*+/=?^_`{|}~-]+@(?:gmail\.com|yahoo\.com|outlook\.com|icloud\.com)|(?:[a-zA-Z0-9._%+-]+@bhu\.edu\.et))$" autocomplete="off" name="email" required class="form-control" placeholder="E-mail">
								</div>
								</div> 
								<div class="col-md-12 col-sm-12">
								<div class="form-group">
									<label>Username</label>
									<input type="text" name="user" pattern="^\s*[^\s]{3,}\s*$" minlength="3" maxlength="40" class="form-control" required placeholder="Username">
								</div>
							</div>	
								<div class="col-md-12 col-sm-12">
								<div class="form-group">
									<label>Password</label>
									<input type="password" name="pass" class="form-control" autocomplete="off" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" minlength="8" maxlength="16" required  placeholder="Password">
								</div>
							</div>		
							<div class="col-md-12 col-sm-12">
								<div class="form-group">
									<label>Confirm Password</label>
									<input type="password" name="cpass" class="form-control" autocomplete="off" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" minlength="8" maxlength="16" required  placeholder="Confirm Password">
								</div>
							</div>	
							<div class="col-md-12 col-sm-12">
								<div class="form-group">
									<label for="role">Choose a role:</label>
									<select required class="form-control" id="role" name="role">
									    <option value="" disabled selected>Select one</option>
										<option value="department_head">Department Head</option>
										<option value="college_dean">College Dean</option>
										<option value="academic_staff">Academic Staff</option>
										<option value="user">User</option>
									</select>
								</div>
							</div>	
							
							
							
							

						

<script>
        document.addEventListener('DOMContentLoaded', function () {
            const collegeDepartmentMapping = {
                informatics_college: [
                    { value: 'computer_science', text: 'Department of Computer Science' },
                    { value: 'software_engineering', text: 'Department of Software Engineering' },
                    { value: 'information_system', text: 'Department of Information System' },
                    { value: 'information_technology', text: 'Department of Information Technology' },
                    { value: 'information_science', text: 'Department of Information Science' },
                    { value: 'computer_science_engineering', text: 'Department of Computer Science and Engineering' }
                ],
                engineering_and_technology: [
                    { value: 'hydraulic_water_resources_engineering', text: 'Department of Hydraulic and Water Resources Engineering' },
                    { value: 'civil_engineering', text: 'Civil Engineering Department' },
                    { value: 'architecture', text: 'Architecture Department' },
                    { value: 'mining_engineering', text: 'Department of Mining Engineering' },
                    { value: 'chemical_engineering', text: 'Department of Chemical Engineering' },
                    { value: 'electrical_computer_engineering', text: 'Department of Electrical and Computer Engineering' },
                    { value: 'industrial_engineering', text: 'Department of Industrial Engineering' },
                    { value: 'water_resources_irrigation_engineering', text: 'Department of Water Resources and Irrigation Engineering' },
                    { value: 'surveying_engineering', text: 'Department of Surveying Engineering' },
                    { value: 'mechanical_engineering', text: 'Department of Mechanical Engineering' },
                    { value: 'construction_technology_management', text: 'Department of Construction Technology and Management' },
                    { value: 'environmental_engineering', text: 'Department of Environmental Engineering' }
                ],
                social_science_and_humanity: [
                    { value: 'governance', text: 'Department Of Governance' },
                    { value: 'civics_ethical_studies', text: 'Department of Civics and Ethical Studies' },
                    { value: 'afaan_oromoo_literature', text: 'Department of Afaan Oromoo and Literature' },
                    { value: 'english_language_literature', text: 'Department of English Language and Literature' },
                    { value: 'geography_environmental_studies', text: 'Department of Geography and Environmental Studies' },
                    { value: 'sociology_social_work', text: 'Department of Sociology and Social Work' },
                    { value: 'history_heritage_management', text: 'Department of History and Heritage Management' },
                    { value: 'journalism_communication', text: 'Department Of Journalism and Communication' },
                    { value: 'oromo_folklore_literature', text: 'Department of Oromo Folklore and Literature' },
                    { value: 'philosophy', text: 'Department Of Philosophy' },
                    { value: 'social_anthropology', text: 'Department Of Social Anthropology' },
                    { value: 'tourism_management', text: 'Department of Tourism Management' },
                    { value: 'political_science_international_relations', text: 'Department of Political Science and International Relations' }
                ],
                institute_of_health_and_medical_science: [
                    { value: 'nursing', text: 'Department of Nursing' },
                    { value: 'psychiatry', text: 'Department of Psychiatry' },
                    { value: 'midwifery', text: 'Department of Midwifery' },
                    { value: 'medical_laboratory_science', text: 'Department of Medical Laboratory Science' },
                    { value: 'environmental_health_science', text: 'Department of Environmental Health Science' },
                    { value: 'pharmacy', text: 'Department of Pharmacy' },
                    { value: 'school_of_medicine', text: 'School of Medicine' },
                    { value: 'anesthesia', text: 'Department of Anesthesia' },
                    { value: 'school_of_public_health', text: 'School of Public Health' }
                ],
                college_of_agricultural_science: [
                    { value: 'agricultural_economics', text: 'Agricultural Economics' },
                    { value: 'animal_science', text: 'Animal Science' },
                    { value: 'general_forestry', text: 'General Forestry' },
                    { value: 'horticulture', text: 'Horticulture' },
                    { value: 'natural_resource_management', text: 'Natural Resource Management' },
                    { value: 'plant_science', text: 'Plant Science' },
                    { value: 'veterinary_science', text: 'Veterinary Science' }
                ],
                natural_and_computational_science: [
                    { value: 'biology', text: 'Biology' },
                    { value: 'biotechnology', text: 'Biotechnology' },
                    { value: 'chemistry', text: 'Chemistry' },
                    { value: 'geology', text: 'Geology' },
                    { value: 'mathematics', text: 'Mathematics' },
                    { value: 'physics', text: 'Physics' },
                    { value: 'sport_science', text: 'Sport Science' },
                    { value: 'statistics', text: 'Statistics' }
                ],
                college_of_business_and_economics: [
                    { value: 'accounting_finance', text: 'Department of Accounting and Finance' },
                    { value: 'management', text: 'Department of Management' },
                    { value: 'logistics_supply_chain_management', text: 'Department of Logistics and Supply Chain Management' },
                    { value: 'marketing', text: 'Department of Marketing' },
                    { value: 'cooperatives', text: 'Department of Cooperatives' },
                    { value: 'hotel_tourism_management', text: 'Department of Hotel and Tourism Management' },
                    { value: 'economics', text: 'Department of Economics' },
                    { value: 'business_administration_information_system', text: 'Department of Business Administration and Information System' }
                ]
            };

            const collegeSelect = document.getElementById('collegeName');
            const departmentSelect = document.getElementById('departmentName');

            collegeSelect.addEventListener('change', function () {
                const selectedCollege = collegeSelect.value;
                const departments = collegeDepartmentMapping[selectedCollege] || [];

                departmentSelect.innerHTML = '<option value="">Select Department</option>';
                departments.forEach(department => {
                    const option = document.createElement('option');
                    option.value = department.value;
                    option.text = department.text;
                    departmentSelect.appendChild(option);
                });
            });
        });
    </script>


						
		<div class="container">
        <div class="row">
            <div class="col-md-12 col-sm-12">
                <div class="form-group">
                    <label for="collegeName">College Name:</label>
                    <select class="form-control" id="collegeName" name="collegeName">
                        <option value="">Select College</option>
                        <option value="informatics_college">Informatics College</option>
                        <option value="engineering_and_technology">Engineering and Technology</option>
                        <option value="social_science_and_humanity">Social Science and Humanity</option>
                        <option value="institute_of_health_and_medical_science">Institute of Health and Medical Science</option>
                        <option value="college_of_agricultural_science">College of Agricultural Science</option>
                        <option value="natural_and_computational_science">Natural and Computational Science</option>
                        <option value="college_of_business_and_economics">College of Business and Economics</option>
                    </select>
                </div>
            </div>

            <div class="col-md-12 col-sm-12">
                <div class="form-group">
                    <label for="departmentName">Department Name:</label>
                    <select class="form-control" id="departmentName" name="departmentName">
                        <option value="">Select Department</option>
                    </select>
                </div>
            </div>
        </div>
    </div>
							
							
								<div class="col-md-12 col-sm-12">
								<div class="form-group">
									<label>City</label>
									<input type="text" name="city" required autocomplete="off" placeholder="City of user"class="form-control" >
								</div>
							</div>	
							
								<div class="col-md-12 col-sm-12">
								<div class="form-group">
									<label>Country</label>
									<input type="text" name="country" required autocomplete="off" placeholder="Country of user"class="form-control" >
								</div>
							</div>	
							
							
		<script>
        document.addEventListener('DOMContentLoaded', function () {
            const birthdateInput = document.querySelector('input[name="birthdate"]');
            
            const today = new Date();
            const year = today.getFullYear() - 20;
            const month = (today.getMonth() + 1).toString().padStart(2, '0');
            const day = today.getDate().toString().padStart(2, '0');
            const maxDate = `${year}-${month}-${day}`;

            birthdateInput.setAttribute('max', maxDate);
        });
    </script>
							
		<div class="container">
        <div class="row">
            <div class="col-md-12 col-sm-12">
                <div class="form-group">
                    <label>Birthdate</label>
                    <input type="date" name="birthdate"  autocomplete="off" class="form-control">
                </div>
            </div>
        </div>
    </div>
							
							
							
									
								<div class="col-md-12 col-sm-12">
								<div class="form-group">
									<label>Photo</label>
									<input type="file"  name="photo"accept="image/*" class="form-control" >
								</div>
							</div>
							
							
							
								
						</div>
						
							
					
						
						
					
						<div class="modal-footer">
				<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
				<button type="submit" name="register" class="btn btn-primary">Register New User</button>
							<span style="color:red"><?php echo $mess;?></span>	
						</div>
					
							
				</div>
				
			</div>
		</div>
	</div>
	</form>
		</div>
		
		
						</div>
						</div>
						</div>
						</div>
<div style="margin-left:300px" class="modal fade bs-example-modal-xl" id="view_modal<?php echo $row['user_id']?>" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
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
									<label>First Name</label>
									<input type="text" name="fname" class="form-control"readonly value="<?php echo $row['fname']?>">
								</div>
								</div>
								<div class="col-md-4 col-sm-12">
								<div class="form-group">
									<label>Last Name</label>
									<input type="text" name="lname" class="form-control" readonly value="<?php echo $row['lname']?>">
								</div>
								</div>
								<div class="col-md-4 col-sm-12">
								<div class="form-group">
									<label>Gender</label>
									<input type="text" name="gender" class="form-control"readonly value="<?php echo $row['gender']?>">
								</div>
							</div>	
							
							<div class="col-md-4 col-sm-12">
								<div class="form-group">
									<label>Phone number</label>
									<input type="text" name="phone" class="form-control" readonly value="<?php echo $row['phone']?>">
								</div>
								</div>
								<div class="col-md-4 col-sm-12">
								<div class="form-group">
									<label>E-mail</label>
									<input type="email" name="email" class="form-control" readonly value="<?php echo $row['email']?>">
								</div>
								</div>
								<div class="col-md-4 col-sm-12">
								<div class="form-group">
									<label>Username</label>
									<input type="text" name="username" class="form-control" readonly value="<?php echo $row['username']?>">
								</div>
							</div>	
							<div class="col-md-4 col-sm-12">
								<div class="form-group">
									<label>Password</label>
									<input type="text" name="password" class="form-control" readonly value="<?php echo $row['password']?>">
								</div>
							</div>	
							
							<div class="col-md-4 col-sm-12">
								<div class="form-group">
									<label>Status</label>
									<input type="text" name="status" class="form-control" readonly value="<?php echo $row['status']?>">
								</div>
							</div>
							
							<div class="col-md-4 col-sm-12">
								<div class="form-group">
									<label>Role</label>
									<input type="text" name="lgaa6" class="form-control" readonly value="<?php echo $row['role']?>">
								</div>
								</div>
							<div class="col-md-4 col-sm-12">
								<div class="form-group">
									<label>College</label>
									<input type="text" name="college" class="form-control" readonly value="<?php echo $row['college']?>">
								</div>
								</div>
								<div class="col-md-4 col-sm-12">
								<div class="form-group">
									<label>Department</label>
									<input type="text" name="department" class="form-control" readonly value="<?php echo $row['department']?>">
								</div>
								</div>
								
								<div class="col-md-4 col-sm-12">
								<div class="form-group">
									<label>City</label>
									<input type="text" name="city" class="form-control" readonly value="<?php echo $row['city']?>">
								</div>
								</div>
								
								<div class="col-md-4 col-sm-12">
								<div class="form-group">
									<label>Country</label>
									<input type="text" name="country" class="form-control" readonly value="<?php echo $row['country']?>">
								</div>
								</div>
								
								<div class="col-md-4 col-sm-12">
								<div class="form-group">
									<label>Birthdate</label>
									<input type="date" name="date" class="form-control" readonly value="<?php echo $row['birthdate']?>">
								</div>
								</div>
								
								<div class="col-md-4 col-sm-12">
								<div class="form-group">
									<label>Created at</label>
									<input type="date" name="created_at" class="form-control" readonly value="<?php echo $row['created_at']?>">
								</div>
								</div>
								
								<div class="col-md-4 col-sm-12">
								<div class="form-group">
									<label>Updated at</label>
									<input type="date" name="updated_at" class="form-control" readonly value="<?php echo $row['updated_at']?>">
								</div>
								</div>
								
								<div class="col-md-4 col-sm-12">
								<div class="form-group">
									<label>Photo</label><br>
									<img style="width:200px;height:130px" readonly src="../userPhoto/<?php if($row['photo']==""){echo "noimage.png";}else{echo $row['photo'];}?>">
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
		<div style="margin-left:300px" class="modal fade bs-example-modal-xl" id="update_modal<?php echo $row['user_id']?>" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
						<div class="modal-dialog modal-xl modal-dialog-centered">
						<div style="width:800px" class="modal-content">
						
						  <div style="width:800px" class="modal-body">
						  <div class="login-wrap d-flex align-items-center flex-wrap justify-content-center">
		                  <div class="container">
			              <div class="row align-items-center">
			 <form name="dept" method="post" enctype="multipart/form-data">
				<div class="col-md-12">
					<div class="pd-20 card-box mb-30">
					
					<div class="pull-center">
						<center><h4><p class="mb-30">Update User Information</p></h4></center>
						</div>
						
						<div class="row">
						
							     <input type="hidden" name="user_id" class="form-control" value="<?php echo $row['user_id']?>">
								<div class="col-md-4 col-sm-12">
								<div class="form-group">
									<label>First Name</label>
									<input type="text" name="fname" class="form-control" value="<?php echo $row['fname']?>">
								</div>
								</div>
								<div class="col-md-4 col-sm-12">
								<div class="form-group">
									<label>Last Name</label>
									<input type="text" name="lname" class="form-control"  value="<?php echo $row['lname']?>">
								</div>
								</div>
								<div class="col-md-4 col-sm-12">
								<div class="form-group">
									<label>Gender</label>
									<select class="form-control" id="gender" name="gender">  
										<option value="male"   <?php if($row['gender']=='male'){echo "selected";} ?> >Male</option>
										<option value="female" <?php if($row['gender']=='female'){echo "selected";} ?> >Female</option>
										<option value="other" <?php if($row['gender']=='other'){echo "selected";} ?>>Other</option>
								
									</select>
								</div>
							</div>	
							
							<div class="col-md-4 col-sm-12">
								<div class="form-group">
									<label>Phone number</label>
									<input type="text" name="phone" class="form-control"  value="<?php echo $row['phone']?>">
								</div>
								</div>
								<div class="col-md-4 col-sm-12">
								<div class="form-group">
									<label>E-mail</label>
									<input type="email" name="email" class="form-control"  value="<?php echo $row['email']?>">
								</div>
								</div>
								<div class="col-md-4 col-sm-12">
								<div class="form-group">
									<label>Username</label>
									<input type="text" name="username" class="form-control"  value="<?php echo $row['username']?>">
								</div>
							</div>	
							<div class="col-md-4 col-sm-12">
								<div class="form-group">
									<label>Password</label>
									<input type="text" name="password" class="form-control"  value="<?php echo $row['password']?>">
								</div>
							</div>	
							
							<div class="col-md-4 col-sm-12">
								<div class="form-group">
									<label>Status</label>
									<select class="form-control" id="status" name="status">  
										<option value="active"   <?php if($row['status']=='active'){echo "selected";} ?> >Active</option>
										<option value="in_active" <?php if($row['status']=='in_active'){echo "selected";} ?> >In_Active</option>
										<option value="suspend" <?php if($row['status']=='suspend'){echo "selected";} ?>>Suspend</option>
								
									</select>
								</div>
							</div>
							
							<div class="col-md-4 col-sm-12">
								<div class="form-group">
									<label>Role</label>
									<select class="form-control" id="role" name="role">
									    <option value="">Select one</option>
										<option value="department_head"   <?php if($row['role']=='department_head'){echo "selected";} ?> >Department Head</option>
										<option value="college_dean" <?php if($row['role']=='college_dean'){echo "selected";} ?> >College Dean</option>
										<option value="academic_staff" <?php if($row['role']=='academic_staff'){echo "selected";} ?>>Academic Staff</option>
										<option value="hrm_manager" <?php if($row['role']=='hrm_manager'){echo "selected";} ?>>HRM Manager</option>
										<option value="user" <?php if($row['role']=='user'){echo "selected";} ?>>User</option>
									</select>
								</div>
								</div>
							<div class="col-md-4 col-sm-12">
								<div class="form-group">
									<label for="collegeName">College Name:</label>
									<select class="form-control" id="collegeName" name="collegeName">
										<option value="">Select College</option>
										<option value="informatics_college" <?php if($row['college']=='informatics_college'){echo "selected";} ?>>Informatics College</option>
										<option value="engineering_and_technology" <?php if($row['college']=='engineering_and_technology'){echo "selected";} ?>>Engineering and Technology</option>
										<option value="social_science_and_humanity" <?php if($row['college']=='social_science_and_humanity'){echo "selected";} ?>>Social Science and Humanity</option>
										<option value="institute_of_health_and_medical_science" <?php if($row['college']=='institute_of_health_and_medical_science'){echo "selected";} ?>>Institute of Health and Medical Science</option>
										<option value="college_of_education_and_behavioral_science" <?php if($row['college']=='college_of_education_and_behavioral_science'){echo "selected";} ?>>College of Education and Behavioral Science</option>
										<option value="college_of_agricultural_science" <?php if($row['college']=='college_of_agricultural_science'){echo "selected";} ?>>College of Agricultural Science</option>
										<option value="natural_and_computational_science" <?php if($row['college']=='natural_and_computational_science'){echo "selected";} ?>>Natural and Computational Science</option>
										<option value="college_of_business_and_economics" <?php if($row['college']=='college_of_business_and_economics'){echo "selected";} ?>>College of Business and Economics</option>
									</select>
								</div>
								</div>
								<div class="col-md-4 col-sm-12">
								<div class="form-group">
								
								<label for="departmentName">Department Name:</label>
													<select class="form-control" id="departmentName" name="departmentName">
														<option value="">Select Department</option>
														<option value="computer_science" <?php if($row['department']=='computer_science'){echo "selected";} ?>>Department of Computer Science</option>
														<option value="software_engineering" <?php if($row['department']=='software_engineering'){echo "selected";} ?>>Department of Software Engineering</option>
														<option value="information_system" <?php if($row['department']=='information_system'){echo "selected";} ?>>Department of Information System</option>
														<option value="information_technology" <?php if($row['department']=='information_technology'){echo "selected";} ?>>Department of Information Technology</option>
														<option value="information_science" <?php if($row['department']=='information_science'){echo "selected";} ?>>Department of Information Scince</option>
														<option value="computer_science_engineering" <?php if($row['department']=='computer_science_engineering'){echo "selected";} ?>>Department of Computer Science and Engineering</option>
													</select>
								
									</div>
								</div>
								
								<div class="col-md-4 col-sm-12">
								<div class="form-group">
									<label>City</label>
									<input type="text" name="city" class="form-control"  value="<?php echo $row['city']?>">
								</div>
								</div>
								
								<div class="col-md-4 col-sm-12">
								<div class="form-group">
									<label>Country</label>
									<input type="text" name="country" class="form-control"  value="<?php echo $row['country']?>">
								</div>
								</div>
								
								<div class="col-md-4 col-sm-12">
								<div class="form-group">
									<label>Birthdate</label>
									<input type="date" name="birthdate" class="form-control"  value="<?php echo $row['birthdate']?>">
								</div>
								</div>
								
								<div class="col-md-4 col-sm-12">
								<div class="form-group">
									<label>Created at</label>
									<input type="date" name="created_at" readonly class="form-control"  value="<?php echo $row['created_at']?>">
								</div>
								</div>
								
							<div class="col-md-4 col-sm-12">
								<div class="form-group">
									<label>Lastely updated</label>
									<input type="date" name="updated_at" readonly class="form-control"  value="<?php echo $row['updated_at']?>">
								</div>
								</div>
								
								<div class="col-md-4 col-sm-12">
								<div class="form-group">
									<label>Photo</label><br>
									<img style="width:200px;height:130px" readonly src="../userPhoto/<?php if($row['photo']==""){echo "noimage.png";}else{echo $row['photo'];}?>">
									<input type="file" name="photo" accept="image/*">
								</div>
							</div>	
							
						</div>
						
						
						<div class="modal-footer">
				<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
				<button type="submit" name="updateUserInfo" class="btn btn-primary">Save changes</button>
								
								
								
								
								
								
								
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